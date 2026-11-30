<?php

declare(strict_types=1);

/**
 * Phase 13 Migration: Member Check-In / Attendance Table.
 */

return function (\PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `member_attendances` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `gym_id` INT UNSIGNED NOT NULL,
            `member_id` INT UNSIGNED NOT NULL,
            `check_in_date` DATE NOT NULL,
            `check_in_time` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `recorded_by_user_id` INT UNSIGNED NULL,
            `notes` VARCHAR(255) NULL,
            UNIQUE KEY `uk_attendance_member_day` (`gym_id`, `member_id`, `check_in_date`),
            INDEX `idx_attendance_gym_date` (`gym_id`, `check_in_date`),
            CONSTRAINT `fk_att_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_att_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
            CONSTRAINT `fk_att_user` FOREIGN KEY (`recorded_by_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
};

