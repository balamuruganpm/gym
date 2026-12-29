<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Membership Expiry & Overdue Reminder Service (Email + WhatsApp).
 *
 * Supports:
 * - Automated scheduled reminders at 15, 10, 5, 2, 1, 0 days and overdue (-1, -3, -7 days).
 * - Manual one-click Email & WhatsApp reminders from Renewals and Member Profile.
 * - Deduplication via `reminder_logs` so automated runs never duplicate milestone alerts.
 */
class ReminderService
{
    /** @var int[] Days relative to expiry_date (positive = before expiry, 0 = today, negative = overdue) */
    public const AUTO_MILESTONES = [15, 10, 5, 2, 1, 0, -1, -3, -7];

    /**
     * Build subject & body for email reminders.
     *
     * @return array{subject: string, body: string}
     */
    public static function buildEmailContent(array $gym, array $member, array $membership, int $daysDiff): array
    {
        $gymName = (string) ($gym['name'] ?? 'GymFlow');
        $firstName = (string) ($member['first_name'] ?? 'Member');
        $plan = (string) ($membership['plan_name_snapshot'] ?? 'Membership');
        $expiryDate = date('d M Y', strtotime((string) $membership['expiry_date']));

        if ($daysDiff > 0) {
            $subject = "{$gymName}: Your {$plan} membership expires in {$daysDiff} " . ($daysDiff === 1 ? 'day' : 'days');
            $body = "Hi {$firstName},\n\n"
                . "This is a friendly reminder from {$gymName} that your {$plan} membership will expire in {$daysDiff} "
                . ($daysDiff === 1 ? 'day' : 'days') . " (on {$expiryDate}).\n\n"
                . "You can renew online anytime from your Member Portal or visit the front desk.\n\n"
                . "Regards,\n{$gymName}";
        } elseif ($daysDiff === 0) {
            $subject = "{$gymName}: Your {$plan} membership expires TODAY ({$expiryDate})";
            $body = "Hi {$firstName},\n\n"
                . "Your {$plan} membership at {$gymName} expires today ({$expiryDate}).\n\n"
                . "Please renew online in your Member Portal or at the front desk to keep uninterrupted access.\n\n"
                . "Regards,\n{$gymName}";
        } else {
            $overdue = abs($daysDiff);
            $subject = "{$gymName}: Your {$plan} membership expired {$overdue} " . ($overdue === 1 ? 'day' : 'days') . ' ago';
            $body = "Hi {$firstName},\n\n"
                . "Your {$plan} membership at {$gymName} expired on {$expiryDate} ({$overdue} "
                . ($overdue === 1 ? 'day' : 'days') . " ago).\n\n"
                . "Renew today from your Member Portal or visit the front desk to reactivate your pass.\n\n"
                . "Regards,\n{$gymName}";
        }

        return ['subject' => $subject, 'body' => $body];
    }

    /**
     * Send an email reminder (via PHP mail() or logged delivery) and record in `reminder_logs`.
     */
    public static function sendEmailReminder(
        int $gymId,
        array $gym,
        array $member,
        array $membership,
        int $daysDiff,
        string $triggerType = 'manual',
        ?int $milestoneDays = null
    ): bool {
        $to = trim((string) ($member['email'] ?? ''));
        if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
            self::logReminder($gymId, (int) $member['id'], (int) $membership['id'], 'email', $milestoneDays, $triggerType, $to ?: 'missing', 'failed', 'Member has no valid email address');
            return false;
        }

        $msg = self::buildEmailContent($gym, $member, $membership, $daysDiff);
        $fromEmail = trim((string) ($gym['email'] ?? '')) ?: 'noreply@gymflow.local';
        $headers = "From: " . ($gym['name'] ?? 'GymFlow') . " <{$fromEmail}>\r\n"
            . "Reply-To: {$fromEmail}\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n";

