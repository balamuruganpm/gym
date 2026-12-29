<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AttendanceService;
use App\Services\BranchService;
use App\Services\Database;
use App\Services\PlanEntitlement;
use App\Services\Session;

/**
 * Unique Gym Entrance QR Check-In / Check-Out Handler.
 *
 * Placed as a printed QR poster at the gym entrance:
 * - Guest scan -> stores pending QR intent -> redirects to /login -> auto check-in after login.
 * - Logged-in scan -> if not checked in today => Check-In; if checked in => Check-Out.
 * - Basic Plan -> directs user to their dashboard manual Check-In / Check-Out buttons.
 */
class QrCheckinController extends Controller
{
    public function handle(): void
    {
        $slug = trim((string) ($_GET['gym'] ?? ''));
        $branchCode = trim((string) ($_GET['branch'] ?? ''));

        $gym = null;
        if ($slug !== '') {
            $gym = Database::fetchOne("SELECT * FROM `gyms` WHERE `slug` = :s AND `status` = 'active' LIMIT 1", [':s' => $slug]);
        }
        if (!$gym) {
            $opGymId = (int) (company_info('gym_id') ?: 0);
            $gym = $opGymId > 0
                ? Database::fetchOne("SELECT * FROM `gyms` WHERE `id` = :id AND `status` = 'active' LIMIT 1", [':id' => $opGymId])
                : Database::fetchOne("SELECT * FROM `gyms` WHERE `status` = 'active' ORDER BY `id` ASC LIMIT 1");
        }

        if (!$gym) {
            $this->redirect('login', ['error' => 'Gym QR link is invalid or inactive.']);
        }

        $gymId = (int) $gym['id'];
        $branchId = null;
        if ($branchCode !== '') {
            $br = Database::fetchOne(
                "SELECT `id` FROM `branches` WHERE `gym_id` = :g AND `code` = :c AND `status` = 'active' LIMIT 1",
                [':g' => $gymId, ':c' => $branchCode]
            );
            $branchId = $br ? (int) $br['id'] : null;
        }
        if (!$branchId) {
            $branchId = BranchService::getDefaultBranchId($gymId);
        }

        $user = Session::get('user');
        if (!$user || empty($user['id'])) {
            Session::set('pending_qr_checkin', [
                'gym_id' => $gymId,
                'branch_id' => $branchId,
                'ts' => time(),
            ]);
            $this->redirect('login', ['info' => "Sign in to {$gym['name']} to complete your QR Check-In."]);
        }

        $this->executeForCurrentUser($gymId, $branchId);
    }

    public static function processPendingAfterLogin(): bool
    {
        $pending = Session::get('pending_qr_checkin');
        if (!is_array($pending)) {
            return false;
        }
        Session::remove('pending_qr_checkin');

        // Expire pending QR after 10 minutes
        if (time() - (int) ($pending['ts'] ?? 0) > 600) {
            return false;
        }

        $sessionGymId = (int) (Session::get('gym_id') ?? 0);
        $targetGymId = (int) ($pending['gym_id'] ?? 0);
        if ($sessionGymId <= 0 || $sessionGymId !== $targetGymId) {
            return false;
        }

        $branchId = !empty($pending['branch_id']) ? (int) $pending['branch_id'] : BranchService::getDefaultBranchId($sessionGymId);
        (new self())->executeForCurrentUser($sessionGymId, $branchId);
        return true;
    }

    public function executeForCurrentUser(int $gymId, ?int $branchId): void
    {
        $role = user_role();
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $sessionGymId = (int) (Session::get('gym_id') ?? 0);

        if ($sessionGymId !== $gymId) {
            $this->redirect('login', ['error' => 'Your active session belongs to a different gym.']);
        }

        $targetDash = match ($role) {
            'trainer' => 'trainer/dashboard',
            'member' => 'portal/dashboard',
            default => 'attendance',
        };

        if (!PlanEntitlement::hasFeature('qr_attendance', $gymId)) {
            $this->redirect($targetDash, ['info' => 'QR Check-In is an Advance Plan feature. Use the Check-In / Check-Out buttons below.']);
        }

        if ($role === 'member') {
            $member = Database::fetchOne(
                "SELECT `id` FROM `members` WHERE `user_id` = :u AND `gym_id` = :g AND `is_archived` = 0 LIMIT 1",
                [':u' => $userId, ':g' => $gymId]
            );
            if (!$member) {
                $this->redirect('portal/dashboard', ['error' => 'Member profile not linked to this account.']);
            }
            $memberId = (int) $member['id'];
            $existing = Database::fetchOne(
                "SELECT `id`, `status` FROM `member_attendances` WHERE `gym_id` = :g AND `member_id` = :m AND `check_in_date` = CURRENT_DATE() LIMIT 1",
                [':g' => $gymId, ':m' => $memberId]
            );

            try {
                if (!$existing) {
                    AttendanceService::checkIn($gymId, $memberId, $userId, 'Entrance QR Check-In', $branchId, 'qr');
                    $this->redirect('portal/dashboard', ['success' => 'Checked in via QR at ' . date('h:i A') . '!']);
                } elseif (($existing['status'] ?? 'checked_in') === 'checked_in') {
                    AttendanceService::checkOut($gymId, $memberId, $userId, 'Entrance QR Check-Out');
                    $this->redirect('portal/dashboard', ['success' => 'Checked out via QR at ' . date('h:i A') . '!']);
                } else {
                    $this->redirect('portal/dashboard', ['info' => 'You have already completed today\'s Check-In and Check-Out.']);
                }
            } catch (\Throwable $e) {
                $this->redirect('portal/dashboard', ['error' => $e->getMessage()]);
            }
        }

        if ($role === 'trainer') {
            $existing = Database::fetchOne(
                "SELECT `id`, `status` FROM `trainer_attendances` WHERE `gym_id` = :g AND `trainer_user_id` = :u AND `work_date` = CURRENT_DATE() LIMIT 1",
                [':g' => $gymId, ':u' => $userId]
            );
            if (!$existing) {
                Database::query("
                    INSERT INTO `trainer_attendances` (`gym_id`, `branch_id`, `trainer_user_id`, `work_date`, `check_in_time`, `status`, `notes`)
                    VALUES (:g, :b, :u, CURRENT_DATE(), NOW(), 'checked_in', 'Entrance QR Check-In')
                ", [':g' => $gymId, ':b' => $branchId, ':u' => $userId]);
                $this->redirect('trainer/dashboard', ['success' => 'Checked in via QR at ' . date('h:i A') . '!']);
            } elseif (($existing['status'] ?? 'checked_in') === 'checked_in') {
                Database::query("
                    UPDATE `trainer_attendances` SET `check_out_time` = NOW(), `status` = 'checked_out'
                    WHERE `id` = :id AND `gym_id` = :g
                ", [':id' => (int) $existing['id'], ':g' => $gymId]);
                $this->redirect('trainer/dashboard', ['success' => 'Checked out via QR at ' . date('h:i A') . '!']);
            } else {
                $this->redirect('trainer/dashboard', ['info' => 'You have already completed today\'s Check-In and Check-Out.']);
            }
        }

        $this->redirect('attendance?mode=qr');
    }
}
