<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\BranchService;
use App\Services\Database;
use App\Services\Policy;
use App\Services\Session;
use App\Services\TenantContext;
use App\Validators\Validator;

class StaffController extends Controller
{
    public function index(): string
    {
        $gymId = TenantContext::getGymId();

        $staffList = Database::fetchAll("
            SELECT 
                u.id as user_id,
                u.name,
                u.email,
                u.phone,
                u.status,
                u.avatar_url,
                gu.role,
                gu.branch_id,
                b.name as branch_name,
                gu.can_register_members,
                gu.is_active,
                gu.created_at as joined_at
            FROM `gym_users` gu
            INNER JOIN `users` u ON u.id = gu.user_id
            LEFT JOIN `branches` b ON b.id = gu.branch_id
            WHERE gu.gym_id = :gym_id
            ORDER BY gu.role ASC, u.name ASC
        ", [':gym_id' => $gymId]);

        $branches = BranchService::allForGym($gymId, true);

        return $this->view('staff.index', [
            'pageTitle' => 'Staff & Trainers - ' . company_info('brand_name', 'G7 Gym OS'),
            'staffList' => $staffList,
            'branches' => $branches,
            'currentUserId' => (int) Session::get('user.id'),
        ]);
    }

    public function store(): void
    {
        $gymId = TenantContext::getGymId();
        $currentUserRole = Session::get('user.role') ?? Session::get('user_role');

        if ($currentUserRole !== 'owner') {
            $this->back(['error' => 'Only the gym owner can add new staff members.']);
        }

        $validator = Validator::make($_POST, [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);

        if ($validator->fails()) {
            $this->back(['errors' => $validator->errors()]);
        }

        $email = strtolower(trim($_POST['email']));
        $name = trim($_POST['name']);
        $phone = !empty($_POST['phone']) ? trim($_POST['phone']) : null;
        $password = (string) $_POST['password'];
        $role = in_array($_POST['role'], ['owner', 'branch_manager', 'staff', 'trainer'], true) ? $_POST['role'] : 'staff';
        $branchId = !empty($_POST['branch_id']) ? (int) $_POST['branch_id'] : BranchService::getDefaultBranchId($gymId);
        if (!BranchService::find($gymId, $branchId)) {
            $branchId = BranchService::getDefaultBranchId($gymId);
        }
        $canRegisterMembers = ($role === 'trainer' && !empty($_POST['can_register_members'])) ? 1 : 0;

        try {
            Database::transaction(function (\PDO $pdo) use ($gymId, $email, $name, $phone, $password, $role, $branchId, $canRegisterMembers) {
                // Check if user already exists globally
                $existingUser = Database::fetchOne("SELECT * FROM `users` WHERE `email` = :email LIMIT 1", [':email' => $email]);

                if ($existingUser) {
                    $userId = (int) $existingUser['id'];
                    $existingGymUser = Database::fetchOne("
                        SELECT * FROM `gym_users` WHERE `gym_id` = :gym_id AND `user_id` = :user_id LIMIT 1
                    ", [':gym_id' => $gymId, ':user_id' => $userId]);

                    if ($existingGymUser) {
                        throw new \RuntimeException("This user is already a member of this gym's staff team.");
                    }

                    // ISS-04: Never silently hijack an existing user from another tenant without consent
                    throw new \RuntimeException("An account with this email already exists on the platform. Cross-tenant account linking requires an explicit user invitation.");
                } else {
                    // Create user
                    $stmtUser = $pdo->prepare("
                        INSERT INTO `users` (`name`, `email`, `password_hash`, `phone`, `status`, `created_at`)
                        VALUES (:name, :email, :password, :phone, 'active', NOW())
                    ");
                    $stmtUser->execute([
                        ':name' => $name,
                        ':email' => $email,
                        ':password' => password_hash($password, PASSWORD_DEFAULT),
                        ':phone' => $phone,
                    ]);
                    $userId = (int) $pdo->lastInsertId();
                }

                // Link to gym
                $stmtLink = $pdo->prepare("
                    INSERT INTO `gym_users` (`gym_id`, `branch_id`, `user_id`, `role`, `is_active`, `can_register_members`, `created_at`)
                    VALUES (:gym_id, :branch_id, :user_id, :role, 1, :can_reg, NOW())
                ");
                $stmtLink->execute([
                    ':gym_id' => $gymId,
                    ':branch_id' => $branchId,
                    ':user_id' => $userId,
                    ':role' => $role,
                    ':can_reg' => $canRegisterMembers,
                ]);

                // Audit Log
                $actorId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
                $pdo->prepare("
                    INSERT INTO `audit_logs` (`gym_id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `created_at`)
                    VALUES (:gym_id, :actor, 'staff.created', 'user', :target, :details, NOW())
                ")->execute([
                    ':gym_id' => $gymId,
                    ':actor' => $actorId ?: null,
                    ':target' => $userId,
                    ':details' => json_encode(['email' => $email, 'role' => $role]),
                ]);
            });

            $this->redirect('staff', ['success' => "Staff member {$name} added successfully!"]);
        } catch (\Throwable $e) {
            $this->back(['error' => $e->getMessage()]);
        }
    }

    public function toggle(string $id): void
    {
        $gymId = TenantContext::getGymId();
        $currentUserRole = Session::get('user.role') ?? Session::get('user_role');

        if (!Policy::allows($currentUserRole, 'staff.manage')) {
            $this->back(['error' => 'Only the gym owner can modify staff access.']);
        }

        $targetUserId = (int) $id;
        $currentUserId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);

        if ($targetUserId === $currentUserId) {
            $this->back(['error' => 'You cannot deactivate your own account!']);
        }

        Database::query("
            UPDATE `gym_users` 
            SET `is_active` = 1 - `is_active`, `updated_at` = NOW()
            WHERE `gym_id` = :gym_id AND `user_id` = :user_id
        ", [
            ':gym_id' => $gymId,
            ':user_id' => $targetUserId,
        ]);

        $this->redirect('staff', ['success' => 'Staff access status updated.']);
    }

    /**
     * Unlock a locked user account belonging to the current gym (ISS-03).
     */
    public function unlock(string $id): void
    {
        $gymId = TenantContext::getGymId();
        $currentUserRole = (string) (Session::get('user.role') ?? Session::get('user_role') ?? '');
        if (!Policy::allows($currentUserRole, 'staff.manage')) {
            $this->back(['error' => 'Only the gym owner can unlock user accounts.']);
        }

        $targetUserId = (int) $id;
        $gymUser = Database::fetchOne(
            "SELECT `id` FROM `gym_users` WHERE `gym_id` = :g AND `user_id` = :u LIMIT 1",
            [':g' => $gymId, ':u' => $targetUserId]
        );
        if (!$gymUser) {
            $this->back(['error' => 'User does not belong to this gym.']);
        }

        Database::query(
            "UPDATE `users` SET `status` = 'active', `failed_logins` = 0, `updated_at` = NOW() WHERE `id` = :u AND `is_supreme_leader` = 0",
            [':u' => $targetUserId]
        );

        $actorId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        Database::query(
            "INSERT INTO `audit_logs` (`gym_id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `created_at`)
             VALUES (:g, :a, 'user.unlocked', 'user', :u, :d, NOW())",
            [':g' => $gymId, ':a' => $actorId ?: null, ':u' => $targetUserId, ':d' => json_encode(['unlocked_by' => $actorId])]
        );

        $this->redirect('staff', ['success' => 'User account unlocked and failed login counter reset.']);
    }

    public function toggleMemberRegister(string $id): void
    {
        $gymId = TenantContext::getGymId();
        $currentUserRole = (string) (Session::get('user.role') ?? Session::get('user_role') ?? '');
        if ($currentUserRole !== 'owner') {
            $this->back(['error' => 'Only the gym owner can modify trainer member registration permissions.']);
        }

        $targetUserId = (int) $id;
        Database::query("
            UPDATE `gym_users`
            SET `can_register_members` = 1 - `can_register_members`, `updated_at` = NOW()
            WHERE `gym_id` = :g AND `user_id` = :u AND `role` = 'trainer'
        ", [':g' => $gymId, ':u' => $targetUserId]);

        $this->redirect('staff', ['success' => 'Trainer member registration permission updated.']);
    }
}
