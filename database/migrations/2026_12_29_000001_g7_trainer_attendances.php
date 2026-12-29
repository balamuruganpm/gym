<?php

declare(strict_types=1);

/**
 * Migration: Trainer Daily Check-In & Check-Out (`trainer_attendances`).
 */

return function (\PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `trainer_attendances` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `gym_id` INT UNSIGNED NOT NULL,
            `branch_id` INT UNSIGNED NULL,
            `trainer_user_id` INT UNSIGNED NOT NULL,
            `work_date` DATE NOT NULL,
            `check_in_time` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `check_out_time` DATETIME NULL,
            `status` ENUM('checked_in', 'checked_out') NOT NULL DEFAULT 'checked_in',
            `notes` VARCHAR(255) NULL,
            UNIQUE KEY `uk_trainer_att_day` (`gym_id`, `trainer_user_id`, `work_date`),
            INDEX `idx_trainer_att_gym_date` (`gym_id`, `work_date`),
            CONSTRAINT `fk_ta_att_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_ta_att_user` FOREIGN KEY (`trainer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
};
