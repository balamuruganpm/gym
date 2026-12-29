<?php

declare(strict_types=1);

/**
 * Migration: Add `can_register_members` permission flag to `gym_users`
 * so Owners can grant/revoke member registration access per Trainer.
 */

return function (\PDO $pdo): void {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'gym_users' AND COLUMN_NAME = 'can_register_members'
    ");
    $stmt->execute();
    if ((int) $stmt->fetchColumn() === 0) {
        $pdo->exec("
            ALTER TABLE `gym_users`
            ADD COLUMN `can_register_members` TINYINT(1) NOT NULL DEFAULT 0 AFTER `is_active`
        ");
    }
};
