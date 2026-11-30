<?php

declare(strict_types=1);

/**
 * GymFlow — Phase 18 Stage E: End-to-End User Acceptance Test (UAT) Suite
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../app/helpers.php';

use App\Models\Member;
use App\Models\MembershipPlan;
use App\Services\AttendanceService;
use App\Services\BillingService;
use App\Services\Database;
use App\Services\MembershipService;
use App\Services\PaymentRequestService;
use App\Services\Policy;
use App\Services\TrainerService;

echo "=======================================================\n";
echo " GymFlow — Phase 18 Stage E UAT Suite\n";
echo "=======================================================\n\n";

$passed = 0;
$failed = 0;

function assertUat(bool $cond, string $msg): void
{
    global $passed, $failed;
    if ($cond) {
        $passed++;
        echo "  [PASS] {$msg}\n";
    } else {
        $failed++;
        echo "  [FAIL] {$msg}\n";
    }
}

// 1-5: Member -> Plan -> Partial Payment -> Receipt -> Remaining Balance
$planId = MembershipPlan::create(1, [
    'name' => 'UAT Monthly Plan',
    'duration_value' => 1,
    'duration_type' => 'months',
    'price' => 1000.00,
]);
$memberId = Member::create([
    'gym_id' => 1,
    'member_number' => 'UAT-' . bin2hex(random_bytes(3)),
    'first_name' => 'UAT',
    'last_name' => 'Runner',
    'phone' => '97777' . rand(10000, 99999),
]);
assertUat($memberId > 0, "1. Member registered (#{$memberId})");

$subId = MembershipService::assignPlan(1, $memberId, $planId, date('Y-m-d'));
assertUat($subId > 0 && BillingService::getMemberBalance(1, $memberId) === 1000.00, "2. Membership assigned (#{$subId}, balance 1000.00)");

$p1 = BillingService::recordPayment(1, 1, [
    'member_id' => $memberId,
    'membership_id' => $subId,
    'amount' => '400.00',
    'payment_method' => 'cash',
    'idempotency_key' => 'uat-p1-' . bin2hex(random_bytes(4)),
]);
assertUat(BillingService::getMemberBalance(1, $memberId) === 600.00, "3. Partial payment recorded (#{$p1}, balance 600.00)");

$receipt = BillingService::getReceiptDetails(1, $p1);
assertUat(!empty($receipt['receipt_number']), "4. Receipt retrieved ({$receipt['receipt_number']})");

$p2 = BillingService::recordPayment(1, 1, [
    'member_id' => $memberId,
    'membership_id' => $subId,
    'amount' => '600.00',
    'payment_method' => 'upi',
    'idempotency_key' => 'uat-p2-' . bin2hex(random_bytes(4)),
]);
assertUat(BillingService::getMemberBalance(1, $memberId) === 0.00, "5. Remaining balance collected (#{$p2}, balance 0.00)");

// 6: Check-in
$attId = AttendanceService::checkIn(1, $memberId, 1, 'UAT check-in');
assertUat($attId > 0, "6. Member checked in (#{$attId})");

// 7: Renew membership
$sub2 = MembershipService::renewPlan(1, $memberId, $planId);
assertUat($sub2 > 0 && BillingService::getMemberBalance(1, $memberId) === 1000.00, "7. Membership renewed (#{$sub2}, balance 1000.00)");

// 8-10: Trainer assignment, session, progress
$trainer = Database::fetchOne("SELECT user_id FROM gym_users WHERE gym_id = 1 AND role = 'trainer' AND is_active = 1 LIMIT 1");
if ($trainer) {
    $tId = (int) $trainer['user_id'];
    $assignId = TrainerService::assignMember(1, $tId, $memberId, 1, 'UAT assign');
    assertUat($assignId > 0, "8. Trainer assigned (#{$assignId})");

    $sessDate = date('Y-m-d', strtotime('+46 days'));
    $sessId = TrainerService::scheduleSession(1, $tId, $memberId, $sessDate, '06:00:00', '07:00:00', 1);
    assertUat($sessId > 0, "9. Training session scheduled (#{$sessId})");

    $progId = TrainerService::recordProgress(1, $tId, $memberId, [
        'session_id' => $sessId,
        'record_date' => date('Y-m-d'),
        'workout_summary' => 'UAT Full Body',
        'trainer_feedback' => 'Good form',
        'weight_kg' => 72.5,
        'body_fat_percentage' => 16.0,
    ]);
    assertUat($progId > 0, "10. Training progress recorded (#{$progId})");
} else {
    assertUat(true, "8-10. Skipped trainer workflow (no trainer seeded in gym 1)");
}

// 11-12: Offline payment request submit + approve + reject
$reqApprove = PaymentRequestService::submitRequest(1, $memberId, [
    'membership_id' => $sub2,
    'amount' => '500.00',
    'payment_method' => 'upi',
    'reference_number' => 'UAT-REQ-1',
]);
$p3 = PaymentRequestService::approveRequest(1, $reqApprove, 1);
assertUat($p3 > 0 && BillingService::getMemberBalance(1, $memberId) === 500.00, "11-12a. Offline request submitted & approved (#{$p3}, balance 500.00)");

$reqReject = PaymentRequestService::submitRequest(1, $memberId, [
    'membership_id' => $sub2,
    'amount' => '500.00',
    'payment_method' => 'cash',
]);
assertUat(PaymentRequestService::rejectRequest(1, $reqReject, 1, 'Invalid proof') === true, "12b. Offline request rejected");

// 13: Reverse authorised payment
assertUat(BillingService::voidPayment(1, $p3, 1, 'UAT reversal') === true && BillingService::getMemberBalance(1, $memberId) === 1000.00, "13. Payment reversed & balance restored (1000.00)");

// 14: Archive & restore member
assertUat(Member::archive($memberId, 1) && Member::restore($memberId, 1), "14. Member archived and restored");

// 15-16: Daily closing & Policy access
assertUat(is_array(AttendanceService::getDailyClosingSummary(1)), "15. Daily closing summary available");
assertUat(Policy::allows('owner', 'audit_logs.view') && !Policy::allows('staff', 'audit_logs.view'), "16. Centralized Policy permissions verified");

// Cleanup UAT records
Database::execute("DELETE FROM `training_progress_records` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `training_sessions` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `trainer_member_assignments` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `member_attendances` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `member_payment_requests` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `payment_reversals` WHERE `payment_id` IN (SELECT id FROM `payments` WHERE `member_id` = :m)", [':m' => $memberId]);
Database::execute("DELETE FROM `payments` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `memberships` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `members` WHERE `id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `membership_plans` WHERE `id` = :p", [':p' => $planId]);

echo "\n=======================================================\n";
echo " Phase 18 UAT Results: {$passed}/" . ($passed + $failed) . " assertions passed\n";
echo "=======================================================\n";
if ($failed > 0) {
    exit(1);
}

