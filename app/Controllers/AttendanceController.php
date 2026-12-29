<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AttendanceService;
use App\Services\BranchService;
use App\Services\Database;
use App\Services\PlanEntitlement;
use App\Services\Session;
use App\Services\TenantContext;

class AttendanceController extends Controller
{
    public function index(): string
    {
        $gymId = TenantContext::getGymId();
        $today = date('Y-m-d');
        $ent = PlanEntitlement::forGym($gymId);
        $mode = (string) ($_GET['mode'] ?? 'manual');
        if ($mode === 'qr' && !$ent['features']['qr_attendance']) {
            $mode = 'manual';
        }

        $requestedBranch = isset($_GET['branch_id']) ? (int) $_GET['branch_id'] : null;
        $branchId = BranchService::resolveSelectedBranchId($gymId, $requestedBranch);
        $branches = $ent['is_advance'] ? BranchService::allForGym($gymId, true) : [];

        $checkIns = AttendanceService::getTodayCheckIns($gymId, $branchId);
        $todayStats = AttendanceService::getTodayStats($gymId, $branchId);
        $isTrainer = user_role() === 'trainer';
        $closingSummary = $isTrainer ? [] : AttendanceService::getDailyClosingSummary($gymId, $today, $branchId);
        $attendanceBase = $isTrainer ? 'trainer/attendance' : 'attendance';

        $trainerAttendances = [];
        if (!$isTrainer) {
            try {
                $taSql = "
                    SELECT ta.*, u.`name` AS trainer_name, u.`email` AS trainer_email, b.`name` AS branch_name
                    FROM `trainer_attendances` ta
                    INNER JOIN `users` u ON u.`id` = ta.`trainer_user_id`
                    LEFT JOIN `branches` b ON b.`id` = ta.`branch_id`
                    WHERE ta.`gym_id` = :g AND ta.`work_date` = :d
                ";
                $taParams = [':g' => $gymId, ':d' => $today];
                if ($branchId) {
                    $taSql .= " AND ta.`branch_id` = :b";
                    $taParams[':b'] = $branchId;
                }
                $taSql .= " ORDER BY ta.`check_in_time` DESC";
                $trainerAttendances = Database::fetchAll($taSql, $taParams);
            } catch (\Throwable $e) {
                $trainerAttendances = [];
            }
        }

        $membersSql = "
            SELECT m.`id`, m.`member_number`, m.`qr_token`, m.`first_name`, m.`last_name`, m.`phone`, m.`branch_id`, b.`name` AS branch_name
            FROM `members` m
            LEFT JOIN `branches` b ON b.`id` = m.`branch_id`
            WHERE m.`gym_id` = :g AND m.`is_archived` = 0
        ";
        $membersParams = [':g' => $gymId];
        if ($branchId) {
            $membersSql .= " AND m.`branch_id` = :b";
            $membersParams[':b'] = $branchId;
        }
        $membersSql .= " ORDER BY m.`first_name` ASC, m.`last_name` ASC";
        $members = Database::fetchAll($membersSql, $membersParams);

        return $this->view('attendance.index', [
            'pageTitle' => 'Attendance - G7 Gym OS',
            'checkIns' => $checkIns,
            'todayStats' => $todayStats,
            'closingSummary' => $closingSummary,
            'members' => $members,
            'branches' => $branches,
            'selectedBranchId' => $branchId,
            'entitlements' => $ent,
            'mode' => $mode,
            'today' => $today,
            'attendanceBase' => $attendanceBase,
            'isTrainer' => $isTrainer,
            'trainerAttendances' => $trainerAttendances,
        ]);
    }

    public function checkIn(): void
    {
        $gymId = TenantContext::getGymId();
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $memberId = (int) ($_POST['member_id'] ?? 0);
        $branchId = !empty($_POST['branch_id']) ? (int) $_POST['branch_id'] : null;
        $notes = !empty($_POST['notes']) ? (string) $_POST['notes'] : null;
        $base = user_role() === 'trainer' ? 'trainer/attendance' : 'attendance';

        try {
            AttendanceService::checkIn($gymId, $memberId, $userId, $notes, $branchId, 'manual');
            $this->redirect($base . '?mode=manual', ['success' => 'Member checked in successfully!']);
        } catch (\Throwable $e) {
            $this->back(['error' => $e->getMessage()]);
        }
    }

    public function checkOut(): void
    {
        $gymId = TenantContext::getGymId();
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $memberId = (int) ($_POST['member_id'] ?? 0);
        $notes = !empty($_POST['notes']) ? (string) $_POST['notes'] : null;
        $base = user_role() === 'trainer' ? 'trainer/attendance' : 'attendance';

        try {
            AttendanceService::checkOut($gymId, $memberId, $userId, $notes);
            $this->redirect($base . '?mode=manual', ['success' => 'Member checked out successfully!']);
        } catch (\Throwable $e) {
            $this->back(['error' => $e->getMessage()]);
        }
    }

    public function qrScan(): void
    {
        $gymId = TenantContext::getGymId();
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $code = (string) ($_POST['qr_code'] ?? '');
        $branchId = !empty($_POST['branch_id']) ? (int) $_POST['branch_id'] : null;
        $action = (string) ($_POST['action'] ?? 'auto');
        $base = user_role() === 'trainer' ? 'trainer/attendance' : 'attendance';

        try {
            $result = AttendanceService::scanQr($gymId, $code, $userId, $branchId, $action);
            $this->redirect($base . '?mode=qr', ['success' => $result['message']]);
        } catch (\Throwable $e) {
            $this->redirect($base . '?mode=qr', ['error' => $e->getMessage()]);
        }
    }
}
