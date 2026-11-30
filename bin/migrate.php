<?php

declare(strict_types=1);

/**
 * GymFlow CLI Migration Runner
 *
 * Usage:
 *   php bin/migrate.php status
 *   php bin/migrate.php up
 *   php bin/migrate.php verify
 */

$baseDir = dirname(__DIR__);
require_once $baseDir . '/vendor/autoload.php';

use App\Services\Config;
use App\Services\Database;
use App\Services\MigrationRunner;

Config::load($baseDir);

$command = $argv[1] ?? 'status';
$pdo = Database::getConnection();
$activeDb = (string) $pdo->query("SELECT DATABASE()")->fetchColumn();
$runner = new MigrationRunner($pdo, $baseDir . '/database/migrations');

echo "GymFlow Migration Runner [DB: {$activeDb}]\n";
echo str_repeat('-', 60) . "\n";

try {
    switch ($command) {
        case 'status':
            $rows = $runner->status();
            if (empty($rows)) {
                echo "No versioned migrations found.\n";
                exit(0);
            }
            foreach ($rows as $r) {
                $batch = $r['batch'] !== null ? "batch={$r['batch']}" : '-';
                $at = $r['applied_at'] ?? '-';
                printf("  [%-7s] %-48s %-10s %s\n", $r['status'], $r['name'], $batch, $at);
            }
            break;

        case 'verify':
            $drifted = $runner->checkDrift();
            if (!empty($drifted)) {
                echo "DRIFT DETECTED:\n";
                foreach ($drifted as $d) {
                    echo "  - {$d}\n";
                }
                exit(1);
            }
            echo "OK: All applied migrations match disk checksums.\n";
            break;

        case 'up':
            $executed = $runner->up();
            if (empty($executed)) {
                echo "Nothing to migrate. Database is up to date.\n";
            } else {
                foreach ($executed as $m) {
                    echo "  [APPLIED] {$m['name']} ({$m['time_ms']} ms)\n";
                }
                echo "Successfully applied " . count($executed) . " migration(s).\n";
            }
            break;

        default:
            echo "Unknown command '{$command}'. Available: status, up, verify\n";
            exit(1);
    }
} catch (\Throwable $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . "\n");
    exit(1);
}