        $sent = @mail($to, $msg['subject'], $msg['body'], $headers);
        $status = $sent ? 'sent' : 'queued';
        $err = $sent ? null : 'Local PHP mail() transport unavailable; logged for SMTP/mail queue';

        Logger::info('Membership email reminder processed', [
            'gym_id' => $gymId,
            'member_id' => (int) $member['id'],
            'to' => $to,
            'days_diff' => $daysDiff,
            'trigger' => $triggerType,
            'status' => $status,
        ]);

        self::logReminder($gymId, (int) $member['id'], (int) $membership['id'], 'email', $milestoneDays, $triggerType, $to, $status, $err);
        return true;
    }

    /**
     * Generate WhatsApp reminder link and record in `reminder_logs`.
     */
    public static function buildAndLogWhatsAppReminder(
        int $gymId,
        array $gym,
        array $member,
        array $membership,
        int $daysDiff,
        string $triggerType = 'manual',
        ?int $milestoneDays = null,
        bool $recordLog = true
    ): string {
        $waUrl = MembershipService::generateWhatsAppReminder($gym, $member, array_merge($membership, [
            'days_left' => $daysDiff,
            'days_overdue' => $daysDiff < 0 ? abs($daysDiff) : 0,
        ]));

        if ($recordLog) {
            $phone = (string) ($member['phone'] ?? '');
            self::logReminder($gymId, (int) $member['id'], (int) $membership['id'], 'whatsapp', $milestoneDays, $triggerType, $phone, 'sent', null);
        }

        return $waUrl;
    }

    /**
     * Run automated reminders for all milestones (15, 10, 5, 2, 1, 0, -1, -3, -7 days).
     *
     * @return array{checked: int, emails_sent: int, whatsapp_queued: int, skipped_duplicate: int}
     */
    public static function runAutomatedReminders(?int $onlyGymId = null): array
    {
        $summary = ['checked' => 0, 'emails_sent' => 0, 'whatsapp_queued' => 0, 'skipped_duplicate' => 0];

        $gymSql = "SELECT * FROM `gyms` WHERE `status` = 'active'";
        $gymParams = [];
        if ($onlyGymId !== null) {
            $gymSql .= " AND `id` = :gid";
            $gymParams[':gid'] = $onlyGymId;
        }
        $gyms = Database::fetchAll($gymSql, $gymParams);

        $milestonesCsv = implode(',', self::AUTO_MILESTONES);

        foreach ($gyms as $gym) {
            $gymId = (int) $gym['id'];

            // Check if automated reminders are disabled for this gym (enabled by default)
            $autoSetting = Database::fetchOne(
                "SELECT `setting_value` FROM `gym_settings` WHERE `gym_id` = :g AND `setting_key` = 'auto_reminders_enabled' LIMIT 1",
                [':g' => $gymId]
            );
            if ($autoSetting && $autoSetting['setting_value'] === '0') {
                continue;
            }

            if (!PlanEntitlement::hasFeature('automation', $gymId)) {
                continue;
            }

            $emailEnabled = true;
            $whatsappEnabled = true;
            $stRows = Database::fetchAll(
                "SELECT `setting_key`, `setting_value` FROM `gym_settings`
                 WHERE `gym_id` = :g AND `setting_key` IN ('auto_email_enabled', 'auto_whatsapp_enabled')",
                [':g' => $gymId]
            );
            foreach ($stRows as $sr) {
                if ($sr['setting_key'] === 'auto_email_enabled') {
                    $emailEnabled = $sr['setting_value'] !== '0';
                } elseif ($sr['setting_key'] === 'auto_whatsapp_enabled') {
                    $whatsappEnabled = $sr['setting_value'] !== '0';
                }
            }

            $candidates = Database::fetchAll("
                SELECT
                    m.id AS member_id, m.member_number, m.first_name, m.last_name, m.phone, m.email,
                    mem.id AS membership_id, mem.plan_name_snapshot, mem.start_date, mem.expiry_date,
                    DATEDIFF(mem.expiry_date, CURRENT_DATE()) AS days_diff
                FROM `members` m
                INNER JOIN (
                    SELECT m1.*
                    FROM `memberships` m1
                    INNER JOIN (
                        SELECT member_id, MAX(id) AS max_id
                        FROM `memberships`
                        WHERE `gym_id` = :g1 AND `status` != 'cancelled'
                        GROUP BY member_id
                    ) m2 ON m1.id = m2.max_id
                ) mem ON mem.member_id = m.id
                WHERE m.gym_id = :g2
                  AND m.is_archived = 0
                  AND DATEDIFF(mem.expiry_date, CURRENT_DATE()) IN ({$milestonesCsv})
            ", [':g1' => $gymId, ':g2' => $gymId]);

            foreach ($candidates as $row) {
                $summary['checked']++;
                $daysDiff = (int) $row['days_diff'];
                $member = [
                    'id' => (int) $row['member_id'],
                    'first_name' => $row['first_name'],
                    'last_name' => $row['last_name'],
                    'phone' => $row['phone'],
                    'email' => $row['email'],
                ];
                $membership = [
                    'id' => (int) $row['membership_id'],
                    'plan_name_snapshot' => $row['plan_name_snapshot'],
                    'expiry_date' => $row['expiry_date'],
                ];

                // Email milestone deduplication
                if ($emailEnabled) {
                    if (!self::alreadySentAuto($gymId, (int) $row['membership_id'], 'email', $daysDiff)) {
                        if (self::sendEmailReminder($gymId, $gym, $member, $membership, $daysDiff, 'auto', $daysDiff)) {
                            $summary['emails_sent']++;
                        }
                    } else {
                        $summary['skipped_duplicate']++;
                    }
                }

                // WhatsApp milestone deduplication (generates & logs queued/sent)
                if ($whatsappEnabled) {
                    if (!self::alreadySentAuto($gymId, (int) $row['membership_id'], 'whatsapp', $daysDiff)) {
                        self::buildAndLogWhatsAppReminder($gymId, $gym, $member, $membership, $daysDiff, 'auto', $daysDiff, true);
                        $summary['whatsapp_queued']++;
                    } else {
                        $summary['skipped_duplicate']++;
                    }
                }
            }
        }

        return $summary;
    }

    private static function alreadySentAuto(int $gymId, int $membershipId, string $channel, int $milestoneDays): bool
    {
        $row = Database::fetchOne(
            "SELECT `id` FROM `reminder_logs`
             WHERE `gym_id` = :g AND `membership_id` = :ms AND `channel` = :ch AND `milestone_days` = :md AND `trigger_type` = 'auto'
             LIMIT 1",
            [':g' => $gymId, ':ms' => $membershipId, ':ch' => $channel, ':md' => $milestoneDays]
        );
        return $row !== null;
    }

    private static function logReminder(
        int $gymId,
        int $memberId,
        int $membershipId,
        string $channel,
        ?int $milestoneDays,
        string $triggerType,
        string $recipient,
        string $status,
        ?string $errorMessage
    ): void {
        Database::query(
            "INSERT INTO `reminder_logs` (`gym_id`, `member_id`, `membership_id`, `channel`, `milestone_days`, `trigger_type`, `recipient`, `status`, `error_message`, `sent_at`)
             VALUES (:g, :m, :ms, :ch, :md, :tt, :rec, :st, :err, NOW())",
            [
                ':g' => $gymId,
                ':m' => $memberId,
                ':ms' => $membershipId,
                ':ch' => $channel,
                ':md' => $milestoneDays,
                ':tt' => $triggerType,
                ':rec' => substr($recipient, 0, 180),
                ':st' => $status,
                ':err' => $errorMessage ? substr($errorMessage, 0, 255) : null,
            ]
        );
    }
}

