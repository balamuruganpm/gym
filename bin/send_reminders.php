<?php

declare(strict_types=1);

/**
 * GymFlow Automated Membership Reminder CLI Runner (Email + WhatsApp)
 *
 * Schedule daily via cron or Windows Task Scheduler:
 *   php bin/send_reminders.php
 */

$baseDir = dirname(__DIR__);
require_once $baseDir . '/vendor/autoload.php';

use App\Services\Config;
use App\Services\ReminderService;

Config::load($baseDir);

$gymId = null;
foreach ($argv as $arg) {
    if (str_starts_with($arg, '--gym=')) {
        $gymId = (int) substr($arg, 6);
    }
}

$summary = ReminderService::runAutomatedReminders($gymId);
echo sprintf(
    "GymFlow Auto-Reminders Complete: checked=%d, emails_sent=%d, whatsapp_logged=%d, skipped_duplicate=%d\n",
    $summary['checked'],
    $summary['emails_sent'],
    $summary['whatsapp_queued'],
    $summary['skipped_duplicate']
);

