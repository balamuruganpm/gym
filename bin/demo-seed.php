<?php

declare(strict_types=1);

/**
 * G7 Gym OS — Fresh Demo Data Seeder
 *
 * Resets old demo credentials/data (keeping SupremeLeader `balaedsty@gmail.com` intact)
 * and seeds:
 * - 1 Gym (G7 Fitness Gym, Advance Plan with 2 Branches)
 * - 1 Owner (`owner@g7gym.test` / `Owner@1234`)
 * - 3 Trainers (`trainer1@g7gym.test` [Add ON], `trainer2@g7gym.test` [Add ON], `trainer3@g7gym.test` [Add OFF])
 * - 10 Members (`member1@g7gym.test` .. `member10@g7gym.test` / `Member@1234`) across Active, Expiring Soon, Expired & Dues states
 *
 * Usage:
 *   php bin/demo-seed.php
 */

require_once __DIR__ . '/demo-reset.php';

use App\Services\Database;

$pdo = Database::getConnection();
echo "\nSeeding fresh G7 Gym OS demo dataset...\n";

// 1. Create Single Operational Gym (Advance Plan with 2 branches)
$pdo->prepare("
    INSERT INTO `gyms` (`slug`, `name`, `phone`, `email`, `address`, `currency_symbol`, `currency_code`, `timezone`, `status`, `plan_tier`, `max_branches`, `qr_attendance_enabled`, `branch_manager_enabled`, `created_at`)
    VALUES ('g7-fitness-gym', 'G7 Fitness Gym', '+91 98400 12345', 'owner@g7gym.test', 'Anna Nagar, Chennai', '₹', 'INR', 'Asia/Kolkata', 'active', 'advance', 5, 1, 1, NOW())
")->execute();
$gymId = (int) $pdo->lastInsertId();

// 2. Create 2 Branches
$pdo->prepare("
    INSERT INTO `branches` (`gym_id`, `name`, `code`, `address`, `phone`, `email`, `status`, `is_default`, `created_at`)
    VALUES
    (:g1, 'Main Branch', 'MAIN', 'Anna Nagar East, Chennai', '+91 98400 12345', 'main@g7gym.test', 'active', 1, NOW()),
    (:g2, 'RS Puram Branch', 'RSP', 'DB Road, RS Puram, Coimbatore', '+91 98400 54321', 'rsp@g7gym.test', 'active', 0, NOW())
")->execute([':g1' => $gymId, ':g2' => $gymId]);
$branches = $pdo->query("SELECT `id`, `code` FROM `branches` WHERE `gym_id` = {$gymId} ORDER BY `id` ASC")->fetchAll(\PDO::FETCH_KEY_PAIR);
$branchIds = array_keys($branches);
$mainBranchId = (int) $branchIds[0];
$rspBranchId = (int) $branchIds[1];

// 3. Create 1 Owner
$ownerPass = password_hash('Owner@1234', PASSWORD_DEFAULT);
$pdo->prepare("
    INSERT INTO `users` (`name`, `email`, `password_hash`, `phone`, `status`, `created_at`)
    VALUES ('Gowtham Owner', 'owner@g7gym.test', :p, '+91 98400 11111', 'active', NOW())
")->execute([':p' => $ownerPass]);
$ownerId = (int) $pdo->lastInsertId();
$pdo->prepare("
    INSERT INTO `gym_users` (`gym_id`, `branch_id`, `user_id`, `role`, `is_active`, `can_register_members`, `created_at`)
    VALUES (:g, :b, :u, 'owner', 1, 1, NOW())
")->execute([':g' => $gymId, ':b' => $mainBranchId, ':u' => $ownerId]);

// 4. Create 3 Trainers (2 with member add access, 1 view-only)
$trainerPass = password_hash('Trainer@1234', PASSWORD_DEFAULT);
$trainersSpec = [
    ['name' => 'Coach Surya', 'email' => 'trainer1@g7gym.test', 'phone' => '+91 98400 22201', 'branch' => $mainBranchId, 'can_reg' => 1],
    ['name' => 'Coach Divya', 'email' => 'trainer2@g7gym.test', 'phone' => '+91 98400 22202', 'branch' => $rspBranchId, 'can_reg' => 1],
    ['name' => 'Coach Vikram', 'email' => 'trainer3@g7gym.test', 'phone' => '+91 98400 22203', 'branch' => $mainBranchId, 'can_reg' => 0],
];
$trainerIds = [];
foreach ($trainersSpec as $t) {
    $pdo->prepare("
        INSERT INTO `users` (`name`, `email`, `password_hash`, `phone`, `status`, `created_at`)
        VALUES (:n, :e, :p, :ph, 'active', NOW())
    ")->execute([':n' => $t['name'], ':e' => $t['email'], ':p' => $trainerPass, ':ph' => $t['phone']]);
    $tId = (int) $pdo->lastInsertId();
    $trainerIds[] = $tId;
    $pdo->prepare("
        INSERT INTO `gym_users` (`gym_id`, `branch_id`, `user_id`, `role`, `is_active`, `can_register_members`, `created_at`)
        VALUES (:g, :b, :u, 'trainer', 1, :reg, NOW())
    ")->execute([':g' => $gymId, ':b' => $t['branch'], ':u' => $tId, ':reg' => $t['can_reg']]);
}

// 5. Membership Plans
$plansSpec = [
    ['1 Month Basic', 'months', 1, 2000.00],
    ['3 Months Pro', 'months', 3, 5500.00],
    ['6 Months Transformation', 'months', 6, 9500.00],
    ['1 Year Elite', 'months', 12, 16000.00],
];
$planIds = [];
foreach ($plansSpec as [$pName, $dType, $dVal, $price]) {
    $pdo->prepare("
        INSERT INTO `membership_plans` (`gym_id`, `name`, `duration_type`, `duration_value`, `price`, `is_active`, `created_at`)
        VALUES (:g, :n, :dt, :dv, :pr, 1, NOW())
    ")->execute([':g' => $gymId, ':n' => $pName, ':dt' => $dType, ':dv' => $dVal, ':pr' => $price]);
    $planIds[] = ['id' => (int) $pdo->lastInsertId(), 'name' => $pName, 'price' => $price];
}

// 6. Create 10 Diverse Members (Active, Expiring Soon, Expired, Partial Dues, Paid)
$memberPass = password_hash('Member@1234', PASSWORD_DEFAULT);
$membersSpec = [
    ['Karthik', 'Subramanian', 'male', $mainBranchId, 2, '-30 days', '+150 days', 9500.00, 'upi', true],    // Active, full paid
    ['Ananya', 'Rao', 'female', $mainBranchId, 3, '-60 days', '+305 days', 16000.00, 'card', true],         // Active 1yr, full paid
    ['Vikram', 'Singh', 'male', $rspBranchId, 1, '-20 days', '+70 days', 3500.00, 'cash', true],            // Active, partial dues (2000 due)
    ['Sneha', 'Patel', 'female', $rspBranchId, 0, '-28 days', '+2 days', 2000.00, 'upi', true],             // Expiring Soon (2 days)
    ['Arjun', 'Mehta', 'male', $mainBranchId, 1, '-85 days', '+5 days', 5500.00, 'bank_transfer', false],   // Expiring Soon (5 days)
    ['Rahul', 'Menon', 'male', $mainBranchId, 0, '-40 days', '-10 days', 2000.00, 'cash', false],           // Expired 10 days ago
    ['Priya', 'Sharma', 'female', $rspBranchId, 1, '-115 days', '-25 days', 4000.00, 'upi', false],         // Expired 25 days ago + dues
    ['Dinesh', 'Kumar', 'male', $mainBranchId, 2, '-10 days', '+170 days', 9500.00, 'card', true],          // Active
    ['Nandhini', 'K', 'female', $rspBranchId, 0, '-25 days', '+4 days', 1500.00, 'cash', false],           // Expiring Soon (4 days) + dues
    ['Sathish', 'Prabhu', 'male', $mainBranchId, 3, '-5 days', '+360 days', 12000.00, 'upi', true],         // Active 1yr + partial dues
];

foreach ($membersSpec as $idx => $m) {
    $num = $idx + 1;
    [$fn, $ln, $gender, $brId, $planIdx, $startMod, $expMod, $paidAmt, $payMethod, $checkedIn] = $m;
    $email = "member{$num}@g7gym.test";
    $phone = '+91 98401 000' . str_pad((string) $num, 2, '0', STR_PAD_LEFT);
    $memberNo = 'G7-' . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    $qrTok = 'G7M-' . $gymId . '-' . $num . '-' . strtoupper(substr(md5($email), 0, 8));

    $pdo->prepare("
        INSERT INTO `users` (`name`, `email`, `password_hash`, `phone`, `status`, `created_at`)
        VALUES (:n, :e, :p, :ph, 'active', NOW())
    ")->execute([':n' => "{$fn} {$ln}", ':e' => $email, ':p' => $memberPass, ':ph' => $phone]);
    $uId = (int) $pdo->lastInsertId();

    $pdo->prepare("
        INSERT INTO `gym_users` (`gym_id`, `branch_id`, `user_id`, `role`, `is_active`, `created_at`)
        VALUES (:g, :b, :u, 'member', 1, NOW())
    ")->execute([':g' => $gymId, ':b' => $brId, ':u' => $uId]);

    $pdo->prepare("
        INSERT INTO `members` (`gym_id`, `branch_id`, `user_id`, `member_number`, `qr_token`, `first_name`, `last_name`, `phone`, `email`, `gender`, `is_archived`, `created_at`)
        VALUES (:g, :b, :u, :mno, :qr, :fn, :ln, :ph, :em, :gen, 0, NOW())
    ")->execute([
        ':g' => $gymId, ':b' => $brId, ':u' => $uId, ':mno' => $memberNo, ':qr' => $qrTok,
        ':fn' => $fn, ':ln' => $ln, ':ph' => $phone, ':em' => $email, ':gen' => $gender,
    ]);
    $memberId = (int) $pdo->lastInsertId();

    $plan = $plansSpec[$planIdx];
    $pId = $planIds[$planIdx]['id'];
    $pName = $planIds[$planIdx]['name'];
    $pPrice = $planIds[$planIdx]['price'];
    $startDate = date('Y-m-d', strtotime($startMod));
    $expDate = date('Y-m-d', strtotime($expMod));
    $msStatus = strtotime($expDate) < strtotime('today') ? 'expired' : 'active';

    $pdo->prepare("
        INSERT INTO `memberships` (`gym_id`, `branch_id`, `member_id`, `plan_id`, `plan_name_snapshot`, `start_date`, `expiry_date`, `original_price`, `discount_amount`, `agreed_price`, `status`, `created_at`)
        VALUES (:g, :b, :m, :pid, :pname, :sd, :ed, :op, 0.00, :ap, :st, NOW())
    ")->execute([
        ':g' => $gymId, ':b' => $brId, ':m' => $memberId, ':pid' => $pId, ':pname' => $pName,
        ':sd' => $startDate, ':ed' => $expDate, ':op' => $pPrice, ':ap' => $pPrice, ':st' => $msStatus,
    ]);
    $msId = (int) $pdo->lastInsertId();

    $recNo = 'REC-' . date('Y') . '-' . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    $pdo->prepare("
        INSERT INTO `payments` (`gym_id`, `branch_id`, `membership_id`, `member_id`, `user_id`, `receipt_number`, `amount`, `payment_method`, `payment_date`, `status`, `created_at`)
        VALUES (:g, :b, :ms, :m, :u, :rec, :amt, :pm, CURDATE(), 'paid', NOW())
    ")->execute([
        ':g' => $gymId, ':b' => $brId, ':ms' => $msId, ':m' => $memberId, ':u' => $ownerId,
        ':rec' => $recNo, ':amt' => $paidAmt, ':pm' => $payMethod,
    ]);

    // Assign to trainer
    $tUid = $trainerIds[$idx % count($trainerIds)];
    $pdo->prepare("
        INSERT INTO `trainer_member_assignments` (`gym_id`, `trainer_user_id`, `member_id`, `status`, `assigned_by_user_id`, `assigned_at`, `created_at`)
        VALUES (:g, :t, :m, 'active', :o, NOW(), NOW())
    ")->execute([':g' => $gymId, ':t' => $tUid, ':m' => $memberId, ':o' => $ownerId]);

    if ($checkedIn) {
        $isOut = ($idx % 2 === 0);
        $pdo->prepare("
            INSERT INTO `member_attendances` (`gym_id`, `branch_id`, `member_id`, `check_in_date`, `check_in_time`, `check_out_time`, `method`, `status`, `recorded_by_user_id`)
            VALUES (:g, :b, :m, CURDATE(), NOW(), " . ($isOut ? 'NOW()' : 'NULL') . ", :meth, :st, :u)
        ")->execute([
            ':g' => $gymId, ':b' => $brId, ':m' => $memberId,
            ':meth' => ($idx % 3 === 0 ? 'qr' : 'manual'),
            ':st' => ($isOut ? 'checked_out' : 'checked_in'),
            ':u' => $tUid,
        ]);
    }
}

echo "Seeded: 1 Gym (G7 Fitness Gym), 2 Branches, 1 Owner, 3 Trainers (2 with Member Add), 10 Members.\n";
