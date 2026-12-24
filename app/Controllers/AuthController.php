<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\Config;
use App\Services\Database;
use App\Services\Logger;
use App\Services\Session;
use App\Validators\Validator;

class AuthController extends Controller
{
    public function showLogin(): string
    {
        return $this->view('auth.login', [
            'pageTitle' => 'Login - G7DigitalXGym'
        ], 'layouts.auth');
    }

    public function login(): void
    {
        $validator = Validator::make($_POST, [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            $this->back(['errors' => $validator->errors()]);
        }

        $email = strtolower(trim($_POST['email']));
        $password = (string) $_POST['password'];

        // Session-based rate limiting per IP/email window (max 5 failures per 15 min)
        $rateKey = 'login_attempts_' . md5($email . '|' . ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'));
        $attemptInfo = Session::get($rateKey, ['count' => 0, 'window_start' => time()]);
        if (time() - (int) $attemptInfo['window_start'] > 900) {
            $attemptInfo = ['count' => 0, 'window_start' => time()];
        }
        if ((int) $attemptInfo['count'] >= 5) {
            Logger::security('Login rate limit exceeded', ['email' => $email, 'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);
            $this->back(['error' => 'Too many failed login attempts. Please wait 15 minutes and try again.']);
        }

        $user = Database::fetchOne("SELECT * FROM `users` WHERE `email` = :email LIMIT 1", [
            ':email' => $email
        ]);

        if ($user && $user['status'] === 'locked') {
            $this->back(['error' => 'Your account is locked due to repeated failed login attempts. Please contact support.']);
        }

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $attemptInfo['count'] = (int) $attemptInfo['count'] + 1;
            Session::set($rateKey, $attemptInfo);

            if ($user) {
                $newFails = (int) ($user['failed_logins'] ?? 0) + 1;
                if ($newFails >= 5) {
                    Database::query("UPDATE `users` SET `failed_logins` = :f, `status` = 'locked' WHERE `id` = :id", [
                        ':f' => $newFails,
                        ':id' => $user['id'],
                    ]);
                    Logger::security('Account locked after 5 failed login attempts', ['user_id' => $user['id'], 'email' => $email]);
                } else {
                    Database::query("UPDATE `users` SET `failed_logins` = :f WHERE `id` = :id", [
                        ':f' => $newFails,
                        ':id' => $user['id'],
                    ]);
                }
            }
            $this->back(['error' => 'Invalid email address or password.']);
        }

        Session::remove($rateKey);

        if ($user['status'] !== 'active') {
            $this->back(['error' => 'Your account is currently inactive or locked. Please contact support.']);
        }

        // 1. SupremeLeader Platform Administrator Authentication
        if (!empty($user['is_supreme_leader']) && (int) $user['is_supreme_leader'] === 1) {
            Database::query("UPDATE `users` SET `failed_logins` = 0, `last_login_at` = NOW() WHERE `id` = :id", [
                ':id' => $user['id']
            ]);

            Session::regenerate();
            unset($user['password_hash']);
            $user['role'] = 'supreme_leader';

            Session::set('user', $user);
            Session::set('user_role', 'supreme_leader');
            Session::set('is_supreme_leader', true);

            Logger::security('SupremeLeader authenticated successfully', [
                'user_id' => $user['id'],
                'email' => $user['email'],
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            ]);

            $this->redirect('admin/system', ['success' => "Welcome to System Console, {$user['name']}!"]);
            return;
        }

        // 2. Fetch user's gym membership and role with single-gym operational check
        $opGymId = Config::get('app.operational_gym_id') ?: company_info('gym_id');
        $gymUserSql = "
            SELECT gu.role, gu.is_active, gu.branch_id AS user_branch_id, g.* 
            FROM `gym_users` gu
            JOIN `gyms` g ON g.id = gu.gym_id
            WHERE gu.user_id = :user_id AND gu.is_active = 1 AND g.status = 'active'
        ";
        $gymUserParams = [':user_id' => $user['id']];

        if ($opGymId) {
            $gymUserSql .= " AND gu.gym_id = :gym_id";
            $gymUserParams[':gym_id'] = (int) $opGymId;
        }

        $gymUserSql .= " ORDER BY gu.id ASC LIMIT 1";
        $gymUser = Database::fetchOne($gymUserSql, $gymUserParams);

        if (!$gymUser) {
            $this->back(['error' => 'No active gym associated with this account.']);
        }

        // Update login metadata
        Database::query("UPDATE `users` SET `failed_logins` = 0, `last_login_at` = NOW() WHERE `id` = :id", [
            ':id' => $user['id']
        ]);

        // Secure session regeneration
        Session::regenerate();

        // Strip password hash from session storage
        unset($user['password_hash']);
        $role = (string) $gymUser['role'];
        $user['role'] = $role;

        Session::set('user', $user);
        Session::set('user_role', $role);
        Session::set('gym_id', (int) $gymUser['id']);
        if (!empty($gymUser['user_branch_id'])) {
            Session::set('user_branch_id', (int) $gymUser['user_branch_id']);
        } else {
            Session::remove('user_branch_id');
        }
        Session::set('gym', [
            'id' => (int) $gymUser['id'],
            'name' => $gymUser['name'],
            'slug' => $gymUser['slug'],
            'currency_symbol' => $gymUser['currency_symbol'] ?? '₹',
            'currency_code' => $gymUser['currency_code'] ?? 'INR',
            'timezone' => $gymUser['timezone'] ?? 'Asia/Kolkata',
            'plan_tier' => $gymUser['plan_tier'] ?? 'basic',
            'max_branches' => (int) ($gymUser['max_branches'] ?? 1),
            'qr_attendance_enabled' => (int) ($gymUser['qr_attendance_enabled'] ?? 0),
            'branch_manager_enabled' => (int) ($gymUser['branch_manager_enabled'] ?? 0),
        ]);

        Logger::info('User authenticated successfully', [
            'user_id' => $user['id'],
            'gym_id' => (int) $gymUser['id'],
            'role' => $role,
        ]);

        // Role-based redirects
        if ($role === 'trainer') {
            $this->redirect('trainer/dashboard', ['success' => "Welcome to Trainer Portal, {$user['name']}!"]);
        } elseif ($role === 'member') {
            $this->redirect('portal/dashboard', ['success' => "Welcome to Member Portal, {$user['name']}!"]);
        } else {
            $this->redirect('dashboard', ['success' => "Welcome back, {$user['name']}!"]);
        }
    }

    public static function resolveRoleRedirect(string $role): string
    {
        return match ($role) {
            'supreme_leader' => '/admin/system',
            'trainer' => '/trainer/dashboard',
            'member' => '/portal/dashboard',
            default => '/dashboard',
        };
    }

    public function showRegister(): void
    {
        Session::flash('error', 'Public gym registration is disabled. Please contact your administrator for credentials.');
        header('Location: ' . url('login'));
        exit;
    }

    public function register(): void
    {
        http_response_code(403);
        Session::flash('error', 'Public registration is disabled. New accounts must be provisioned by an administrator.');
        header('Location: ' . url('login'));
        exit;
    }

    public function logout(): void
    {
        Session::destroy();
        $this->redirect('login', ['success' => 'You have been safely logged out.']);
    }
}
