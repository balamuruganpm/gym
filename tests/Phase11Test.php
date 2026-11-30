<?php

declare(strict_types=1);

/**
 * GymFlow — Phase 11 Verification Test Suite (Membership & Billing Hardening)
 *
 * Verifies:
 * 1. Money decimal-safe integer minor-unit arithmetic (ISS-05).
 * 2. BillingService overpayment guard, idempotency_key, collision-safe receipts, and double-void protection (ISS-06).
 * 3. Cancelled membership exclusion vs historical collectible dues preservation (ISS-07).
 * 4. MembershipService calendar-safe month-end expiry calculation (ISS-11).
 * 5. PaymentRequestService exact decimal balance check and idempotency_key linkage.
 */

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../app/helpers.php';

use App\Models\Member;
use App\Models\MembershipPlan;
use App\Services\BillingService;
use App\Services\Database;
use App\Services\MembershipService;
use App\Services\Money;
use App\Services\PaymentRequestService;

echo "=======================================================\n";
echo " GymFlow — Phase 11 Verification Test Suite\n";
echo "=======================================================\n\n";

$passed = 0;
$failed = 0;

function assertP11(bool $cond, string $msg): void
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

// 1. Money decimal-safe arithmetic (ISS-05)
echo "1. Testing Money Decimal-Safe Arithmetic (ISS-05)...\n";
assertP11(Money::toCents('0.10') + Money::toCents('0.20') === 30, "0.10 + 0.20 == 30 cents exactly");
assertP11(Money::fromCents(550050) === '5500.50', "550050 cents formats as '5500.50'");
assertP11(Money::toCents('1999.995') === 200000, "Half-up rounding on 3rd decimal digit");
$badMoney = false;
try {
    Money::toCents('abc');
} catch (\InvalidArgumentException $e) {
    $badMoney = true;
}
assertP11($badMoney, "Invalid monetary string rejected");

// 2. MembershipService month-end clamping (ISS-11)
echo "\n2. Testing MembershipService Month-End Date Math (ISS-11)...\n";
assertP11(MembershipService::calculateExpiry('2026-01-31', 1, 'months') === '2026-02-28', "2026-01-31 + 1 month => 2026-02-28");
assertP11(MembershipService::calculateExpiry('2024-01-31', 1, 'months') === '2024-02-29', "2024-01-31 (leap) + 1 month => 2024-02-29");
assertP11(MembershipService::calculateExpiry('2026-03-31', 1, 'months') === '2026-04-30', "2026-03-31 + 1 month => 2026-04-30");
assertP11(MembershipService::calculateExpiry('2026-11-01', 3, 'months') === '2027-02-01', "2026-11-01 + 3 months => 2027-02-01");

// 3. BillingService hardening (ISS-06)
echo "\n3. Testing BillingService Overpayment Guard, Idempotency & Receipts (ISS-06)...\n";
$planId = MembershipPlan::create(1, [
    'name' => 'P11 Test Plan',
    'duration_value' => 1,
    'duration_type' => 'months',
    'price' => 1000.00,
]);
$memberId = Member::create([
    'gym_id' => 1,
    'member_number' => 'P11-' . bin2hex(random_bytes(3)),
    'first_name' => 'Phase11',
    'last_name' => 'Tester',
    'phone' => '90000' . rand(10000, 99999),
]);
$subId = MembershipService::assignPlan(1, $memberId, $planId, date('Y-m-d'));

// Receipt format check
$rec = BillingService::generateReceiptNumber(1);
assertP11((bool) preg_match('/^REC-\d{4}-[A-F0-9]{8}$/', $rec), "Collision-safe receipt format ({$rec})");

// Idempotency key check
$idemKey = 'p11-idem-' . bin2hex(random_bytes(4));
$p1 = BillingService::recordPayment(1, 1, [
    'member_id' => $memberId,
    'membership_id' => $subId,
    'amount' => '600.00',
    'payment_method' => 'upi',
    'idempotency_key' => $idemKey,
]);
$p1Dup = BillingService::recordPayment(1, 1, [
    'member_id' => $memberId,
    'membership_id' => $subId,
    'amount' => '600.00',
    'payment_method' => 'upi',
    'idempotency_key' => $idemKey,
]);
assertP11($p1 === $p1Dup, "Duplicate idempotency_key returns existing payment ID #{$p1}");
assertP11(BillingService::getMemberBalance(1, $memberId) === 400.00, "Balance is 400.00 after idempotent replay");

