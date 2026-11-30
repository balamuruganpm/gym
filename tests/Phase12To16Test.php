<?php

declare(strict_types=1);

/**
 * GymFlow — Phases 12-16 Verification Test Suite
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../app/helpers.php';

use App\Middleware\RoleMiddleware;
use App\Models\Member;
use App\Services\AttendanceService;
use App\Services\Database;
use App\Services\Policy;
use App\Services\Session;

echo "=======================================================\n";
echo " GymFlow — Phases 12-16 Verification Test Suite\n";
echo "=======================================================\n\n";

$passed = 0;
$failed = 0;

function assertP12(bool $cond, string $msg): void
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

// 1. Policy Gate (ISS-13)
echo "1. Testing Policy Permission Gate (ISS-13)...\n";
assertP12(Policy::allows('owner', 'payments.reverse') === true, "Owner can reverse payments");
assertP12(Policy::allows('staff', 'payments.reverse') === false, "Staff cannot reverse payments");
assertP12(Policy::allows('manager', 'payments.reverse') === false, "Dead 'manager' role rejected");
assertP12(Policy::allows('trainer', 'progress.manage_assigned') === true, "Trainer can manage assigned progress");
assertP12(Policy::allows('member', 'payments.record') === false, "Member cannot record payments");

// 2. Read-only Support Mode (ISS-02)
echo "\n2. Testing Read-Only Support Mode (ISS-02)...\n";
Session::start();
Session::set('user', ['id' => 999, 'is_supreme_leader' => 1]);
Session::set('is_supreme_leader', true);
Session::set('support_mode', true);
$mw = new RoleMiddleware(['owner', 'staff']);

$_SERVER['REQUEST_METHOD'] = 'GET';
assertP12($mw->isAuthorized() === true, "Support mode allows GET inspection");

$_SERVER['REQUEST_METHOD'] = 'POST';
assertP12($mw->isAuthorized() === false, "Support mode blocks POST mutations");
Session::destroy();

// 3. Attendance Service & Daily Closing (Phase 13)
echo "\n3. Testing AttendanceService & Daily Closing (Phase 13)...\n";
$memberId = Member::create([
    'gym_id' => 1,
    'member_number' => 'ATT-' . bin2hex(random_bytes(3)),
    'first_name' => 'CheckIn',
    'last_name' => 'Member',
    'phone' => '98888' . rand(10000, 99999),
]);

$attId = AttendanceService::checkIn(1, $memberId, 1, 'Morning workout');
assertP12($attId > 0, "Member checked in (#{$attId})");

$dupBlocked = false;
try {
    AttendanceService::checkIn(1, $memberId, 1);
} catch (\InvalidArgumentException $e) {
    $dupBlocked = true;
}
assertP12($dupBlocked, "Duplicate same-day check-in blocked");
assertP12(is_array(AttendanceService::getDailyClosingSummary(1)), "Daily closing summary returns array");

Database::execute("DELETE FROM `member_attendances` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `members` WHERE `id` = :m", [':m' => $memberId]);

// 4. UI Design System: Zero single-sided borders in app.css (ISS-15)
echo "\n4. Testing Design System Single-Sided Border Compliance (ISS-15)...\n";
$css = file_get_contents(__DIR__ . '/../public/assets/css/app.css');
$hasSingleBorder = (bool) preg_match('/border-(top|bottom|left|right)\s*:/i', $css);
assertP12($hasSingleBorder === false, "app.css contains zero single-sided border rules");

echo "\n=======================================================\n";
echo " Phases 12-16 Test Results: {$passed}/" . ($passed + $failed) . " assertions passed\n";
echo "=======================================================\n";

if ($failed > 0) {
    exit(1);
}

