<?php

declare(strict_types=1);

/**
 * GymFlow CLI Database Backup Tool (Phase 16)
 *
 * Usage:
 *   php bin/backup.php [--prune=14]
 */

$baseDir = dirname(__DIR__);
require_once $baseDir . '/vendor/autoload.php';

use App\Services\Config;

Config::load($baseDir);
$db = Config::get('database');

$backupDir = $baseDir . '/storage/backups';
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0750, true);
}

$mysqldump = 'D:\\Bala\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysqldump.exe';
if (!is_file($mysqldump)) {
    $mysqldump = 'mysqldump';
}

$timestamp = date('Ymd_His');
$outFile = $backupDir . "/{$db['database']}-{$timestamp}.sql";

$cmd = sprintf(
    '"%s" --host=%s --port=%d --user=%s --password=%s --default-character-set=utf8mb4 --single-transaction --routines --triggers --events --set-gtid-purged=OFF --result-file="%s" "%s"',
    $mysqldump,
    $db['host'],
    (int) $db['port'],
    $db['username'],
    $db['password'],
    $outFile,
    $db['database']
);

$exitCode = 0;
$output = [];
exec($cmd . ' 2>&1', $output, $exitCode);

if ($exitCode !== 0 || !is_file($outFile) || filesize($outFile) === 0) {
    fwrite(STDERR, "Backup failed (exit {$exitCode}): " . implode("\n", $output) . "\n");
    exit(1);
}

echo "Backup created: {$outFile} (" . filesize($outFile) . " bytes)\n";

// Optional retention pruning (--prune=14 by default)
$keep = 14;
foreach ($argv as $arg) {
    if (str_starts_with($arg, '--prune=')) {
        $keep = max(1, (int) substr($arg, 8));
    }
}

$files = glob($backupDir . "/{$db['database']}-*.sql") ?: [];
usort($files, static fn(string $a, string $b): int => filemtime($b) <=> filemtime($a));
foreach (array_slice($files, $keep) as $oldFile) {
    @unlink($oldFile);
    echo "Pruned old backup: " . basename($oldFile) . "\n";
}

