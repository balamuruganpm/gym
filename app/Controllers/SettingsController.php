<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\Database;
use App\Services\Policy;
use App\Services\RazorpayService;
use App\Services\Session;
use App\Services\TenantContext;
use App\Validators\Validator;

class SettingsController extends Controller
{
    public function index(): string
    {
        $gymId = TenantContext::getGymId();
        $userRole = (string) (Session::get('user.role') ?? Session::get('user_role') ?? '');

        if (!Policy::allows($userRole, 'settings.manage') && !Policy::isReadOnlySupportMode()) {
            $this->redirect('dashboard', ['error' => 'Only the gym owner can access gym profile settings.']);
        }

        $gym = Database::fetchOne("SELECT * FROM `gyms` WHERE `id` = :id LIMIT 1", [':id' => $gymId]);
        $razorpay = RazorpayService::getPublicConfig($gymId);
        $extraSettings = [];
        $rows = Database::fetchAll(
            "SELECT `setting_key`, `setting_value` FROM `gym_settings` WHERE `gym_id` = :g AND `setting_key` IN ('gym_upi_id', 'auto_reminders_enabled')",
            [':g' => $gymId]
        );
        foreach ($rows as $r) {
            $extraSettings[$r['setting_key']] = (string) $r['setting_value'];
        }

        return $this->view('settings.index', [
            'pageTitle' => 'Gym Settings & Preferences - GymFlow',
            'gym' => $gym,
            'razorpay' => $razorpay,
            'gymUpiId' => $extraSettings['gym_upi_id'] ?? '',
            'autoRemindersEnabled' => ($extraSettings['auto_reminders_enabled'] ?? '1') !== '0',
        ]);
    }

    public function update(): void
    {
        $gymId = TenantContext::getGymId();
        $userRole = (string) (Session::get('user.role') ?? Session::get('user_role') ?? '');

        if (!Policy::allows($userRole, 'settings.manage')) {
            $this->back(['error' => 'Only the gym owner can update gym profile settings.']);
        }

        $validator = Validator::make($_POST, [
            'name' => 'required|min:2|max:150',
            'phone' => 'required|min:8|max:25',
        ]);

        if ($validator->fails()) {
            $this->back(['errors' => $validator->errors()]);
        }

        $name = trim($_POST['name']);
        $phone = trim($_POST['phone']);
        $email = !empty($_POST['email']) ? strtolower(trim($_POST['email'])) : null;
        $address = !empty($_POST['address']) ? trim($_POST['address']) : null;
        $currencySymbol = !empty($_POST['currency_symbol']) ? trim($_POST['currency_symbol']) : '₹';
        $currencyCode = !empty($_POST['currency_code']) ? strtoupper(trim($_POST['currency_code'])) : 'INR';
        $timezone = !empty($_POST['timezone']) ? trim($_POST['timezone']) : 'Asia/Kolkata';

        try {
            Database::query("
                UPDATE `gyms` SET 
                    `name` = :name,
                    `phone` = :phone,
                    `email` = :email,
                    `address` = :address,
                    `currency_symbol` = :currency_symbol,
                    `currency_code` = :currency_code,
                    `timezone` = :timezone,
                    `updated_at` = NOW()
                WHERE `id` = :id
            ", [
                ':id' => $gymId,
                ':name' => $name,
                ':phone' => $phone,
                ':email' => $email,
                ':address' => $address,
                ':currency_symbol' => $currencySymbol,
                ':currency_code' => $currencyCode,
                ':timezone' => $timezone,
            ]);

            // Save Razorpay settings securely in gym_settings (never overwrite secret with blank)
            $rzpEnabled = !empty($_POST['razorpay_enabled']) ? '1' : '0';
            $rzpKeyId = trim((string) ($_POST['razorpay_key_id'] ?? ''));
            $rzpSecret = trim((string) ($_POST['razorpay_key_secret'] ?? ''));

            $upsertSetting = static function (string $key, string $val) use ($gymId): void {
                Database::query(
                    "INSERT INTO `gym_settings` (`gym_id`, `setting_key`, `setting_value`, `created_at`, `updated_at`)
                     VALUES (:g, :k, :v, NOW(), NOW())
                     ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`), `updated_at` = NOW()",
                    [':g' => $gymId, ':k' => $key, ':v' => $val]
                );
            };
            $upsertSetting('razorpay_enabled', $rzpEnabled);
            $upsertSetting('razorpay_key_id', $rzpKeyId);
            if ($rzpSecret !== '') {
                $upsertSetting('razorpay_key_secret', $rzpSecret);
            }
            $upsertSetting('gym_upi_id', trim((string) ($_POST['gym_upi_id'] ?? '')));
            $upsertSetting('auto_reminders_enabled', !empty($_POST['auto_reminders_enabled']) ? '1' : '0');

            // Refresh session gym object
            $updatedGym = Database::fetchOne("SELECT * FROM `gyms` WHERE `id` = :id LIMIT 1", [':id' => $gymId]);
            Session::set('gym', $updatedGym);

            $this->redirect('settings', ['success' => 'Gym profile & payment gateway preferences saved successfully!']);
        } catch (\Throwable $e) {
            $this->back(['error' => 'Settings update failed: ' . $e->getMessage()]);
        }
    }
}
