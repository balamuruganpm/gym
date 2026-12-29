<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\BackupService;
use App\Services\Database;
use App\Services\Logger;
use App\Services\Session;
use App\Services\UserActivityLogger;
use App\Validators\Validator;

class SupremeLeaderController extends Controller
{
    /**
     * System Console Dashboard.
     */
    public function system(): string
    {
        $pdo = Database::getConnection();

        // 1. Database & Environment Health
        $dbVersion = Database::fetchOne("SELECT VERSION() as v")['v'] ?? 'Unknown';
        $targetGymId = (int) (company_info('gym_id') ?: 0);
        $activeGym = $targetGymId > 0
            ? Database::fetchOne("SELECT * FROM `gyms` WHERE `id` = :id LIMIT 1", [':id' => $targetGymId])
            : null;
        if (!$activeGym) {
            $activeGym = Database::fetchOne("SELECT * FROM `gyms` ORDER BY id ASC LIMIT 1");
        }
        $gyms = $activeGym ? [$activeGym] : [];
        $activeGymId = (int) ($activeGym['id'] ?? 0);

        $gymsCount = $activeGym ? 1 : 0;
        $usersCount = (int) (Database::fetchOne("SELECT COUNT(*) as c FROM `gym_users` WHERE `gym_id` = :g", [':g' => $activeGymId])['c'] ?? 0);
        $membersCount = (int) (Database::fetchOne("SELECT COUNT(*) as c FROM `members` WHERE `gym_id` = :g AND `is_archived` = 0", [':g' => $activeGymId])['c'] ?? 0);
        try {
            $branchesCount = (int) (Database::fetchOne("SELECT COUNT(*) as c FROM `branches` WHERE `gym_id` = :g AND `status` = 'active'", [':g' => $activeGymId])['c'] ?? 1);
        } catch (\Throwable $e) {
            $branchesCount = 1;
        }

        // 2. Storage & Logs Status
        $logFiles = Logger::getLogFiles();
        $totalLogSize = array_sum(array_column($logFiles, 'size'));

        // 3. Recent Security Events & User Login/Logout JSON Activity
        $recentSecLogs = Logger::readLog('security-' . date('Y-m-d') . '.log', 15);
        $activityLogs = UserActivityLogger::getRecentActivity(50);
        $monthlyBackups = BackupService::listMonthlyBackups();

        // 4. All Users in Single-Gym Installation (resilient if migrations are pending)
        $migrationNeeded = false;
        try {
            $allUsers = Database::fetchAll("
                SELECT u.id, u.name, u.email, u.phone, u.status, u.is_supreme_leader, u.last_login_at,
                       gu.role, gu.is_active, gu.can_register_members, b.name AS branch_name
                FROM `users` u
                LEFT JOIN `gym_users` gu ON gu.user_id = u.id AND gu.gym_id = :g
                LEFT JOIN `branches` b ON b.id = gu.branch_id
                ORDER BY u.is_supreme_leader DESC, gu.role ASC, u.id ASC
            ", [':g' => $activeGymId]);
        } catch (\Throwable $e) {
            $migrationNeeded = true;
            try {
                $allUsers = Database::fetchAll("
                    SELECT u.id, u.name, u.email, u.phone, u.status, u.is_supreme_leader, u.last_login_at,
                           gu.role, gu.is_active, 0 AS can_register_members, NULL AS branch_name
                    FROM `users` u
                    LEFT JOIN `gym_users` gu ON gu.user_id = u.id AND gu.gym_id = :g
                    ORDER BY u.id ASC
                ", [':g' => $activeGymId]);
            } catch (\Throwable $e2) {
                $allUsers = [];
            }
        }

        // 5. All Database Tables Summary
        $dbTables = [];
        try {
            $dbTables = Database::fetchAll("
                SELECT TABLE_NAME AS table_name, TABLE_ROWS AS approx_rows,
                       ROUND((DATA_LENGTH + INDEX_LENGTH) / 1024, 1) AS size_kb
                FROM information_schema.TABLES
                WHERE TABLE_SCHEMA = DATABASE()
                ORDER BY TABLE_NAME ASC
            ");
        } catch (\Throwable $e) {
            $dbTables = [];
        }

        // 6. Disk storage availability (safe on shared hosting where disk_* may be disabled)
        $diskFree = false;
        $diskTotal = false;
        try {
            if (function_exists('disk_free_space')) {
                $diskFree = @disk_free_space(__DIR__);
            }
            if (function_exists('disk_total_space')) {
                $diskTotal = @disk_total_space(__DIR__);
            }
        } catch (\Throwable $e) {
            $diskFree = false;
            $diskTotal = false;
        }
        $diskFreeFormatted = $diskFree !== false ? round($diskFree / (1024 * 1024 * 1024), 2) . ' GB' : 'Available';
        $diskTotalFormatted = $diskTotal !== false ? round($diskTotal / (1024 * 1024 * 1024), 2) . ' GB' : 'Available';

        return $this->view('admin.system', [
            'pageTitle' => 'SupremeLeader System Console - GymFlow',
            'phpVersion' => PHP_VERSION,
            'dbVersion' => $dbVersion,
            'serverSoftware' => $_SERVER['SERVER_SOFTWARE'] ?? 'PHP ' . PHP_VERSION,
            'memoryLimit' => ini_get('memory_limit'),
            'uploadMax' => ini_get('upload_max_filesize'),
            'diskFree' => $diskFreeFormatted,
            'diskTotal' => $diskTotalFormatted,
            'gymsCount' => $gymsCount,
            'usersCount' => $usersCount,
            'membersCount' => $membersCount,
            'branchesCount' => $branchesCount,
            'activeGym' => $activeGym,
            'logFiles' => $logFiles,
            'totalLogSize' => round($totalLogSize / 1024, 2) . ' KB',
            'recentSecLogs' => $recentSecLogs,
            'activityLogs' => $activityLogs,
            'monthlyBackups' => $monthlyBackups,
            'allUsers' => $allUsers,
            'gyms' => $gyms,
            'dbTables' => $dbTables,
            'migrationNeeded' => $migrationNeeded,
        ]);
    }

    /**
     * Show Provision Owner Screen.
     */
    public function showProvisionOwner(): string
    {
        $targetGymId = (int) (company_info('gym_id') ?: 0);
        $gyms = $targetGymId > 0
            ? Database::fetchAll("SELECT id, name, slug, email FROM `gyms` WHERE `id` = :id AND `status` = 'active' LIMIT 1", [':id' => $targetGymId])
            : Database::fetchAll("SELECT id, name, slug, email FROM `gyms` WHERE `status` = 'active' ORDER BY id ASC LIMIT 1");

        return $this->view('admin.provision_owner', [
            'pageTitle' => 'Provision Gym Owner - GymFlow Platform',
            'gyms' => $gyms,
        ]);
    }

    /**
     * Process Owner Provisioning.
     */
    public function provisionOwner(): void
    {
        $validator = Validator::make($_POST, [
            'gym_id' => 'required',
            'name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            $this->back(['errors' => $validator->errors()]);
        }

        $gymId = (int) $_POST['gym_id'];
        $name = trim($_POST['name']);
        $email = strtolower(trim($_POST['email']));
        $password = (string) $_POST['password'];
        $phone = !empty($_POST['phone']) ? trim($_POST['phone']) : null;

        $gym = Database::fetchOne("SELECT * FROM `gyms` WHERE `id` = :id LIMIT 1", [':id' => $gymId]);
        if (!$gym) {
            $this->back(['error' => 'Selected gym does not exist.']);
        }

        try {
            $pdo = Database::getConnection();
            $pdo->beginTransaction();

            $existingUser = Database::fetchOne("SELECT * FROM `users` WHERE `email` = :email FOR UPDATE", [':email' => $email]);

            if ($existingUser) {
                if (!empty($existingUser['is_supreme_leader'])) {
                    $pdo->rollBack();
                    $this->back(['error' => 'The SupremeLeader account cannot be assigned as a gym owner.']);
                }

                $userId = (int) $existingUser['id'];
                $pdo->prepare("
                    UPDATE `users` SET `name` = :name, `password_hash` = :pwd, `phone` = COALESCE(:phone, `phone`), `status` = 'active', `updated_at` = NOW()
                    WHERE `id` = :id
                ")->execute([
                    ':name' => $name,
                    ':pwd' => password_hash($password, PASSWORD_DEFAULT),
                    ':phone' => $phone,
                    ':id' => $userId,
                ]);

                $existingGu = Database::fetchOne("
                    SELECT id FROM `gym_users` WHERE `gym_id` = :gym_id AND `user_id` = :user_id FOR UPDATE
                ", [':gym_id' => $gymId, ':user_id' => $userId]);

                if ($existingGu) {
                    $pdo->prepare("
                        UPDATE `gym_users` SET `role` = 'owner', `is_active` = 1, `updated_at` = NOW() WHERE `id` = :id
                    ")->execute([':id' => $existingGu['id']]);
                } else {
                    $pdo->prepare("
                        INSERT INTO `gym_users` (`gym_id`, `user_id`, `role`, `is_active`, `created_at`)
                        VALUES (:gym_id, :user_id, 'owner', 1, NOW())
                    ")->execute([':gym_id' => $gymId, ':user_id' => $userId]);
                }
            } else {
                $stmtUser = $pdo->prepare("
                    INSERT INTO `users` (`name`, `email`, `password_hash`, `phone`, `status`, `created_at`)
                    VALUES (:name, :email, :pwd, :phone, 'active', NOW())
                ");
                $stmtUser->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':pwd' => password_hash($password, PASSWORD_DEFAULT),
                    ':phone' => $phone,
                ]);
                $userId = (int) $pdo->lastInsertId();

                $pdo->prepare("
                    INSERT INTO `gym_users` (`gym_id`, `user_id`, `role`, `is_active`, `created_at`)
                    VALUES (:gym_id, :user_id, 'owner', 1, NOW())
                ")->execute([':gym_id' => $gymId, ':user_id' => $userId]);
            }

            // Audit
            $actorId = Session::get('user.id') ?? Session::get('user')['id'] ?? 0;
            $pdo->prepare("
                INSERT INTO `audit_logs` (`gym_id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `created_at`)
                VALUES (:gym_id, :user_id, 'owner_provisioned_by_admin', 'user', :entity_id, :details, NOW())
            ")->execute([
                ':gym_id' => $gymId,
                ':user_id' => $actorId,
                ':entity_id' => $userId,
                ':details' => json_encode([
                    'owner_email' => $email,
                    'owner_name' => $name,
                    'gym_name' => $gym['name'],
                ]),
            ]);

            $pdo->commit();

            Logger::security('Owner provisioned by SupremeLeader', [
                'admin_id' => $actorId,
                'target_user_id' => $userId,
                'gym_id' => $gymId,
                'email' => $email,
            ]);

            $this->redirect('admin/system', ['success' => "Owner {$name} provisioned successfully for {$gym['name']}!"]);
        } catch (\Throwable $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $this->back(['error' => 'Provisioning failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Enter Audited Support Mode for a specific gym.
     */
    public function supportGym(string $id): void
    {
        $gymId = (int) $id;
        $reason = trim((string) ($_POST['reason'] ?? ''));

        if (empty($reason)) {
            $this->back(['error' => 'An explicit reason is mandatory to enter Support Mode.']);
        }

        $gym = Database::fetchOne("SELECT * FROM `gyms` WHERE `id` = :id LIMIT 1", [':id' => $gymId]);
        if (!$gym) {
            $this->back(['error' => 'Gym not found.']);
        }

        $adminId = Session::get('user.id') ?? Session::get('user')['id'] ?? 0;

        Session::set('support_mode', true);
        Session::set('support_reason', $reason);
        Session::set('gym_id', $gym['id']);
        Session::set('gym', [
            'id' => (int) $gym['id'],
            'name' => $gym['name'],
            'slug' => $gym['slug'],
            'currency_symbol' => $gym['currency_symbol'] ?? '₹',
            'currency_code' => $gym['currency_code'] ?? 'INR',
            'timezone' => $gym['timezone'] ?? 'Asia/Kolkata',
            'plan_tier' => $gym['plan_tier'] ?? 'basic',
            'max_branches' => (int) ($gym['max_branches'] ?? 1),
            'qr_attendance_enabled' => (int) ($gym['qr_attendance_enabled'] ?? 0),
            'branch_manager_enabled' => (int) ($gym['branch_manager_enabled'] ?? 0),
        ]);

        // Audit Log
        Database::query("
            INSERT INTO `audit_logs` (`gym_id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `created_at`)
            VALUES (:gym_id, :user_id, 'support_mode_entered', 'gym', :entity_id, :details, NOW())
        ", [
            ':gym_id' => $gym['id'],
            ':user_id' => $adminId,
            ':entity_id' => $gym['id'],
            ':details' => json_encode(['reason' => $reason]),
        ]);

        Logger::security("SupremeLeader entered Support Mode", [
            'admin_id' => $adminId,
            'target_gym_id' => $gym['id'],
            'reason' => $reason,
        ]);

        $this->redirect('dashboard', ['success' => "Entered Support Mode for {$gym['name']}. You can inspect operational records."]);
    }

    /**
     * Exit Support Mode and return to System Console.
     */
    public function exitSupport(): void
    {
        $adminId = Session::get('user.id') ?? Session::get('user')['id'] ?? 0;
        $supportedGymId = Session::get('gym_id');

        Session::remove('support_mode');
        Session::remove('support_reason');
        Session::remove('gym_id');
        Session::remove('gym');

        if ($supportedGymId) {
            Database::query("
                INSERT INTO `audit_logs` (`gym_id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `created_at`)
                VALUES (:gym_id, :user_id, 'support_mode_exited', 'gym', :entity_id, :details, NOW())
            ", [
                ':gym_id' => $supportedGymId,
                ':user_id' => $adminId,
                ':entity_id' => $supportedGymId,
                ':details' => json_encode(['action' => 'exit_support']),
            ]);

            Logger::security("SupremeLeader exited Support Mode", [
                'admin_id' => $adminId,
                'exited_gym_id' => $supportedGymId,
            ]);
        }

        $this->redirect('admin/system', ['info' => 'Exited Support Mode. Returned to System Console.']);
    }

    /**
     * View Sanitized Logs.
     */
    public function logs(): string
    {
        $logFiles = Logger::getLogFiles();
        $selectedFile = trim((string) ($_GET['file'] ?? ($logFiles[0]['filename'] ?? '')));
        $level = !empty($_GET['level']) ? trim($_GET['level']) : null;
        $search = !empty($_GET['search']) ? trim($_GET['search']) : null;

        $lines = !empty($selectedFile) ? Logger::readLog($selectedFile, 200, $level, $search) : [];

        return $this->view('admin.logs', [
            'pageTitle' => 'System & Application Logs - GymFlow',
            'logFiles' => $logFiles,
            'selectedFile' => $selectedFile,
            'currentLevel' => $level,
            'searchQuery' => $search,
            'lines' => $lines,
        ]);
    }

    /**
     * Protected workflow to activate or deactivate an operational gym owner account.
     * Prevents modifying SupremeLeader accounts.
     */
    public function toggleOwnerStatus(string $id): void
    {
        $targetUserId = (int) $id;
        $adminId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);

        $user = Database::fetchOne("SELECT * FROM `users` WHERE `id` = :id LIMIT 1", [':id' => $targetUserId]);
        if (!$user) {
            $this->redirect('admin/system', ['error' => 'Target user account not found.']);
            return;
        }

        if (!empty($user['is_supreme_leader'])) {
            $this->redirect('admin/system', ['error' => 'Security Error: SupremeLeader accounts cannot be modified or disabled through this action.']);
            return;
        }

        $newStatus = ($user['status'] === 'active') ? 'inactive' : 'active';
        $newIsActive = ($newStatus === 'active') ? 1 : 0;

        Database::transaction(function (\PDO $pdo) use ($targetUserId, $adminId, $newStatus, $newIsActive, $user) {
            $pdo->prepare("UPDATE `users` SET `status` = :st, `updated_at` = NOW() WHERE `id` = :id")
                ->execute([':st' => $newStatus, ':id' => $targetUserId]);

            $pdo->prepare("UPDATE `gym_users` SET `is_active` = :act, `updated_at` = NOW() WHERE `user_id` = :id")
                ->execute([':act' => $newIsActive, ':id' => $targetUserId]);

            $gymRow = $pdo->prepare("SELECT `gym_id` FROM `gym_users` WHERE `user_id` = :id ORDER BY `id` ASC LIMIT 1");
            $gymRow->execute([':id' => $targetUserId]);
            $targetGymId = (int) ($gymRow->fetchColumn() ?: 1);

            // Audit Trail
            $pdo->prepare("
                INSERT INTO `audit_logs` (`gym_id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `created_at`)
                VALUES (:gym_id, :admin, :action, 'user', :target, :details, NOW())
            ")->execute([
                ':gym_id' => $targetGymId,
                ':admin' => $adminId,
                ':action' => 'owner_status_toggled',
                ':target' => $targetUserId,
                ':details' => json_encode([
                    'old_status' => $user['status'],
                    'new_status' => $newStatus,
                    'target_email' => $user['email'],
                ]),
            ]);
        });

        Logger::security("Owner status toggled by SupremeLeader", [
            'admin_id' => $adminId,
            'target_user_id' => $targetUserId,
            'new_status' => $newStatus,
        ]);

        $this->redirect('admin/system', ['success' => "Owner account {$user['name']} is now {$newStatus}."]);
    }

    /**
     * Super Admin control to switch a gym between Basic Plan and Advance Plan
     * and configure branch limits / QR attendance / Branch Manager role.
     */
    public function updatePlan(string $id): void
    {
        $gymId = (int) $id;
        $adminId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);

        $gym = Database::fetchOne("SELECT * FROM `gyms` WHERE `id` = :id LIMIT 1", [':id' => $gymId]);
        if (!$gym) {
            $this->redirect('admin/system', ['error' => 'Gym not found.']);
            return;
        }

        $planTier = strtolower(trim((string) ($_POST['plan_tier'] ?? 'basic')));
        if (!in_array($planTier, ['basic', 'advance'], true)) {
            $this->back(['error' => 'Invalid plan tier selected.']);
            return;
        }

        $isAdvance = $planTier === 'advance';
        $maxBranches = $isAdvance ? max(2, (int) ($_POST['max_branches'] ?? 5)) : 1;
        $qrEnabled = $isAdvance ? 1 : 0;
        $bmEnabled = $isAdvance ? 1 : 0;

        Database::transaction(function (\PDO $pdo) use ($gymId, $adminId, $gym, $planTier, $maxBranches, $qrEnabled, $bmEnabled) {
            $pdo->prepare("
                UPDATE `gyms`
                SET `plan_tier` = :tier,
                    `max_branches` = :max_b,
                    `qr_attendance_enabled` = :qr,
                    `branch_manager_enabled` = :bm,
                    `updated_at` = NOW()
                WHERE `id` = :id
            ")->execute([
                ':tier' => $planTier,
                ':max_b' => $maxBranches,
                ':qr' => $qrEnabled,
                ':bm' => $bmEnabled,
                ':id' => $gymId,
            ]);

            $pdo->prepare("
                INSERT INTO `audit_logs` (`gym_id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `created_at`)
                VALUES (:gym_id, :admin, 'gym_plan_updated', 'gym', :entity_id, :details, NOW())
            ")->execute([
                ':gym_id' => $gymId,
                ':admin' => $adminId,
                ':entity_id' => $gymId,
                ':details' => json_encode([
                    'old_plan_tier' => $gym['plan_tier'] ?? 'basic',
                    'new_plan_tier' => $planTier,
                    'max_branches' => $maxBranches,
                    'qr_attendance_enabled' => $qrEnabled,
                    'branch_manager_enabled' => $bmEnabled,
                ]),
            ]);
        });

        \App\Services\PlanEntitlement::syncSession($gymId);

        Logger::security("Gym plan updated by SupremeLeader", [
            'admin_id' => $adminId,
            'gym_id' => $gymId,
            'plan_tier' => $planTier,
            'max_branches' => $maxBranches,
        ]);

        $label = $isAdvance ? 'Advance Plan (Multi-Branch)' : 'Basic Plan (Single Branch)';
        $this->redirect('admin/system', ['success' => "{$gym['name']} is now on {$label}."]);
    }

    public function runMonthlyBackup(): void
    {
        $gymId = (int) (company_info('gym_id') ?: 0);
        if ($gymId <= 0) {
            $row = Database::fetchOne("SELECT `id` FROM `gyms` ORDER BY `id` ASC LIMIT 1");
            $gymId = (int) ($row['id'] ?? 0);
        }

        try {
            $res = BackupService::runMonthlyBackup(true, $gymId ?: null);
            $emails = array_column($res['emailed_to'] ?? [], 'email');
            $mailNote = !empty($emails) ? ' & dispatched to: ' . implode(', ', $emails) : ' (no active owner email found)';
            $this->redirect('admin/system', ['success' => "Monthly backup saved: {$res['filename']}{$mailNote}."]);
        } catch (\Throwable $e) {
            $this->redirect('admin/system', ['error' => 'Monthly backup failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Database Tables Inspector for SupremeLeader verification & testing.
     */
    public function database(): string
    {
        $tables = Database::fetchAll("
            SELECT TABLE_NAME AS table_name, TABLE_ROWS AS approx_rows,
                   ROUND((DATA_LENGTH + INDEX_LENGTH) / 1024, 1) AS size_kb
            FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = DATABASE()
            ORDER BY TABLE_NAME ASC
        ");

        $tableNames = array_column($tables, 'table_name');
        $requestedTable = (string) ($_GET['table'] ?? ($tableNames[0] ?? ''));
        $selectedTable = in_array($requestedTable, $tableNames, true) ? $requestedTable : ($tableNames[0] ?? '');

        $columns = [];
        $rows = [];
        $exactCount = 0;
        $maskedFields = ['password_hash', 'password', 'razorpay_key_secret', 'key_secret', 'secret_token'];

        if ($selectedTable !== '') {
            $quoted = '`' . str_replace('`', '', $selectedTable) . '`';
            $columns = Database::fetchAll("SHOW COLUMNS FROM {$quoted}");
            $exactCount = (int) (Database::fetchOne("SELECT COUNT(*) AS c FROM {$quoted}")['c'] ?? 0);
            $rows = Database::fetchAll("SELECT * FROM {$quoted} ORDER BY 1 DESC LIMIT 50");
            foreach ($rows as &$r) {
                foreach ($maskedFields as $mf) {
                    if (array_key_exists($mf, $r) && $r[$mf] !== null && $r[$mf] !== '') {
                        $r[$mf] = '•••••••• (masked)';
                    }
                }
            }
            unset($r);
        }

        return $this->view('admin.database', [
            'pageTitle' => 'Database Inspector - SupremeLeader Console',
            'tables' => $tables,
            'selectedTable' => $selectedTable,
            'columns' => $columns,
            'rows' => $rows,
            'exactCount' => $exactCount,
        ]);
    }

    /**
     * Run pending database migrations from SupremeLeader Console.
     */
    public function runMigrations(): void
    {
        try {
            $pdo = Database::getConnection();
            $baseDir = dirname(__DIR__, 2);
            $runner = new \App\Services\MigrationRunner($pdo, $baseDir . '/database/migrations');
            $applied = $runner->up();
            $count = count($applied);
            $msg = $count > 0
                ? "Applied {$count} migration(s): " . implode(', ', $applied)
                : 'Database is already up to date (0 pending migrations).';
            $this->redirect('admin/system', ['success' => $msg]);
        } catch (\Throwable $e) {
            $this->redirect('admin/system', ['error' => 'Migration failed: ' . $e->getMessage()]);
        }
    }
}
