<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AttendanceService;
use App\Services\Database;
use App\Services\Session;
use App\Services\TenantContext;

class AttendanceController extends Controller
{
    public function index(): string
    {
        $gymId = TenantContext::getGymId();
        $today = date('Y-m-d');

        $checkIns = AttendanceService::getTodayCheckIns($gymId);
        $closingSummary = AttendanceService::getDailyClosingSummary($gymId, $today);
        $members = Database::fetchAll("
            SELECT `id`, `member_number`, `first_name`, `last_name`, `phone`
            FROM `members`
            WHERE `gym_id` = :g AND `is_archived` = 0
            ORDER BY `first_name` ASC, `last_name` ASC
        ", [':g' => $gymId]);

        return $this->view('attendance.index', [
            'pageTitle' => 'Attendance & Daily Closing — GymFlow',
            'checkIns' => $checkIns,
            'closingSummary' => $closingSummary,
            'members' => $members,
            'today' => $today,
        ]);
    }

    public function checkIn(): void
    {
        $gymId = TenantContext::getGymId();
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $memberId = (int) ($_POST['member_id'] ?? 0);
        $notes = !empty($_POST['notes']) ? (string) $_POST['notes'] : null;

        try {
            AttendanceService::checkIn($gymId, $memberId, $userId, $notes);
            $this->redirect('attendance', ['success' => 'Member checked in successfully!']);
        } catch (\Throwable $e) {
            $this->back(['error' => $e->getMessage()]);
        }
    }
}