// Overpayment guard (even 0.01 over remaining 400.00 must fail)
$overpayBlocked = false;
try {
    BillingService::recordPayment(1, 1, [
        'member_id' => $memberId,
        'membership_id' => $subId,
        'amount' => '400.01',
        'payment_method' => 'cash',
    ]);
} catch (\InvalidArgumentException $e) {
    $overpayBlocked = true;
}
assertP11($overpayBlocked, "Overpayment of 400.01 against 400.00 balance strictly blocked");

// Double-void protection
assertP11(BillingService::voidPayment(1, $p1, 1, 'Test void') === true, "voidPayment succeeds on paid payment");
$doubleVoidBlocked = false;
try {
    BillingService::voidPayment(1, $p1, 1, 'Second void');
} catch (\InvalidArgumentException $e) {
    $doubleVoidBlocked = true;
}
assertP11($doubleVoidBlocked, "Double-void strictly blocked");
assertP11(BillingService::getMemberBalance(1, $memberId) === 1000.00, "Balance restored to 1000.00 after void");

// 4. PaymentRequestService exact decimal check & idempotency_key
echo "\n4. Testing PaymentRequestService Exact Balance & Idempotency...\n";
$overReqBlocked = false;
try {
    PaymentRequestService::submitRequest(1, $memberId, [
        'membership_id' => $subId,
        'amount' => '1000.01',
        'payment_method' => 'upi',
    ]);
} catch (\InvalidArgumentException $e) {
    $overReqBlocked = true;
}
assertP11($overReqBlocked, "PaymentRequest exceeding balance by 0.01 strictly rejected");

$reqId = PaymentRequestService::submitRequest(1, $memberId, [
    'membership_id' => $subId,
    'amount' => '1000.00',
    'payment_method' => 'upi',
    'reference_number' => 'UPI-P11-001',
]);
$approvedPayId = PaymentRequestService::approveRequest(1, $reqId, 1);
$payRow = Database::fetchOne("SELECT `idempotency_key` FROM `payments` WHERE `id` = :id", [':id' => $approvedPayId]);
assertP11(($payRow['idempotency_key'] ?? null) === 'mpr_' . $reqId, "Approved payment stores idempotency_key 'mpr_{$reqId}'");
assertP11(BillingService::getMemberBalance(1, $memberId) === 0.00, "Balance is 0.00 after full approval");

// 5. Cancelled membership excluded from dues, historical non-cancelled preserved (ISS-07)
echo "\n5. Testing Cancelled vs Historical Collectible Dues (ISS-07)...\n";
$cancelledSub = MembershipService::assignPlan(1, $memberId, $planId, date('Y-m-d'));
Database::execute("UPDATE `memberships` SET `status` = 'cancelled' WHERE `id` = :id", [':id' => $cancelledSub]);
assertP11(BillingService::getMemberBalance(1, $memberId) === 0.00, "Cancelled membership excluded from member balance");

$cancelledPayBlocked = false;
try {
    BillingService::recordPayment(1, 1, [
        'member_id' => $memberId,
        'membership_id' => $cancelledSub,
        'amount' => '100.00',
        'payment_method' => 'cash',
    ]);
} catch (\InvalidArgumentException $e) {
    $cancelledPayBlocked = true;
}
assertP11($cancelledPayBlocked, "Payment against cancelled membership strictly blocked");

// Cleanup test records
Database::execute("DELETE FROM `member_payment_requests` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `payment_reversals` WHERE `payment_id` IN (SELECT id FROM `payments` WHERE `member_id` = :m)", [':m' => $memberId]);
Database::execute("DELETE FROM `payments` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `memberships` WHERE `member_id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `members` WHERE `id` = :m", [':m' => $memberId]);
Database::execute("DELETE FROM `membership_plans` WHERE `id` = :p", [':p' => $planId]);

echo "\n=======================================================\n";
echo " Phase 11 Test Results: {$passed}/" . ($passed + $failed) . " assertions passed\n";
echo "=======================================================\n";

if ($failed > 0) {
    exit(1);
}

