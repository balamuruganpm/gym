<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

/**
 * Daily Operations Service:
 * - Manual Check-In & Check-Out (Basic & Advance)
 * - QR Check-In & Check-Out with duplicate & status validation (Advance)
 * - Daily Collection Closing Reconciliation
 */
class AttendanceService
{
    public static function checkIn(
        int $gymId,
        int $memberId,
        int $actorUserId,
        ?string $notes = null,
        ?int $branchId = null,
        string $method = 'manual'
    ): int {
        $member = Database::fetchOne(
            "SELECT `id`, `branch_id`, `is_archived` FROM `members` WHERE `id` = :id AND `gym_id` = :g LIMIT 1",
            [':id' => $memberId, ':g' => $gymId]
        );
        if (!$member || (int) $member['is_archived'] === 1) {
            throw new InvalidArgumentException('Active member not found in this gym.');
        }

        $resolvedBranchId = $branchId ?: (!empty($member['branch_id']) ? (int) $member['branch_id'] : BranchService::getDefaultBranchId($gymId));
        $today = date('Y-m-d');
        $existing = Database::fetchOne(
            "SELECT `id`, `status` FROM `member_attendances` WHERE `gym_id` = :g AND `member_id` = :m AND `check_in_date` = :d LIMIT 1",
            [':g' => $gymId, ':m' => $memberId, ':d' => $today]
        );
        if ($existing) {
            if (($existing['status'] ?? 'checked_in') === 'checked_in') {
                throw new InvalidArgumentException('Member is already checked in today.');
            }
            throw new InvalidArgumentException('Member has already completed check-in/check-out today.');
        }

        $safeMethod = ($method === 'qr' && PlanEntitlement::hasFeature('qr_attendance', $gymId)) ? 'qr' : 'manual';

        return Database::transaction(function (\PDO $pdo) use ($gymId, $resolvedBranchId, $memberId, $today, $actorUserId, $notes, $safeMethod) {
            $stmt = $pdo->prepare("
                INSERT INTO `member_attendances` (`gym_id`, `branch_id`, `member_id`, `check_in_date`, `check_in_time`, `method`, `status`, `recorded_by_user_id`, `notes`)
                VALUES (:g, :b, :m, :d, NOW(), :method, 'checked_in', :u, :n)
            ");
            $stmt->execute([
                ':g' => $gymId,
                ':b' => $resolvedBranchId,
                ':m' => $memberId,
                ':d' => $today,
                ':method' => $safeMethod,
                ':u' => $actorUserId ?: null,
                ':n' => $notes ? trim($notes) : null,
            ]);
            return (int) $pdo->lastInsertId();
        });
    }

    public static function checkOut(int $gymId, int $memberId, int $actorUserId, ?string $notes = null): int
    {
        $today = date('Y-m-d');
        $existing = Database::fetchOne(
            "SELECT `id`, `status`, `notes` FROM `member_attendances` WHERE `gym_id` = :g AND `member_id` = :m AND `check_in_date` = :d LIMIT 1",
            [':g' => $gymId, ':m' => $memberId, ':d' => $today]
        );

        if (!$existing) {
            throw new InvalidArgumentException('Member has not checked in today.');
        }

        if (($existing['status'] ?? '') === 'checked_out') {
            throw new InvalidArgumentException('Member has already checked out today.');
        }

        $mergedNotes = $existing['notes'] ?? null;
        if ($notes && trim($notes) !== '') {
            $mergedNotes = $mergedNotes ? ($mergedNotes . ' | Out: ' . trim($notes)) : trim($notes);
        }

        Database::query("
            UPDATE `member_attendances`
            SET `check_out_time` = NOW(),
                `status` = 'checked_out',
                `checked_out_by_user_id` = :u,
                `notes` = :n
            WHERE `id` = :id AND `gym_id` = :g
        ", [
            ':u' => $actorUserId ?: null,
            ':n' => $mergedNotes,
            ':id' => (int) $existing['id'],
            ':g' => $gymId,
        ]);

        return (int) $existing['id'];
    }

