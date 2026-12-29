<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\Database;
use App\Services\Logger;
use App\Services\Session;
use App\Validators\Validator;

class ProfileController extends Controller
{
    public function index(): string
    {
        $sessionUser = Session::get('user') ?? [];
        $userId = (int) ($sessionUser['id'] ?? 0);
        $role = user_role() ?? 'user';
        $gymId = (int) (Session::get('gym_id') ?? 0);

        $dbUser = $userId > 0
            ? Database::fetchOne("SELECT `id`, `name`, `email`, `phone`, `status`, `last_login_at`, `created_at` FROM `users` WHERE `id` = :id LIMIT 1", [':id' => $userId])
            : null;

        $branchName = null;
        $canRegisterMembers = false;
        if ($userId > 0 && $gymId > 0) {
            $gu = Database::fetchOne("
                SELECT gu.`can_register_members`, b.`name` AS branch_name
                FROM `gym_users` gu
                LEFT JOIN `branches` b ON b.`id` = gu.`branch_id`
                WHERE gu.`user_id` = :u AND gu.`gym_id` = :g
                LIMIT 1
            ", [':u' => $userId, ':g' => $gymId]);
            if ($gu) {
                $branchName = $gu['branch_name'] ?? null;
                $canRegisterMembers = !empty($gu['can_register_members']);
            }
        }

        return $this->view('profile.index', [
            'pageTitle' => 'My Profile - ' . company_info('brand_name', 'G7 Gym OS'),
            'user' => $dbUser ?: $sessionUser,
            'role' => $role,
            'branchName' => $branchName,
            'canRegisterMembers' => $canRegisterMembers,
        ]);
    }

    public function updatePassword(): void
    {
        $sessionUser = Session::get('user') ?? [];
        $userId = (int) ($sessionUser['id'] ?? 0);
        if ($userId <= 0) {
            $this->back(['error' => 'Cannot change password for an offline fallback session.']);
        }

        $validator = Validator::make($_POST, [
            'current_password' => 'required',
            'new_password' => 'required|min:8',
            'confirm_password' => 'required',
        ]);

        if ($validator->fails()) {
            $this->back(['errors' => $validator->errors()]);
        }

        $current = (string) $_POST['current_password'];
        $newPwd = (string) $_POST['new_password'];
        $confirm = (string) $_POST['confirm_password'];

        if ($newPwd !== $confirm) {
            $this->back(['error' => 'New password and confirmation do not match.']);
        }

        $dbUser = Database::fetchOne("SELECT `id`, `email`, `password_hash` FROM `users` WHERE `id` = :id LIMIT 1", [':id' => $userId]);
        if (!$dbUser || !password_verify($current, (string) $dbUser['password_hash'])) {
            $this->back(['error' => 'Current password is incorrect.']);
        }

        Database::query("UPDATE `users` SET `password_hash` = :pwd, `updated_at` = NOW() WHERE `id` = :id", [
            ':pwd' => password_hash($newPwd, PASSWORD_DEFAULT),
            ':id' => $userId,
        ]);

        Logger::security('User changed their password', ['user_id' => $userId, 'email' => $dbUser['email']]);
        $this->redirect('profile', ['success' => 'Password updated successfully!']);
    }
}
