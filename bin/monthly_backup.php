<?php

declare(strict_types=1);

/**
 * Monthly Automated Database Backup & Owner Email CLI Script.
 * Schedule via cron / Task Scheduler once per month:
 *   php bin/monthly_backup.php [--force]
 */

$baseDir = dirname(__DIR__);
require_once $baseDir . '/vendor/autoload.php';

use App\Services\BackupService;
use App\Services\Config;

Config::load($baseDir);
$force = in_array('--force', $argv, true);
$result = BackupService::runMonthlyBackup($force);

echo "Monthly Backup Status: {$result['status']}\n";
echo "File: {$result['file']} ({$result['size']} bytes)\n";
foreach ($result['emailed_to'] as $e) {
    echo "Owner Email ({$e['email']}): " . ($e['sent'] ? 'SENT' : 'LOGGED (local/no SMTP)') . "\n";
}