    /**
     * Validate a member's QR token or member number and automatically Check-In or Check-Out.
     */
    public static function scanQr(int $gymId, string $code, int $actorUserId, ?int $branchId = null, string $action = 'auto'): array
    {
        if (!PlanEntitlement::hasFeature('qr_attendance', $gymId)) {
            throw new InvalidArgumentException('QR Attendance is available on the Advance Plan. Ask Super Admin to enable it.');
        }

        $trimmed = trim($code);
        if ($trimmed === '') {
            throw new InvalidArgumentException('QR code value is empty.');
        }

        $member = Database::fetchOne("
            SELECT `id`, `branch_id`, `member_number`, `first_name`, `last_name`, `is_archived`, `qr_token`
            FROM `members`
            WHERE `gym_id` = :g AND (`qr_token` = :tok OR `member_number` = :num)
            LIMIT 1
        ", [':g' => $gymId, ':tok' => $trimmed, ':num' => $trimmed]);

        if (!$member || (int) $member['is_archived'] === 1) {
            throw new InvalidArgumentException('No active member matches this QR code.');
        }

        $memberId = (int) $member['id'];
        $name = trim($member['first_name'] . ' ' . ($member['last_name'] ?? ''));

        // Validate active membership
        $activeMs = Database::fetchOne("
            SELECT `expiry_date`, `plan_name_snapshot`
            FROM `memberships`
            WHERE `gym_id` = :g AND `member_id` = :m AND `status` = 'active' AND `expiry_date` >= CURRENT_DATE()
            ORDER BY `expiry_date` DESC LIMIT 1
        ", [':g' => $gymId, ':m' => $memberId]);

        if (!$activeMs) {
            throw new InvalidArgumentException("{$name} does not have an active membership. Please renew before check-in.");
        }

        $today = date('Y-m-d');
        $existing = Database::fetchOne(
            "SELECT `id`, `status` FROM `member_attendances` WHERE `gym_id` = :g AND `member_id` = :m AND `check_in_date` = :d LIMIT 1",
            [':g' => $gymId, ':m' => $memberId, ':d' => $today]
        );

        if ($action === 'checkout' || ($action === 'auto' && $existing && ($existing['status'] ?? '') === 'checked_in')) {
            self::checkOut($gymId, $memberId, $actorUserId, 'QR scan check-out');
            return [
                'event' => 'check_out',
                'member' => $name,
                'member_number' => $member['member_number'],
                'message' => "{$name} checked out via QR.",
            ];
        }

        self::checkIn($gymId, $memberId, $actorUserId, 'QR scan check-in', $branchId, 'qr');
        return [
            'event' => 'check_in',
            'member' => $name,
            'member_number' => $member['member_number'],
            'message' => "{$name} checked in via QR ({$activeMs['plan_name_snapshot']}).",
        ];
    }

    public static function getTodayCheckIns(int $gymId, ?int $branchId = null): array
    {
        $sql = "
            SELECT a.*, m.member_number, m.first_name, m.last_name, m.phone, m.qr_token,
                   b.name AS branch_name
            FROM `member_attendances` a
            INNER JOIN `members` m ON m.id = a.member_id AND m.gym_id = a.gym_id
            LEFT JOIN `branches` b ON b.id = a.branch_id
            WHERE a.gym_id = :g AND a.check_in_date = CURRENT_DATE()
        ";
        $params = [':g' => $gymId];
        if ($branchId) {
            $sql .= " AND a.branch_id = :b";
            $params[':b'] = $branchId;
        }
        $sql .= " ORDER BY a.check_in_time DESC";
        return Database::fetchAll($sql, $params);
    }

    public static function getTodayStats(int $gymId, ?int $branchId = null): array
    {
        $sql = "
            SELECT
                COUNT(*) AS check_ins,
                COALESCE(SUM(CASE WHEN `check_out_time` IS NOT NULL OR `status` = 'checked_out' THEN 1 ELSE 0 END), 0) AS check_outs
            FROM `member_attendances`
            WHERE `gym_id` = :g AND `check_in_date` = CURRENT_DATE()
        ";
        $params = [':g' => $gymId];
        if ($branchId) {
            $sql .= " AND `branch_id` = :b";
            $params[':b'] = $branchId;
        }
        $row = Database::fetchOne($sql, $params);
        return [
            'check_ins' => (int) ($row['check_ins'] ?? 0),
            'check_outs' => (int) ($row['check_outs'] ?? 0),
        ];
    }

    public static function getDailyClosingSummary(int $gymId, ?string $date = null, ?int $branchId = null): array
    {
        $targetDate = $date ?: date('Y-m-d');
        $sql = "
            SELECT
                `payment_method`,
                COUNT(*) AS tx_count,
                COALESCE(SUM(CASE WHEN `status` = 'paid' THEN `amount` ELSE 0 END), '0.00') AS paid_total,
                COALESCE(SUM(CASE WHEN `status` = 'voided' THEN `amount` ELSE 0 END), '0.00') AS voided_total
            FROM `payments`
            WHERE `gym_id` = :g AND `payment_date` = :d
        ";
        $params = [':g' => $gymId, ':d' => $targetDate];
        if ($branchId) {
            $sql .= " AND `branch_id` = :b";
            $params[':b'] = $branchId;
        }
        $sql .= " GROUP BY `payment_method` ORDER BY `payment_method` ASC";
        return Database::fetchAll($sql, $params);
    }
}
