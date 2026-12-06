<?php

declare(strict_types=1);

/**
 * Phase 19 Migration: Razorpay Online Payment Orders Table.
 */

return function (\PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `razorpay_orders` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `gym_id` INT UNSIGNED NOT NULL,
            `member_id` INT UNSIGNED NOT NULL,
            `membership_id` INT UNSIGNED NOT NULL,
            `initiated_by_user_id` INT UNSIGNED NULL,
            `razorpay_order_id` VARCHAR(80) NOT NULL,
            `razorpay_payment_id` VARCHAR(80) NULL,
            `amount_paise` BIGINT UNSIGNED NOT NULL,
            `currency` VARCHAR(10) NOT NULL DEFAULT 'INR',
            `status` ENUM('created', 'paid', 'failed') NOT NULL DEFAULT 'created',
            `payment_id` INT UNSIGNED NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `paid_at` DATETIME NULL,
            UNIQUE KEY `uk_rzp_order_id` (`razorpay_order_id`),
            UNIQUE KEY `uk_rzp_payment_id` (`razorpay_payment_id`),
            INDEX `idx_rzp_gym_member` (`gym_id`, `member_id`),
            CONSTRAINT `fk_rzp_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_rzp_tenant_member` FOREIGN KEY (`gym_id`, `member_id`) REFERENCES `members` (`gym_id`, `id`) ON DELETE CASCADE,
            CONSTRAINT `fk_rzp_tenant_membership` FOREIGN KEY (`gym_id`, `membership_id`) REFERENCES `memberships` (`gym_id`, `id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
};

