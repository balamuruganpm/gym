<?php

declare(strict_types=1);

/**
 * G7 Gym OS — Demo Data Reset Script
 *
 * Deletes all demo/operational data and non-SupremeLeader user credentials
 * while preserving (and ensuring) the SupremeLeader account (`balaedsty@gmail.com`).
 *
 * Usage:
 *   php bin/demo-reset.php
 */

$baseDir = dirname(__DIR__);
require_once $baseDir . '/vendor/autoload.php';

use App\Services\Config;
use App\Services\Database;
use App\Services\Session;

Config::load($baseDir);

if (PHP_SAPI !== 'cli') {
    Session::start();
    $user = Session::get('user') ?? [];
    if (empty($user['is_supreme_leader']) && Session::get('user_role') !== 'supreme_leader') {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        exit("403 Forbidden: Please login as SupremeLeader first before running this script from the browser.\n");
    }
    header('Content-Type: text/plain; charset=utf-8');
}

$pdo = Database::getConnection();

echo "Resetting demo data in database `" . Config::get('database.database') . "`...\n";

$pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

$tablesToClear = [
    'member_attendances',
    'member_payment_requests',
    'payment_reversals',
    'payments',
    'razorpay_orders',
    'reminder_logs',
    'training_progress_records',
    'training_sessions',
    'trainer_availabilities',
    'trainer_member_assignments',
    'memberships',
    'members',
    'membership_plans',
    'import_jobs',
    'audit_logs',
    'gym_settings',
    'gym_users',
    'branches',
    'gyms',
];

foreach ($tablesToClear as $tbl) {
    try {
        $pdo->exec("TRUNCATE TABLE `{$tbl}`");
        echo "  [CLEARED] {$tbl}\n";
    } catch (\Throwable $e) {
        // Table may not exist in older schemas
    }
}

// Delete all non-SupremeLeader users, keep balaedsty@gmail.com intact
$supEmail = 'balaedsty@gmail.com';
$supPassHash = password_hash('GowthamBala123@', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("DELETE FROM `users` WHERE `email` != :e");
$stmt->execute([':e' => $supEmail]);
echo "  [CLEARED] Old non-SupremeLeader users removed.\n";

// Ensure SupremeLeader exists and is active
$sup = $pdo->prepare("SELECT `id` FROM `users` WHERE `email` = :e LIMIT 1");
$sup->execute([':e' => $supEmail]);
$supId = $sup->fetchColumn();

if ($supId) {
    $pdo->prepare("
        UPDATE `users`
        SET `name` = 'SupremeLeader', `password_hash` = :p, `is_supreme_leader` = 1, `status` = 'active', `failed_logins` = 0
        WHERE `id` = :id
    ")->execute([':p' => $supPassHash, ':id' => $supId]);
    echo "  [KEPT] SupremeLeader ({$supEmail}) preserved.\n";
} else {
    $pdo->prepare("
        INSERT INTO `users` (`name`, `email`, `password_hash`, `is_supreme_leader`, `status`, `created_at`)
        VALUES ('SupremeLeader', :e, :p, 1, 'active', NOW())
    ")->execute([':e' => $supEmail, ':p' => $supPassHash]);
    echo "  [CREATED] SupremeLeader ({$supEmail}) created.\n";
}

$pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
echo "Demo reset completed cleanly.\n";
