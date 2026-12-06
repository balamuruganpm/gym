<?php

declare(strict_types=1);

/**
 * Phase 20 Migration: Automated & Manual Membership Reminders Log Table.
 */

return function (\PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `reminder_logs` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `gym_id` INT UNSIGNED NOT NULL,
            `member_id` INT UNSIGNED NOT NULL,
            `membership_id` INT UNSIGNED NOT NULL,
            `channel` ENUM('email', 'whatsapp') NOT NULL,
            `milestone_days` INT NULL,
            `trigger_type` ENUM('auto', 'manual') NOT NULL DEFAULT 'manual',
            `recipient` VARCHAR(180) NOT NULL,
            `status` ENUM('sent', 'failed', 'queued') NOT NULL DEFAULT 'sent',
            `error_message` VARCHAR(255) NULL,
            `sent_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX `idx_rem_gym_date` (`gym_id`, `sent_at`),
            INDEX `idx_rem_dedup` (`gym_id`, `membership_id`, `channel`, `milestone_days`, `trigger_type`),
            CONSTRAINT `fk_rem_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_rem_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
            CONSTRAINT `fk_rem_tenant_membership` FOREIGN KEY (`gym_id`, `membership_id`) REFERENCES `memberships` (`gym_id`, `id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
};

