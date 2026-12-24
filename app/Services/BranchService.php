<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

/**
 * Multi-branch operations & scoping helper.
 */
final class BranchService
{
    public static function allForGym(int $gymId, bool $activeOnly = false): array
    {
        $sql = "SELECT * FROM `branches` WHERE `gym_id` = :g";
        if ($activeOnly) {
            $sql .= " AND `status` = 'active'";
        }
        $sql .= " ORDER BY `is_default` DESC, `id` ASC";
        return Database::fetchAll($sql, [':g' => $gymId]);
    }

    public static function find(int $gymId, int $branchId): ?array
    {
        return Database::fetchOne(
            "SELECT * FROM `branches` WHERE `id` = :id AND `gym_id` = :g LIMIT 1",
            [':id' => $branchId, ':g' => $gymId]
        );
    }

    public static function getDefaultBranchId(int $gymId): int
    {
        $row = Database::fetchOne(
            "SELECT `id` FROM `branches` WHERE `gym_id` = :g ORDER BY `is_default` DESC, `id` ASC LIMIT 1",
            [':g' => $gymId]
        );
        if ($row) {
            return (int) $row['id'];
        }

        // Guarantee a default branch always exists for every gym
        Database::query("
            INSERT INTO `branches` (`gym_id`, `name`, `code`, `status`, `is_default`)
            VALUES (:g, 'Main Branch', 'MAIN', 'active', 1)
        ", [':g' => $gymId]);
        return (int) Database::getConnection()->lastInsertId();
    }

    /**
     * Resolve the active branch filter for the current request:
     * - Returns null for "All Branches" (owner/staff on Advance Plan).
     * - Always returns assigned branch_id for branch_manager or trainer if set.
     * - Validates requested branch_id belongs to the current gym.
     */
    public static function resolveSelectedBranchId(int $gymId, ?int $requestedBranchId = null): ?int
    {
        $role = user_role();
        $userBranchId = Session::get('user_branch_id');

        if ($role === 'branch_manager' && $userBranchId) {
            return (int) $userBranchId;
        }

        if (!PlanEntitlement::isAdvance($gymId)) {
            return null;
        }

        if ($requestedBranchId !== null && $requestedBranchId > 0) {
            $branch = self::find($gymId, $requestedBranchId);
            if ($branch) {
                Session::set('selected_branch_id', (int) $branch['id']);
                return (int) $branch['id'];
            }
        } elseif ($requestedBranchId === 0) {
            Session::remove('selected_branch_id');
            return null;
        }

        $stored = Session::get('selected_branch_id');
        if ($stored && (int) $stored > 0 && self::find($gymId, (int) $stored)) {
            return (int) $stored;
        }

        return null;
    }

    public static function create(int $gymId, array $data): int
    {
        $ent = PlanEntitlement::forGym($gymId);
        if (!$ent['is_advance']) {
            throw new InvalidArgumentException('Multi-branch creation requires the Advance Plan.');
        }

        $currentCount = (int) Database::query(
            "SELECT COUNT(*) FROM `branches` WHERE `gym_id` = :g",
            [':g' => $gymId]
        )->fetchColumn();

        if ($currentCount >= (int) $ent['max_branches']) {
            throw new InvalidArgumentException("Branch limit reached ({$ent['max_branches']} branches allowed on current plan). Ask Super Admin to raise the limit.");
        }

        $name = trim((string) ($data['name'] ?? ''));
        $code = strtoupper(preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($data['code'] ?? '')));
        if ($name === '') {
            throw new InvalidArgumentException('Branch name is required.');
        }
        if ($code === '') {
            $code = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 6)) . ($currentCount + 1);
        }

        $exists = Database::fetchOne(
            "SELECT `id` FROM `branches` WHERE `gym_id` = :g AND `code` = :c LIMIT 1",
            [':g' => $gymId, ':c' => $code]
        );
        if ($exists) {
            throw new InvalidArgumentException("Branch code '{$code}' already exists in this gym.");
        }

        Database::query("
            INSERT INTO `branches` (`gym_id`, `name`, `code`, `address`, `phone`, `email`, `status`, `is_default`)
            VALUES (:g, :name, :code, :address, :phone, :email, 'active', 0)
        ", [
            ':g' => $gymId,
            ':name' => $name,
            ':code' => $code,
            ':address' => !empty($data['address']) ? trim((string) $data['address']) : null,
            ':phone' => !empty($data['phone']) ? trim((string) $data['phone']) : null,
            ':email' => !empty($data['email']) ? trim((string) $data['email']) : null,
        ]);

        return (int) Database::getConnection()->lastInsertId();
    }

    public static function update(int $gymId, int $branchId, array $data): void
    {
        $branch = self::find($gymId, $branchId);
        if (!$branch) {
            throw new InvalidArgumentException('Branch not found in this gym.');
        }

        $name = trim((string) ($data['name'] ?? $branch['name']));
        if ($name === '') {
            throw new InvalidArgumentException('Branch name is required.');
        }

        $status = in_array(($data['status'] ?? $branch['status']), ['active', 'inactive'], true)
            ? (string) ($data['status'] ?? $branch['status'])
            : 'active';

        if (!empty($branch['is_default']) && $status === 'inactive') {
            throw new InvalidArgumentException('The default Main Branch cannot be deactivated.');
        }

        Database::query("
            UPDATE `branches`
            SET `name` = :name, `address` = :address, `phone` = :phone, `email` = :email, `status` = :status, `updated_at` = NOW()
            WHERE `id` = :id AND `gym_id` = :g
        ", [
            ':name' => $name,
            ':address' => isset($data['address']) ? (trim((string) $data['address']) ?: null) : $branch['address'],
            ':phone' => isset($data['phone']) ? (trim((string) $data['phone']) ?: null) : $branch['phone'],
            ':email' => isset($data['email']) ? (trim((string) $data['email']) ?: null) : $branch['email'],
            ':status' => $status,
            ':id' => $branchId,
            ':g' => $gymId,
        ]);
    }
}

