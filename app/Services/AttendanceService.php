<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Daily Operations Service: Member Check-In Attendance & Daily Collection Closing.
 */
class AttendanceService
{
    public static function checkIn(int $gymId, int $memberId, int $actorUserId, ?string $notes = null): int
    {
        $member = Database::fetchOne(
            "SELECT `id`, `is_archived` FROM `members` WHERE `id` = :id AND `gym_id` = :g LIMIT 1",
            [':id' => $memberId, ':g' => $gymId]
        );
        if (!$member || (int) $member['is_archived'] === 1) {
            throw new \InvalidArgumentException('Active member not found in this gym.');
        }

        $today = date('Y-m-d');
        $existing = Database::fetchOne(
            "SELECT `id` FROM `member_attendances` WHERE `gym_id` = :g AND `member_id` = :m AND `check_in_date` = :d LIMIT 1",
            [':g' => $gymId, ':m' => $memberId, ':d' => $today]
        );
        if ($existing) {
            throw new \InvalidArgumentException('Member has already checked in today.');
        }

        return Database::transaction(function (\PDO $pdo) use ($gymId, $memberId, $today, $actorUserId, $notes) {
            $stmt = $pdo->prepare("
                INSERT INTO `member_attendances` (`gym_id`, `member_id`, `check_in_date`, `check_in_time`, `recorded_by_user_id`, `notes`)
                VALUES (:g, :m, :d, NOW(), :u, :n)
            ");
            $stmt->execute([
                ':g' => $gymId,
                ':m' => $memberId,
                ':d' => $today,
                ':u' => $actorUserId ?: null,
                ':n' => $notes ? trim($notes) : null,
            ]);
            return (int) $pdo->lastInsertId();
        });
    }

    public static function getTodayCheckIns(int $gymId): array
    {
        return Database::fetchAll("
            SELECT a.*, m.member_number, m.first_name, m.last_name, m.phone
            FROM `member_attendances` a
            INNER JOIN `members` m ON m.id = a.member_id AND m.gym_id = a.gym_id
            WHERE a.gym_id = :g AND a.check_in_date = CURRENT_DATE()
            ORDER BY a.check_in_time DESC
        ", [':g' => $gymId]);
    }

    /**
     * Daily collection closing reconciliation grouped by payment method.
     */
    public static function getDailyClosingSummary(int $gymId, ?string $date = null): array
    {
        $targetDate = $date ?: date('Y-m-d');
        return Database::fetchAll("
            SELECT
                `payment_method`,
                COUNT(*) AS tx_count,
                COALESCE(SUM(CASE WHEN `status` = 'paid' THEN `amount` ELSE 0 END), '0.00') AS paid_total,
                COALESCE(SUM(CASE WHEN `status` = 'voided' THEN `amount` ELSE 0 END), '0.00') AS voided_total
            FROM `payments`
            WHERE `gym_id` = :g AND `payment_date` = :d
            GROUP BY `payment_method`
            ORDER BY `payment_method` ASC
        ", [':g' => $gymId, ':d' => $targetDate]);
    }
}

