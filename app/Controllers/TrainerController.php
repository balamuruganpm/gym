<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\Database;
use App\Services\Session;
use App\Services\TrainerService;
use App\Validators\Validator;

class TrainerController extends Controller
{
    /**
     * Trainer Personal Dashboard.
     */
    public function dashboard(): string
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);
        $user = Session::get('user') ?? [];
        $gym = Session::get('gym') ?? ['name' => 'GymFlow'];

        $assignedMembers = TrainerService::getAssignedMembers($gymId, $userId);
        $assignedCount = count($assignedMembers);

        // Today's sessions
        $todaySessions = Database::fetchAll("
            SELECT ts.*, m.first_name, m.last_name, m.phone, m.member_number
            FROM `training_sessions` ts
            INNER JOIN `members` m ON m.id = ts.member_id
            WHERE ts.trainer_user_id = :trainer_id AND ts.gym_id = :gym_id 
              AND ts.session_date = CURRENT_DATE()
            ORDER BY ts.start_time ASC
        ", [':trainer_id' => $userId, ':gym_id' => $gymId]);

        $todaySessionsCount = count(array_filter($todaySessions, fn($s) => $s['status'] === 'scheduled'));

        // Upcoming scheduled sessions (next 5)
        $upcomingSessions = Database::fetchAll("
            SELECT ts.*, m.first_name, m.last_name, m.phone, m.member_number
            FROM `training_sessions` ts
            INNER JOIN `members` m ON m.id = ts.member_id
            WHERE ts.trainer_user_id = :trainer_id AND ts.gym_id = :gym_id 
              AND ts.session_date >= CURRENT_DATE() AND ts.status = 'scheduled'
            ORDER BY ts.session_date ASC, ts.start_time ASC
            LIMIT 5
        ", [':trainer_id' => $userId, ':gym_id' => $gymId]);

        // Recent progress records
        $recentProgress = Database::fetchAll("
            SELECT tpr.*, m.first_name, m.last_name, m.member_number
            FROM `training_progress_records` tpr
            INNER JOIN `members` m ON m.id = tpr.member_id
            WHERE tpr.trainer_user_id = :trainer_id AND tpr.gym_id = :gym_id
            ORDER BY tpr.record_date DESC, tpr.id DESC
            LIMIT 4
        ", [':trainer_id' => $userId, ':gym_id' => $gymId]);

        // Trainer's own daily check-in/check-out
        $myAttendance = null;
        try {
            $myAttendance = Database::fetchOne("
                SELECT * FROM `trainer_attendances`
                WHERE `gym_id` = :g AND `trainer_user_id` = :u AND `work_date` = CURRENT_DATE()
                LIMIT 1
            ", [':g' => $gymId, ':u' => $userId]);
        } catch (\Throwable $e) {
            $myAttendance = null;
        }

        return $this->view('trainer.dashboard', [
            'pageTitle' => 'Trainer Workspace - ' . company_info('brand_name', 'G7 Gym OS'),
            'user' => $user,
            'gym' => $gym,
            'assignedCount' => $assignedCount,
            'todaySessionsCount' => $todaySessionsCount,
            'activeMembers' => $assignedMembers,
            'todaySessions' => $todaySessions,
            'upcomingSessions' => $upcomingSessions,
            'recentProgress' => $recentProgress,
            'myAttendance' => $myAttendance,
        ]);
    }

    /**
     * View all assigned members.
     */
    public function members(): string
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);

        $assignedMembers = TrainerService::getAssignedMembers($gymId, $userId);

        return $this->view('trainer.members', [
            'pageTitle' => 'My Assigned Trainees - GymFlow',
            'members' => $assignedMembers,
        ]);
    }

    /**
     * View single assigned member profile & history.
     */
    public function memberDetails(string $id): string
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);
        $memberId = (int) $id;

        // Strict isolation check: Trainer can only view assigned members!
        if (!TrainerService::isMemberAssigned($gymId, $userId, $memberId)) {
            $this->redirect('trainer/members', ['error' => 'Access Denied: You can only view members assigned directly to you.']);
        }

        $member = Database::fetchOne("
            SELECT * FROM `members` WHERE `id` = :id AND `gym_id` = :gym_id LIMIT 1
        ", [':id' => $memberId, ':gym_id' => $gymId]);

        $activeMembership = Database::fetchOne("
            SELECT * FROM `memberships` WHERE `member_id` = :m_id AND `gym_id` = :gym_id AND `status` = 'active' ORDER BY id DESC LIMIT 1
        ", [':m_id' => $memberId, ':gym_id' => $gymId]);

        $sessions = Database::fetchAll("
            SELECT * FROM `training_sessions` 
            WHERE `member_id` = :m_id AND `trainer_user_id` = :trainer_id AND `gym_id` = :gym_id
            ORDER BY session_date DESC, start_time DESC
        ", [':m_id' => $memberId, ':trainer_id' => $userId, ':gym_id' => $gymId]);

        $progressHistory = TrainerService::getMemberProgressHistory($gymId, $memberId, $userId);

        return $this->view('trainer.member_details', [
            'pageTitle' => ($member['first_name'] . ' ' . $member['last_name']) . ' - Trainee Profile',
            'member' => $member,
            'activeMembership' => $activeMembership,
            'sessions' => $sessions,
            'progressHistory' => $progressHistory,
        ]);
    }

    /**
     * View & Manage Trainer Availability.
     */
    public function availability(): string
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);

        $availabilities = TrainerService::getTrainerAvailability($gymId, $userId);

        return $this->view('trainer.availability', [
            'pageTitle' => 'My Availability Schedule - GymFlow',
            'availabilities' => $availabilities,
        ]);
    }

    /**
     * Save availability slot.
     */
    public function storeAvailability(): void
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);

        $validator = Validator::make($_POST, [
            'type' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        if ($validator->fails()) {
            $this->back(['errors' => $validator->errors()]);
        }

        try {
            TrainerService::setAvailability($gymId, $userId, $_POST);
            $this->redirect('trainer/availability', ['success' => 'Availability slot saved successfully!']);
        } catch (\Throwable $e) {
            $this->back(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove an availability slot.
     */
    public function deleteAvailability(string $id): void
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);
        $availId = (int) $id;

        TrainerService::deleteAvailability($gymId, $userId, $availId);
        $this->redirect('trainer/availability', ['info' => 'Availability slot removed.']);
    }

    /**
     * Sessions Calendar & Agenda.
     */
    public function sessions(): string
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);

        $sessions = Database::fetchAll("
            SELECT ts.*, m.first_name, m.last_name, m.member_number, m.phone
            FROM `training_sessions` ts
            INNER JOIN `members` m ON m.id = ts.member_id
            WHERE ts.trainer_user_id = :trainer_id AND ts.gym_id = :gym_id
            ORDER BY ts.session_date DESC, ts.start_time DESC
        ", [':trainer_id' => $userId, ':gym_id' => $gymId]);

        $assignedMembers = TrainerService::getAssignedMembers($gymId, $userId);

        return $this->view('trainer.sessions', [
            'pageTitle' => 'Training Sessions & Calendar - GymFlow',
            'sessions' => $sessions,
            'assignedMembers' => $assignedMembers,
        ]);
    }

    /**
     * Schedule a new training session.
     */
    public function storeSession(): void
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);

        $validator = Validator::make($_POST, [
            'member_id' => 'required',
            'session_date' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        if ($validator->fails()) {
            $this->back(['errors' => $validator->errors()]);
        }

        $memberId = (int) $_POST['member_id'];
        $sessionDate = trim($_POST['session_date']);
        $startTime = trim($_POST['start_time']);
        $endTime = trim($_POST['end_time']);
        $notes = !empty($_POST['notes']) ? trim($_POST['notes']) : null;

        try {
            TrainerService::scheduleSession(
                $gymId,
                $userId,
                $memberId,
                $sessionDate,
                $startTime,
                $endTime,
                $userId,
                $notes
            );

            $this->redirect('trainer/sessions', ['success' => 'Training session scheduled successfully!']);
        } catch (\Throwable $e) {
            $this->back(['error' => $e->getMessage()]);
        }
    }

    /**
     * Update session status (completed, cancelled, no_show).
     */
    public function updateSessionStatus(string $id): void
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);
        $sessionId = (int) $id;
        $status = trim((string) ($_POST['status'] ?? 'completed'));
        $notes = !empty($_POST['notes']) ? trim($_POST['notes']) : null;

        try {
            TrainerService::updateSessionStatus($gymId, $sessionId, $userId, $status, $notes);
            $this->redirect('trainer/sessions', ['success' => "Session marked as {$status}!"]);
        } catch (\Throwable $e) {
            $this->back(['error' => $e->getMessage()]);
        }
    }

    /**
     * Progress tracking list.
     */
    public function progress(): string
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);

        $progressRecords = Database::fetchAll("
            SELECT tpr.*, m.first_name, m.last_name, m.member_number
            FROM `training_progress_records` tpr
            INNER JOIN `members` m ON m.id = tpr.member_id
            WHERE tpr.trainer_user_id = :trainer_id AND tpr.gym_id = :gym_id
            ORDER BY tpr.record_date DESC, tpr.id DESC
        ", [':trainer_id' => $userId, ':gym_id' => $gymId]);

        $assignedMembers = TrainerService::getAssignedMembers($gymId, $userId);

        return $this->view('trainer.progress', [
            'pageTitle' => 'Workout & Training Progress - GymFlow',
            'records' => $progressRecords,
            'assignedMembers' => $assignedMembers,
        ]);
    }

    /**
     * Record new workout progress.
     */
    public function storeProgress(): void
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);

        $validator = Validator::make($_POST, [
            'member_id' => 'required',
            'workout_summary' => 'required|min:3',
        ]);

        if ($validator->fails()) {
            $this->back(['errors' => $validator->errors()]);
        }

        $memberId = (int) $_POST['member_id'];

        try {
            TrainerService::recordProgress($gymId, $userId, $memberId, $_POST);
            $this->redirect('trainer/progress', ['success' => 'Workout progress recorded successfully!']);
        } catch (\Throwable $e) {
            $this->back(['error' => $e->getMessage()]);
        }
    }

    /**
     * Register a new member (only when Owner enabled `can_register_members`).
     */
    public function createMember(): string
    {
        if (!trainer_can_register_members()) {
            $this->redirect('trainer/dashboard', ['error' => 'Member registration is disabled for your trainer account.']);
        }

        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);
        $plans = Database::fetchAll("SELECT `id`, `name`, `price`, `duration_value`, `duration_type` FROM `membership_plans` WHERE `gym_id` = :g AND `is_active` = 1 ORDER BY `price` ASC", [':g' => $gymId]);

        return $this->view('trainer.create_member', [
            'pageTitle' => 'Add New Member - Trainer Portal',
            'plans' => $plans,
        ]);
    }

    public function storeMember(): void
    {
        if (!trainer_can_register_members()) {
            $this->redirect('trainer/dashboard', ['error' => 'Member registration is disabled for your trainer account.']);
        }

        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);
        $branchId = (int) (Session::get('user_branch_id') ?: \App\Services\BranchService::getDefaultBranchId($gymId));

        $validator = Validator::make($_POST, [
            'first_name' => 'required|min:2|max:80',
            'phone' => 'required|min:6|max:25',
        ]);

        if ($validator->fails()) {
            $this->back(['errors' => $validator->errors()]);
        }

        $firstName = trim((string) $_POST['first_name']);
        $lastName = !empty($_POST['last_name']) ? trim((string) $_POST['last_name']) : null;
        $phone = trim((string) $_POST['phone']);
        $email = !empty($_POST['email']) ? strtolower(trim((string) $_POST['email'])) : null;
        $gender = in_array(($_POST['gender'] ?? ''), ['male', 'female', 'other'], true) ? $_POST['gender'] : null;

        try {
            $memberId = Database::transaction(function (\PDO $pdo) use ($gymId, $branchId, $userId, $firstName, $lastName, $phone, $email, $gender) {
                $nextNum = (int) $pdo->query("SELECT COUNT(*) FROM `members` WHERE `gym_id` = " . (int) $gymId)->fetchColumn() + 1;
                $memberNumber = 'G7-' . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
                $qrToken = 'G7M-' . $gymId . '-' . strtoupper(bin2hex(random_bytes(5)));

                $stmt = $pdo->prepare("
                    INSERT INTO `members` (`gym_id`, `branch_id`, `member_number`, `qr_token`, `first_name`, `last_name`, `phone`, `email`, `gender`, `is_archived`, `created_at`)
                    VALUES (:g, :b, :num, :qr, :fn, :ln, :ph, :em, :gen, 0, NOW())
                ");
                $stmt->execute([
                    ':g' => $gymId,
                    ':b' => $branchId,
                    ':num' => $memberNumber,
                    ':qr' => $qrToken,
                    ':fn' => $firstName,
                    ':ln' => $lastName,
                    ':ph' => $phone,
                    ':em' => $email,
                    ':gen' => $gender,
                ]);
                $mId = (int) $pdo->lastInsertId();

                // Auto-assign to this trainer
                $pdo->prepare("
                    INSERT INTO `trainer_member_assignments` (`gym_id`, `trainer_user_id`, `member_id`, `status`, `assigned_by_user_id`, `assigned_at`, `created_at`)
                    VALUES (:g, :t, :m, 'active', :t2, NOW(), NOW())
                ")->execute([':g' => $gymId, ':t' => $userId, ':m' => $mId, ':t2' => $userId]);

                $pdo->prepare("
                    INSERT INTO `audit_logs` (`gym_id`, `user_id`, `action`, `entity_type`, `entity_id`, `details`, `created_at`)
                    VALUES (:g, :u, 'member.created_by_trainer', 'member', :m, :d, NOW())
                ")->execute([
                    ':g' => $gymId,
                    ':u' => $userId,
                    ':m' => $mId,
                    ':d' => json_encode(['member_number' => $memberNumber, 'name' => trim($firstName . ' ' . ($lastName ?? ''))]),
                ]);

                return $mId;
            });

            $this->redirect('trainer/members', ['success' => "Member registered successfully (#{$memberId})!"]);
        } catch (\Throwable $e) {
            $this->back(['error' => 'Failed to register member: ' . $e->getMessage()]);
        }
    }

    /**
     * Trainer self Check-In for today.
     */
    public function selfCheckIn(): void
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);
        $branchId = Session::get('user_branch_id') ? (int) Session::get('user_branch_id') : null;

        $existing = Database::fetchOne(
            "SELECT `id` FROM `trainer_attendances` WHERE `gym_id` = :g AND `trainer_user_id` = :u AND `work_date` = CURRENT_DATE() LIMIT 1",
            [':g' => $gymId, ':u' => $userId]
        );
        if ($existing) {
            $this->redirect('trainer/dashboard', ['error' => 'You have already checked in today.']);
        }

        Database::query("
            INSERT INTO `trainer_attendances` (`gym_id`, `branch_id`, `trainer_user_id`, `work_date`, `check_in_time`, `status`)
            VALUES (:g, :b, :u, CURRENT_DATE(), NOW(), 'checked_in')
        ", [':g' => $gymId, ':b' => $branchId, ':u' => $userId]);

        $this->redirect('trainer/dashboard', ['success' => 'Checked in for today!']);
    }

    /**
     * Trainer self Check-Out for today.
     */
    public function selfCheckOut(): void
    {
        $userId = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gymId = (int) (Session::get('gym_id') ?? Session::get('gym')['id'] ?? 0);

        $existing = Database::fetchOne(
            "SELECT `id`, `status` FROM `trainer_attendances` WHERE `gym_id` = :g AND `trainer_user_id` = :u AND `work_date` = CURRENT_DATE() LIMIT 1",
            [':g' => $gymId, ':u' => $userId]
        );
        if (!$existing) {
            $this->redirect('trainer/dashboard', ['error' => 'Please check in first before checking out.']);
        }
        if (($existing['status'] ?? '') === 'checked_out') {
            $this->redirect('trainer/dashboard', ['error' => 'You have already checked out today.']);
        }

        Database::query("
            UPDATE `trainer_attendances`
            SET `check_out_time` = NOW(), `status` = 'checked_out'
            WHERE `id` = :id AND `gym_id` = :g
        ", [':id' => (int) $existing['id'], ':g' => $gymId]);

        $this->redirect('trainer/dashboard', ['success' => 'Checked out for today!']);
    }
}
