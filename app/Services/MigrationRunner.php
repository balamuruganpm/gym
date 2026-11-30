<?php

declare(strict_types=1);

namespace App\Services;

use PDO;
use RuntimeException;

/**
 * Versioned, Checksummed, Lock-Protected Database Migration Runner.
 *
 * Tracks applied migrations in `schema_migrations` with SHA-256 checksums,
 * execution timing, batch numbers, and MySQL advisory lock protection.
 */
class MigrationRunner
{
    private const LOCK_NAME = 'gymflow_schema_migrations_lock';
    private const LOCK_TIMEOUT = 10;

    private PDO $pdo;
    private string $migrationsDir;

    public function __construct(PDO $pdo, string $migrationsDir)
    {
        $this->pdo = $pdo;
        $this->migrationsDir = rtrim($migrationsDir, '/\\');
    }

    /**
     * Ensure `schema_migrations` tracking table exists.
     */
    public function ensureTrackingTable(): void
    {
        $this->pdo->exec("
            CREATE TABLE IF NOT EXISTS `schema_migrations` (
                `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                `version` VARCHAR(100) NOT NULL,
                `name` VARCHAR(255) NOT NULL,
                `checksum` CHAR(64) NOT NULL,
                `batch` INT UNSIGNED NOT NULL,
                `execution_time_ms` INT UNSIGNED NOT NULL DEFAULT 0,
                `applied_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY `uk_schema_migrations_version` (`version`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
    }

    /**
     * Discover numbered migration files (YYYY_MM_DD_NNNNNN_name.php) sorted by version.
     *
     * @return array<string, array{version: string, name: string, path: string, checksum: string}>
     */
    public function discoverMigrations(): array
    {
        if (!is_dir($this->migrationsDir)) {
            return [];
        }

        $files = glob($this->migrationsDir . '/*.php') ?: [];
        $migrations = [];

        foreach ($files as $file) {
            $basename = basename($file, '.php');
            // Only manage versioned migrations (e.g. 2026_11_30_000001_name)
            if (!preg_match('/^(\d{4}_\d{2}_\d{2}_\d{6})_(.+)$/', $basename, $m)) {
                continue;
            }
            $version = $m[1];
            $raw = file_get_contents($file);
            $normalized = $raw !== false ? str_replace(["\r\n", "\r"], "\n", $raw) : '';
            $migrations[$version] = [
                'version' => $version,
                'name' => $basename,
                'path' => $file,
                'checksum' => hash('sha256', $normalized),
            ];
        }

        ksort($migrations);
        return $migrations;
    }

    /**
     * Fetch all applied migration records keyed by version.
     *
     * @return array<string, array<string, mixed>>
     */
    public function getAppliedMigrations(): array
    {
        $this->ensureTrackingTable();
        $rows = $this->pdo->query("SELECT * FROM `schema_migrations` ORDER BY `version` ASC")->fetchAll(PDO::FETCH_ASSOC);
        $applied = [];
        foreach ($rows as $row) {
            $applied[$row['version']] = $row;
        }
        return $applied;
    }

    /**
     * Return status of all discovered migrations and any checksum drift.
     *
     * @return array<int, array<string, mixed>>
     */
    public function status(): array
    {
        $discovered = $this->discoverMigrations();
        $applied = $this->getAppliedMigrations();
        $result = [];

        foreach ($discovered as $version => $meta) {
            if (isset($applied[$version])) {
                $drift = $applied[$version]['checksum'] !== $meta['checksum'];
                $result[] = [
                    'version' => $version,
                    'name' => $meta['name'],
                    'status' => $drift ? 'DRIFT' : 'APPLIED',
                    'batch' => (int) $applied[$version]['batch'],
                    'applied_at' => $applied[$version]['applied_at'],
                    'checksum_match' => !$drift,
                ];
            } else {
                $result[] = [
                    'version' => $version,
                    'name' => $meta['name'],
                    'status' => 'PENDING',
                    'batch' => null,
                    'applied_at' => null,
                    'checksum_match' => true,
                ];
            }
        }

        return $result;
    }

    /**
     * Verify no applied migrations have been modified on disk.
     *
     * @return array<int, string> List of drifted migration names
     */
    public function checkDrift(): array
    {
        $drifted = [];
        foreach ($this->status() as $row) {
            if ($row['status'] === 'DRIFT') {
                $drifted[] = $row['name'];
            }
        }
        return $drifted;
    }

    /**
     * Record a migration as already applied (for baselining existing databases).
     */
    public function markApplied(string $version, string $name, string $checksum, int $batch = 1): void
    {
        $this->ensureTrackingTable();
        $stmt = $this->pdo->prepare("
            INSERT IGNORE INTO `schema_migrations` (`version`, `name`, `checksum`, `batch`, `execution_time_ms`, `applied_at`)
            VALUES (:version, :name, :checksum, :batch, 0, NOW())
        ");
        $stmt->execute([
            ':version' => $version,
            ':name' => $name,
            ':checksum' => $checksum,
            ':batch' => $batch,
        ]);
    }

    /**
     * Run all pending migrations under an advisory lock.
     *
     * @return array<int, array{version: string, name: string, time_ms: int}>
     */
    public function up(): array
    {
        $this->acquireLock();
        try {
            $this->ensureTrackingTable();

            $drifted = $this->checkDrift();
            if (!empty($drifted)) {
                throw new RuntimeException(
                    "Checksum drift detected in already-applied migrations: " . implode(', ', $drifted)
                );
            }

            $discovered = $this->discoverMigrations();
            $applied = $this->getAppliedMigrations();
            $nextBatch = $this->getNextBatchNumber();
            $executed = [];

            foreach ($discovered as $version => $meta) {
                if (isset($applied[$version])) {
                    continue;
                }

                $migration = require $meta['path'];
                if (!is_callable($migration)) {
                    throw new RuntimeException("Migration '{$meta['name']}' must return a callable.");
                }

                $start = hrtime(true);
                $migration($this->pdo);
                $elapsedMs = (int) round((hrtime(true) - $start) / 1_000_000);

                $stmt = $this->pdo->prepare("
                    INSERT INTO `schema_migrations` (`version`, `name`, `checksum`, `batch`, `execution_time_ms`, `applied_at`)
                    VALUES (:version, :name, :checksum, :batch, :time_ms, NOW())
                ");
                $stmt->execute([
                    ':version' => $version,
                    ':name' => $meta['name'],
                    ':checksum' => $meta['checksum'],
                    ':batch' => $nextBatch,
                    ':time_ms' => $elapsedMs,
                ]);

                $executed[] = [
                    'version' => $version,
                    'name' => $meta['name'],
                    'time_ms' => $elapsedMs,
                ];
            }

            return $executed;
        } finally {
            $this->releaseLock();
        }
    }

    private function getNextBatchNumber(): int
    {
        $max = $this->pdo->query("SELECT COALESCE(MAX(`batch`), 0) FROM `schema_migrations`")->fetchColumn();
        return ((int) $max) + 1;
    }

    private function acquireLock(): void
    {
        $stmt = $this->pdo->prepare("SELECT GET_LOCK(:name, :timeout)");
        $stmt->execute([':name' => self::LOCK_NAME, ':timeout' => self::LOCK_TIMEOUT]);
        if ((int) $stmt->fetchColumn() !== 1) {
            throw new RuntimeException("Could not acquire migration lock '" . self::LOCK_NAME . "'. Another migration may be running.");
        }
    }

    private function releaseLock(): void
    {
        $stmt = $this->pdo->prepare("SELECT RELEASE_LOCK(:name)");
        $stmt->execute([':name' => self::LOCK_NAME]);
    }
}

