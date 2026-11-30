<?php

declare(strict_types=1);

/**
 * Phase 10B Migration: Composite Tenant Integrity, Indexes, and Phase 11 Financial Schema Prep.
 *
 * Non-destructive, idempotent, forward-only migration:
 * 1. Adds composite (gym_id, id) unique keys to tenant-owned parent tables.
 * 2. Enforces composite tenant-consistent foreign keys across child tables.
 * 3. Adds missing query performance and uniqueness indexes.
 * 4. Adds `payments.idempotency_key` + unique index and financial CHECK constraints for Phase 11.
 */

return function (\PDO $pdo): void {
    $dbName = (string) $pdo->query("SELECT DATABASE()")->fetchColumn();

    $hasIndex = static function (string $table, string $indexName) use ($pdo, $dbName): bool {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS
            WHERE TABLE_SCHEMA = :db AND TABLE_NAME = :tbl AND INDEX_NAME = :idx
        ");
        $stmt->execute([':db' => $dbName, ':tbl' => $table, ':idx' => $indexName]);
        return (int) $stmt->fetchColumn() > 0;
    };

    $hasConstraint = static function (string $table, string $constraintName) use ($pdo, $dbName): bool {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = :db AND TABLE_NAME = :tbl AND CONSTRAINT_NAME = :con
        ");
        $stmt->execute([':db' => $dbName, ':tbl' => $table, ':con' => $constraintName]);
        return (int) $stmt->fetchColumn() > 0;
    };

    $hasColumn = static function (string $table, string $columnName) use ($pdo, $dbName): bool {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = :db AND TABLE_NAME = :tbl AND COLUMN_NAME = :col
        ");
        $stmt->execute([':db' => $dbName, ':tbl' => $table, ':col' => $columnName]);
        return (int) $stmt->fetchColumn() > 0;
    };

    // 1. Composite (gym_id, id) unique keys on parent tables to support tenant-consistent FKs
    $compositeKeys = [
        ['members', 'uk_members_gym_id', '`gym_id`, `id`'],
        ['membership_plans', 'uk_plans_gym_id', '`gym_id`, `id`'],
        ['memberships', 'uk_memberships_gym_id', '`gym_id`, `id`'],
        ['payments', 'uk_payments_gym_id', '`gym_id`, `id`'],
        ['training_sessions', 'uk_ts_gym_id', '`gym_id`, `id`'],
    ];
    foreach ($compositeKeys as [$table, $idxName, $cols]) {
        if (!$hasIndex($table, $idxName)) {
            $pdo->exec("ALTER TABLE `{$table}` ADD UNIQUE KEY `{$idxName}` ({$cols})");
        }
    }

    // 2. Composite tenant-consistent foreign keys
    $tenantFks = [
        ['memberships', 'fk_memberships_tenant_member', '(`gym_id`, `member_id`)', '`members` (`gym_id`, `id`)', 'ON DELETE CASCADE'],
        ['payments', 'fk_payments_tenant_member', '(`gym_id`, `member_id`)', '`members` (`gym_id`, `id`)', 'ON DELETE CASCADE'],
        ['payments', 'fk_payments_tenant_membership', '(`gym_id`, `membership_id`)', '`memberships` (`gym_id`, `id`)', 'ON DELETE CASCADE'],
        ['payment_reversals', 'fk_reversals_tenant_payment', '(`gym_id`, `payment_id`)', '`payments` (`gym_id`, `id`)', 'ON DELETE CASCADE'],
        ['member_payment_requests', 'fk_mpr_tenant_member', '(`gym_id`, `member_id`)', '`members` (`gym_id`, `id`)', 'ON DELETE CASCADE'],
        ['member_payment_requests', 'fk_mpr_tenant_membership', '(`gym_id`, `membership_id`)', '`memberships` (`gym_id`, `id`)', 'ON DELETE CASCADE'],
        ['trainer_member_assignments', 'fk_tma_tenant_member', '(`gym_id`, `member_id`)', '`members` (`gym_id`, `id`)', 'ON DELETE CASCADE'],
        ['training_sessions', 'fk_ts_tenant_member', '(`gym_id`, `member_id`)', '`members` (`gym_id`, `id`)', 'ON DELETE CASCADE'],
        ['training_progress_records', 'fk_tpr_tenant_member', '(`gym_id`, `member_id`)', '`members` (`gym_id`, `id`)', 'ON DELETE CASCADE'],
    ];
    foreach ($tenantFks as [$table, $fkName, $cols, $ref, $onDelete]) {
        if (!$hasConstraint($table, $fkName)) {
            $pdo->exec("ALTER TABLE `{$table}` ADD CONSTRAINT `{$fkName}` FOREIGN KEY {$cols} REFERENCES {$ref} {$onDelete}");
        }
    }

    // 3. Query performance & uniqueness indexes
    $perfIndexes = [
        ['members', 'idx_members_gym_name', 'INDEX `idx_members_gym_name` (`gym_id`, `first_name`, `last_name`)'],
        ['payments', 'idx_payments_gym_status_date', 'INDEX `idx_payments_gym_status_date` (`gym_id`, `status`, `payment_date`)'],
        ['memberships', 'idx_memberships_gym_member_status', 'INDEX `idx_memberships_gym_member_status` (`gym_id`, `member_id`, `status`)'],
        ['member_payment_requests', 'uk_mpr_payment_id', 'UNIQUE KEY `uk_mpr_payment_id` (`payment_id`)'],
    ];
    foreach ($perfIndexes as [$table, $idxName, $ddl]) {
        if (!$hasIndex($table, $idxName)) {
            $pdo->exec("ALTER TABLE `{$table}` ADD {$ddl}");
        }
    }

    // 4. Phase 11 Financial Schema Prep: Idempotency key on payments
    if (!$hasColumn('payments', 'idempotency_key')) {
        $pdo->exec("ALTER TABLE `payments` ADD COLUMN `idempotency_key` VARCHAR(64) NULL AFTER `reference_number`");
    }
    if (!$hasIndex('payments', 'uk_payments_gym_idempotency')) {
        $pdo->exec("ALTER TABLE `payments` ADD UNIQUE KEY `uk_payments_gym_idempotency` (`gym_id`, `idempotency_key`)");
    }

    // 5. Financial CHECK constraints (MySQL 8.0.16+)
    $checks = [
        ['payments', 'chk_payments_amount_positive', '(`amount` > 0)'],
        ['payment_reversals', 'chk_reversals_amount_positive', '(`amount` > 0)'],
        ['member_payment_requests', 'chk_mpr_amount_positive', '(`amount` > 0)'],
        ['memberships', 'chk_memberships_amounts_non_neg', '(`original_price` >= 0 AND `discount_amount` >= 0 AND `agreed_price` >= 0)'],
        ['memberships', 'chk_memberships_dates_valid', '(`expiry_date` >= `start_date`)'],
    ];
    foreach ($checks as [$table, $chkName, $expr]) {
        if (!$hasConstraint($table, $chkName)) {
            $pdo->exec("ALTER TABLE `{$table}` ADD CONSTRAINT `{$chkName}` CHECK {$expr}");
        }
    }
};

