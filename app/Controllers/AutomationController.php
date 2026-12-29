<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\Database;
use App\Services\MembershipService;
use App\Services\PlanEntitlement;
use App\Services\ReminderService;
use App\Services\Session;
use App\Services\TenantContext;

class AutomationController extends Controller
{
    public function index(): string
    {
        $gymId = TenantContext::getGymId();
        if (!PlanEntitlement::hasFeature('automation', $gymId)) {
            $this->redirect('dashboard', ['error' => 'Email & WhatsApp Automation is available on the Advance Plan only.']);
        }

        $gym = current_gym() ?? ['name' => 'G7 Gym OS'];
        $settings = $this->loadSettings($gymId);

        $logs = Database::fetchAll("
            SELECT rl.*, m.first_name, m.last_name, m.member_number, m.phone,
                   ms.plan_name_snapshot, ms.expiry_date
            FROM `reminder_logs` rl
            INNER JOIN `members` m ON m.id = rl.member_id
            LEFT JOIN `memberships` ms ON ms.id = rl.membership_id
            WHERE rl.gym_id = :g
            ORDER BY rl.id DESC
            LIMIT 50
        ", [':g' => $gymId]);

        $emailCount = (int) Database::query("SELECT COUNT(*) FROM `reminder_logs` WHERE `gym_id` = :g AND `channel` = 'email'", [':g' => $gymId])->fetchColumn();
        $waCount = (int) Database::query("SELECT COUNT(*) FROM `reminder_logs` WHERE `gym_id` = :g AND `channel` = 'whatsapp'", [':g' => $gymId])->fetchColumn();
        $expiringCount = count(MembershipService::getExpiringMembers($gymId, 15));

        return $this->view('automation.index', [
            'pageTitle' => 'Email & WhatsApp Automation - ' . company_info('brand_name', 'G7 Gym OS'),
            'gym' => $gym,
            'settings' => $settings,
            'logs' => $logs,
            'stats' => [
                'email_count' => $emailCount,
                'whatsapp_count' => $waCount,
                'upcoming_targets' => $expiringCount,
            ],
        ]);
    }

    public function saveSettings(): void
    {
        $gymId = TenantContext::getGymId();
        if (!PlanEntitlement::hasFeature('automation', $gymId)) {
            $this->redirect('dashboard', ['error' => 'Automation requires the Advance Plan.']);
        }

        $autoMaster = (!empty($_POST['auto_email_enabled']) || !empty($_POST['auto_whatsapp_enabled'])) ? '1' : '0';
        $autoEmail = !empty($_POST['auto_email_enabled']) ? '1' : '0';
        $autoWa = !empty($_POST['auto_whatsapp_enabled']) ? '1' : '0';
        $template = trim((string) ($_POST['whatsapp_reminder_template'] ?? ''));
        if ($template === '') {
            $template = 'Hi {name}, your membership at {gym_name} expires on {expiry_date}. Please renew to continue your workout streak!';
        }

        $pairs = [
            'auto_reminders_enabled' => $autoMaster,
            'auto_email_enabled' => $autoEmail,
            'auto_whatsapp_enabled' => $autoWa,
            'whatsapp_reminder_template' => $template,
        ];

        foreach ($pairs as $k => $v) {
            Database::query("
                INSERT INTO `gym_settings` (`gym_id`, `setting_key`, `setting_value`, `created_at`, `updated_at`)
                VALUES (:g, :k, :v, NOW(), NOW())
                ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`), `updated_at` = NOW()
            ", [':g' => $gymId, ':k' => $k, ':v' => $v]);
        }

        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        Database::query("
            INSERT INTO `audit_logs` (`gym_id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `created_at`)
            VALUES (:g, :u, 'automation.updated', 'gym', :eid, :d, NOW())
        ", [
            ':g' => $gymId,
            ':u' => $userId ?: null,
            ':eid' => $gymId,
            ':d' => json_encode(['email' => $autoEmail, 'whatsapp' => $autoWa]),
        ]);

        $this->redirect('automation', ['success' => 'Email & WhatsApp automation settings saved!']);
    }

    public function runNow(): void
    {
        $gymId = TenantContext::getGymId();
        if (!PlanEntitlement::hasFeature('automation', $gymId)) {
            $this->redirect('dashboard', ['error' => 'Automation requires the Advance Plan.']);
        }

        $summary = ReminderService::runAutomatedReminders($gymId);
        $this->redirect('automation', [
            'success' => "Automation executed: {$summary['emails_sent']} Email(s) sent, {$summary['whatsapp_queued']} WhatsApp reminder(s) queued, {$summary['skipped_duplicate']} already sent.",
        ]);
    }

    private function loadSettings(int $gymId): array
    {
        $defaults = [
            'auto_reminders_enabled' => '1',
            'auto_email_enabled' => '1',
            'auto_whatsapp_enabled' => '1',
            'whatsapp_reminder_template' => 'Hi {name}, your membership at {gym_name} expires on {expiry_date}. Please renew to continue your workout streak!',
        ];
        $rows = Database::fetchAll(
            "SELECT `setting_key`, `setting_value` FROM `gym_settings` WHERE `gym_id` = :g",
            [':g' => $gymId]
        );
        foreach ($rows as $r) {
            if (array_key_exists($r['setting_key'], $defaults)) {
                $defaults[$r['setting_key']] = (string) $r['setting_value'];
            }
        }
        return $defaults;
    }
}
