<?php

declare(strict_types=1);

/**
 * G7 Gym OS Migration:
 * - Basic / Advance plan entitlement columns on `gyms`
 * - Multi-branch `branches` table & `branch_id` scoping on core tables
 * - QR token on `members`
 * - Manual/QR Check-in & Check-out columns on `member_attendances`
 * - `branch_manager` role in `gym_users`
 * - Safe backfill of default "Main Branch" for existing gyms
 */

return function (\PDO $pdo): void {
    $hasColumn = function (string $table, string $column) use ($pdo): bool {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND COLUMN_NAME = :c
        ");
        $stmt->execute([':t' => $table, ':c' => $column]);
        return (int) $stmt->fetchColumn() > 0;
    };

    $hasIndex = function (string $table, string $indexName) use ($pdo): bool {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :t AND INDEX_NAME = :idx
        ");
        $stmt->execute([':t' => $table, ':idx' => $indexName]);
        return (int) $stmt->fetchColumn() > 0;
    };

    // 1. Plan tier & entitlement columns on `gyms`
    if (!$hasColumn('gyms', 'plan_tier')) {
        $pdo->exec("
            ALTER TABLE `gyms`
            ADD COLUMN `plan_tier` ENUM('basic', 'advance') NOT NULL DEFAULT 'basic' AFTER `status`
        ");
    }
    if (!$hasColumn('gyms', 'max_branches')) {
        $pdo->exec("
            ALTER TABLE `gyms`
            ADD COLUMN `max_branches` INT UNSIGNED NOT NULL DEFAULT 1 AFTER `plan_tier`
        ");
    }
    if (!$hasColumn('gyms', 'qr_attendance_enabled')) {
        $pdo->exec("
            ALTER TABLE `gyms`
            ADD COLUMN `qr_attendance_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `max_branches`
        ");
    }
    if (!$hasColumn('gyms', 'branch_manager_enabled')) {
        $pdo->exec("
            ALTER TABLE `gyms`
            ADD COLUMN `branch_manager_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `qr_attendance_enabled`
        ");
    }

    // 2. Multi-branch table `branches`
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `branches` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `gym_id` INT UNSIGNED NOT NULL,
            `name` VARCHAR(120) NOT NULL,
            `code` VARCHAR(32) NOT NULL,
            `address` TEXT NULL,
            `phone` VARCHAR(25) NULL,
            `email` VARCHAR(150) NULL,
            `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
            `is_default` TINYINT(1) NOT NULL DEFAULT 0,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY `uk_branches_gym_code` (`gym_id`, `code`),
            INDEX `idx_branches_gym_status` (`gym_id`, `status`),
            CONSTRAINT `fk_branches_gym` FOREIGN KEY (`gym_id`) REFERENCES `gyms` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // 3. Extend `gym_users.role` enum with `branch_manager`
    $roleCol = $pdo->query("SHOW COLUMNS FROM `gym_users` LIKE 'role'")->fetch(\PDO::FETCH_ASSOC);
    if ($roleCol && !str_contains((string) ($roleCol['Type'] ?? ''), "'branch_manager'")) {
        $pdo->exec("
            ALTER TABLE `gym_users`
            MODIFY COLUMN `role` ENUM('owner','staff','branch_manager','trainer','member') NOT NULL DEFAULT 'staff'
        ");
    }

    // 4. Add nullable `branch_id` + index + FK to core operational tables
    $branchTables = [
        'members' => 'fk_members_branch',
        'memberships' => 'fk_memberships_branch',
        'payments' => 'fk_payments_branch',
        'gym_users' => 'fk_gym_users_branch',
        'member_attendances' => 'fk_member_attendances_branch',
    ];

    foreach ($branchTables as $table => $fkName) {
        if (!$hasColumn($table, 'branch_id')) {
            $pdo->exec("
                ALTER TABLE `{$table}`
                ADD COLUMN `branch_id` INT UNSIGNED NULL AFTER `gym_id`
            ");
        }
        $idxName = "idx_{$table}_gym_branch";
        if (!$hasIndex($table, $idxName)) {
            $pdo->exec("
                ALTER TABLE `{$table}`
                ADD INDEX `{$idxName}` (`gym_id`, `branch_id`)
            ");
        }
        $fkCheck = $pdo->prepare("
            SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
            WHERE CONSTRAINT_SCHEMA = DATABASE()
              AND TABLE_NAME = :t
              AND CONSTRAINT_NAME = :fk
              AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ");
        $fkCheck->execute([':t' => $table, ':fk' => $fkName]);
        if ((int) $fkCheck->fetchColumn() === 0) {
            $pdo->exec("
                ALTER TABLE `{$table}`
                ADD CONSTRAINT `{$fkName}` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL
            ");
        }
    }

    // 5. Add unique `qr_token` on `members`
    if (!$hasColumn('members', 'qr_token')) {
        $pdo->exec("
            ALTER TABLE `members`
            ADD COLUMN `qr_token` VARCHAR(64) NULL AFTER `member_number`,
            ADD UNIQUE KEY `uk_members_qr_token` (`qr_token`)
        ");
    }

    // 6. Extend `member_attendances` for check-out & QR/manual method
    if (!$hasColumn('member_attendances', 'check_out_time')) {
        $pdo->exec("
            ALTER TABLE `member_attendances`
            ADD COLUMN `check_out_time` DATETIME NULL AFTER `check_in_time`
        ");
    }
    if (!$hasColumn('member_attendances', 'method')) {
        $pdo->exec("
            ALTER TABLE `member_attendances`
            ADD COLUMN `method` ENUM('manual', 'qr') NOT NULL DEFAULT 'manual' AFTER `check_out_time`
        ");
    }
    if (!$hasColumn('member_attendances', 'status')) {
        $pdo->exec("
            ALTER TABLE `member_attendances`
            ADD COLUMN `status` ENUM('checked_in', 'checked_out') NOT NULL DEFAULT 'checked_in' AFTER `method`
        ");
    }
    if (!$hasColumn('member_attendances', 'checked_out_by_user_id')) {
        $pdo->exec("
            ALTER TABLE `member_attendances`
            ADD COLUMN `checked_out_by_user_id` INT UNSIGNED NULL AFTER `recorded_by_user_id`
        ");
    }
    if (!$hasIndex('member_attendances', 'idx_attendance_gym_branch_date')) {
        $pdo->exec("
            ALTER TABLE `member_attendances`
            ADD INDEX `idx_attendance_gym_branch_date` (`gym_id`, `branch_id`, `check_in_date`)
        ");
    }

    // 7. Backfill default "Main Branch" for every gym & attach existing records
    $gyms = $pdo->query("SELECT `id`, `name`, `phone`, `email`, `address` FROM `gyms`")->fetchAll(\PDO::FETCH_ASSOC);
    foreach ($gyms as $gym) {
        $gymId = (int) $gym['id'];
        $existingBranch = $pdo->prepare("SELECT `id` FROM `branches` WHERE `gym_id` = :g ORDER BY `is_default` DESC, `id` ASC LIMIT 1");
        $existingBranch->execute([':g' => $gymId]);
        $branchId = $existingBranch->fetchColumn();

        if (!$branchId) {
            $ins = $pdo->prepare("
                INSERT INTO `branches` (`gym_id`, `name`, `code`, `address`, `phone`, `email`, `status`, `is_default`)
                VALUES (:g, 'Main Branch', 'MAIN', :addr, :phone, :email, 'active', 1)
            ");
            $ins->execute([
                ':g' => $gymId,
                ':addr' => $gym['address'] ?? null,
                ':phone' => $gym['phone'] ?? null,
                ':email' => $gym['email'] ?? null,
            ]);
            $branchId = (int) $pdo->lastInsertId();
        } else {
            $branchId = (int) $branchId;
        }

        foreach (['members', 'memberships', 'payments', 'gym_users', 'member_attendances'] as $tbl) {
            $upd = $pdo->prepare("UPDATE `{$tbl}` SET `branch_id` = :b WHERE `gym_id` = :g AND `branch_id` IS NULL");
            $upd->execute([':b' => $branchId, ':g' => $gymId]);
        }
    }

    // 8. Backfill QR tokens for members that don't have one
    $missingQr = $pdo->query("SELECT `id`, `gym_id` FROM `members` WHERE `qr_token` IS NULL OR `qr_token` = ''")->fetchAll(\PDO::FETCH_ASSOC);
    if (!empty($missingQr)) {
        $updQr = $pdo->prepare("UPDATE `members` SET `qr_token` = :tok WHERE `id` = :id");
        foreach ($missingQr as $m) {
            $tok = 'G7M-' . $m['gym_id'] . '-' . $m['id'] . '-' . strtoupper(bin2hex(random_bytes(4)));
            $updQr->execute([':tok' => $tok, ':id' => $m['id']]);
        }
    }
};
