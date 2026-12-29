<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\BranchService;
use App\Services\Database;
use App\Services\PlanEntitlement;
use App\Services\Session;
use App\Services\TenantContext;

class BranchController extends Controller
{
    public function index(): string
    {
        $gymId = TenantContext::getGymId();
        $ent = PlanEntitlement::forGym($gymId);
        if (!$ent['is_advance']) {
            $this->redirect('dashboard', ['error' => 'Branches management is available on the Advance Plan.']);
        }

        $branches = Database::fetchAll("
            SELECT b.*,
                   (SELECT COUNT(*) FROM `members` m WHERE m.branch_id = b.id AND m.gym_id = b.gym_id AND m.is_archived = 0) AS member_count,
                   (SELECT COUNT(*) FROM `gym_users` gu WHERE gu.branch_id = b.id AND gu.gym_id = b.gym_id AND gu.role = 'trainer' AND gu.is_active = 1) AS trainer_count,
                   (SELECT COUNT(*) FROM `member_attendances` a WHERE a.branch_id = b.id AND a.gym_id = b.gym_id AND a.check_in_date = CURRENT_DATE()) AS today_checkins,
                   (SELECT COALESCE(SUM(p.amount), 0) FROM `payments` p WHERE p.branch_id = b.id AND p.gym_id = b.gym_id AND p.status = 'paid' AND MONTH(p.payment_date) = MONTH(CURRENT_DATE()) AND YEAR(p.payment_date) = YEAR(CURRENT_DATE())) AS month_revenue
            FROM `branches` b
            WHERE b.gym_id = :g
            ORDER BY b.is_default DESC, b.id ASC
        ", [':g' => $gymId]);

        return $this->view('branches.index', [
            'pageTitle' => 'Branches - G7 Gym OS',
            'branches' => $branches,
            'entitlements' => $ent,
        ]);
    }

    public function store(): void
    {
        $gymId = TenantContext::getGymId();
        $role = user_role();
        if ($role !== 'owner' && !is_supreme_leader()) {
            $this->redirect('branches', ['error' => 'Only the Gym Owner can create branches.']);
        }

        try {
            $branchId = BranchService::create($gymId, $_POST);
            Database::query("
                INSERT INTO `audit_logs` (`gym_id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `created_at`)
                VALUES (:g, :u, 'branch.created', 'branch', :eid, :details, NOW())
            ", [
                ':g' => $gymId,
                ':u' => (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0),
                ':eid' => $branchId,
                ':details' => json_encode(['name' => trim((string) ($_POST['name'] ?? ''))]),
            ]);
            $this->redirect('branches', ['success' => 'Branch created successfully!']);
        } catch (\Throwable $e) {
            $this->back(['error' => $e->getMessage()]);
        }
    }

    public function update(string $id): void
    {
        $gymId = TenantContext::getGymId();
        $role = user_role();
        if ($role !== 'owner' && !is_supreme_leader()) {
            $this->redirect('branches', ['error' => 'Only the Gym Owner can update branches.']);
        }

        try {
            BranchService::update($gymId, (int) $id, $_POST);
            $this->redirect('branches', ['success' => 'Branch updated successfully!']);
        } catch (\Throwable $e) {
            $this->back(['error' => $e->getMessage()]);
        }
    }
}

