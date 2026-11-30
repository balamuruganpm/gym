<?php

declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php';

use App\Services\Config;
use App\Services\Database;

Config::load(__DIR__ . '/../..');

echo "🌱 Running Comprehensive Demo Seeder for A2D Gym (Gym ID 6)...\n";

$pdo = Database::getConnection();

// 1. Verify Gym 6
$stmt = $pdo->prepare("SELECT * FROM `gyms` WHERE `id` = 6 LIMIT 1");
$stmt->execute();
$gym = $stmt->fetch();

if (!$gym) {
    echo "  [FAIL] Gym ID 6 does not exist!\n";
    exit(1);
}

$gymId = 6;
echo "  [OK] Target Gym: {$gym['name']} (ID: {$gymId})\n";

// 2. Verify or Update Owner Account
$ownerEmail = 'root@gmail.com';
$stmt = $pdo->prepare("SELECT * FROM `users` WHERE `email` = :email LIMIT 1");
$stmt->execute([':email' => $ownerEmail]);
$owner = $stmt->fetch();

if ($owner) {
    $ownerId = (int) $owner['id'];
    echo "  [OK] Found Owner: {$owner['name']} ({$ownerEmail}, ID: {$ownerId})\n";
} else {
    $pwd = password_hash('123456', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT INTO `users` (`name`, `email`, `password_hash`, `phone`, `status`, `created_at`)
        VALUES ('Bala Owner', :email, :pwd, '9677804820', 'active', NOW())
    ");
    $stmt->execute([':email' => $ownerEmail, ':pwd' => $pwd]);
    $ownerId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare("
        INSERT INTO `gym_users` (`gym_id`, `user_id`, `role`, `is_active`, `created_at`)
        VALUES (:gym_id, :user_id, 'owner', 1, NOW())
    ");
    $stmt->execute([':gym_id' => $gymId, ':user_id' => $ownerId]);
    echo "  [OK] Provisioned Owner: {$ownerEmail}\n";
}

// 3. Seed Staff User
$staffEmail = 'staff@a2dgym.test';
$stmt = $pdo->prepare("SELECT id FROM `users` WHERE `email` = :email LIMIT 1");
$stmt->execute([':email' => $staffEmail]);
$staffId = $stmt->fetchColumn();

if (!$staffId) {
    $pwd = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT INTO `users` (`name`, `email`, `password_hash`, `phone`, `status`, `created_at`)
        VALUES ('Vignesh Frontdesk', :email, :pwd, '+91 98400 11223', 'active', NOW())
    ");
    $stmt->execute([':email' => $staffEmail, ':pwd' => $pwd]);
    $staffId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare("
        INSERT INTO `gym_users` (`gym_id`, `user_id`, `role`, `is_active`, `created_at`)
        VALUES (:gym_id, :user_id, 'staff', 1, NOW())
    ");
    $stmt->execute([':gym_id' => $gymId, ':user_id' => $staffId]);
    echo "  [OK] Created Staff: {$staffEmail} (password: password123)\n";
} else {
    $staffId = (int) $staffId;
    echo "  [INFO] Staff {$staffEmail} already exists (ID: {$staffId})\n";
}

// 4. Seed Trainer User
$trainerEmail = 'trainer@a2dgym.test';
$stmt = $pdo->prepare("SELECT id FROM `users` WHERE `email` = :email LIMIT 1");
$stmt->execute([':email' => $trainerEmail]);
$trainerId = $stmt->fetchColumn();

if (!$trainerId) {
    $pwd = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT INTO `users` (`name`, `email`, `password_hash`, `phone`, `status`, `created_at`)
        VALUES ('Coach Surya (Master Trainer)', :email, :pwd, '+91 98401 23456', 'active', NOW())
    ");
    $stmt->execute([':email' => $trainerEmail, ':pwd' => $pwd]);
    $trainerId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare("
        INSERT INTO `gym_users` (`gym_id`, `user_id`, `role`, `is_active`, `created_at`)
        VALUES (:gym_id, :user_id, 'trainer', 1, NOW())
    ");
    $stmt->execute([':gym_id' => $gymId, ':user_id' => $trainerId]);
    echo "  [OK] Created Trainer: {$trainerEmail} (password: password123)\n";
} else {
    $trainerId = (int) $trainerId;
    echo "  [INFO] Trainer {$trainerEmail} already exists (ID: {$trainerId})\n";
}

// 5. Seed Member Portal User
$memberUserEmail = 'member@a2dgym.test';
$stmt = $pdo->prepare("SELECT id FROM `users` WHERE `email` = :email LIMIT 1");
$stmt->execute([':email' => $memberUserEmail]);
$memberUserId = $stmt->fetchColumn();

if (!$memberUserId) {
    $pwd = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT INTO `users` (`name`, `email`, `password_hash`, `phone`, `status`, `created_at`)
        VALUES ('Rohan Varma', :email, :pwd, '+91 98402 34567', 'active', NOW())
    ");
    $stmt->execute([':email' => $memberUserEmail, ':pwd' => $pwd]);
    $memberUserId = (int) $pdo->lastInsertId();

    $stmt = $pdo->prepare("
        INSERT INTO `gym_users` (`gym_id`, `user_id`, `role`, `is_active`, `created_at`)
        VALUES (:gym_id, :user_id, 'member', 1, NOW())
    ");
    $stmt->execute([':gym_id' => $gymId, ':user_id' => $memberUserId]);
    echo "  [OK] Created Portal Member: {$memberUserEmail} (password: password123)\n";
} else {
    $memberUserId = (int) $memberUserId;
    echo "  [INFO] Portal Member {$memberUserEmail} already exists (ID: {$memberUserId})\n";
}

// 6. Seed Trainer Availability Slots
$stmt = $pdo->prepare("SELECT count(*) as c FROM `trainer_availabilities` WHERE `gym_id` = :gym_id AND `trainer_user_id` = :trainer_id");
$stmt->execute([':gym_id' => $gymId, ':trainer_id' => $trainerId]);
if ((int) $stmt->fetchColumn() === 0) {
    $availSlots = [
        ['day' => 1, 'start' => '06:00:00', 'end' => '11:00:00', 'note' => 'Monday Morning Strength & Conditioning'],
        ['day' => 1, 'start' => '17:00:00', 'end' => '21:00:00', 'note' => 'Monday Evening Personal Training'],
        ['day' => 3, 'start' => '06:00:00', 'end' => '11:00:00', 'note' => 'Wednesday Morning Hypertrophy'],
        ['day' => 3, 'start' => '17:00:00', 'end' => '21:00:00', 'note' => 'Wednesday Evening Cardio & Core'],
        ['day' => 5, 'start' => '06:00:00', 'end' => '11:00:00', 'note' => 'Friday Morning Powerlifting'],
        ['day' => 6, 'start' => '07:00:00', 'end' => '12:00:00', 'note' => 'Saturday Weekend Special Clinics'],
    ];

    $stmtInsAvail = $pdo->prepare("
        INSERT INTO `trainer_availabilities` 
            (`gym_id`, `trainer_user_id`, `type`, `day_of_week`, `start_time`, `end_time`, `is_available`, `slot_duration_minutes`, `notes`, `created_at`)
        VALUES 
            (:gym_id, :trainer_id, 'recurring', :day, :start, :end, 1, 60, :note, NOW())
    ");

    foreach ($availSlots as $slot) {
        $stmtInsAvail->execute([
            ':gym_id' => $gymId,
            ':trainer_id' => $trainerId,
            ':day' => $slot['day'],
            ':start' => $slot['start'],
            ':end' => $slot['end'],
            ':note' => $slot['note'],
        ]);
    }
    echo "  [OK] Seeded 6 recurring trainer availability slots for Coach Surya.\n";
}

// 7. Verify / Seed Membership Plans for Gym 6
$plansData = [
    ['name' => '1 Month Basic', 'type' => 'months', 'val' => 1, 'price' => 1500.00, 'desc' => 'Standard floor gym access, cardio machines & free weights.'],
    ['name' => '3 Months Pro', 'type' => 'months', 'val' => 3, 'price' => 3800.00, 'desc' => 'Quarterly membership including steam bath & locker access.'],
    ['name' => '6 Months Premium', 'type' => 'months', 'val' => 6, 'price' => 6800.00, 'desc' => 'Half-yearly plan with complimentary dietary assessment & fitness tracking.'],
    ['name' => '1 Year Elite', 'type' => 'months', 'val' => 12, 'price' => 12000.00, 'desc' => 'Annual VIP membership including unlimited floor training & guest passes.'],
];

$planIds = [];
foreach ($plansData as $pd) {
    $stmt = $pdo->prepare("SELECT id FROM `membership_plans` WHERE `gym_id` = :gym_id AND `name` = :name LIMIT 1");
    $stmt->execute([':gym_id' => $gymId, ':name' => $pd['name']]);
    $pid = $stmt->fetchColumn();

    if (!$pid) {
        $stmtIns = $pdo->prepare("
            INSERT INTO `membership_plans` (`gym_id`, `name`, `duration_type`, `duration_value`, `price`, `description`, `is_active`, `created_at`)
            VALUES (:gym_id, :name, :type, :val, :price, :desc, 1, NOW())
        ");
        $stmtIns->execute([
            ':gym_id' => $gymId,
            ':name' => $pd['name'],
            ':type' => $pd['type'],
            ':val' => $pd['val'],
            ':price' => $pd['price'],
            ':desc' => $pd['desc'],
        ]);
        $pid = (int) $pdo->lastInsertId();
    }
    $planIds[$pd['name']] = (int) $pid;
}
echo "  [OK] Verified membership plans for A2D Gym.\n";

// 8. Seed 16 Rich Member Records with Memberships & Payments
$membersDataset = [
    // 1. Linked Portal Member
    [
        'number' => 'A2D-2026-0001',
        'first' => 'Rohan',
        'last' => 'Varma',
        'phone' => '9840234567',
        'email' => 'member@a2dgym.test',
        'gender' => 'male',
        'user_id' => $memberUserId,
        'plan' => '3 Months Pro',
        'start_offset' => '-30 days',
        'expiry_offset' => '+60 days',
        'price' => 3800.00,
        'paid' => 3800.00,
        'method' => 'upi',
        'status' => 'active',
        'notes' => 'Dedicated morning trainee, focus on functional hypertrophy.',
        'assign_trainer' => true,
        'has_progress' => true,
    ],
    // 2. Active Member (1 Year Elite, Full Payment)
    [
        'number' => 'A2D-2026-0002',
        'first' => 'Aishwarya',
        'last' => 'Natarajan',
        'phone' => '9840345678',
        'email' => 'aishwarya.nat@example.com',
        'gender' => 'female',
        'user_id' => null,
        'plan' => '1 Year Elite',
        'start_offset' => '-60 days',
        'expiry_offset' => '+305 days',
        'price' => 12000.00,
        'paid' => 12000.00,
        'method' => 'card',
        'status' => 'active',
        'notes' => 'Crossfit enthusiast and marathon runner.',
        'assign_trainer' => true,
        'has_progress' => true,
    ],
    // 3. Member Expiring in 2 Days (Triggers 7-day Warning & WhatsApp CTA)
    [
        'number' => 'A2D-2026-0003',
        'first' => 'Dinesh',
        'last' => 'Karthikeyan',
        'phone' => '9840456789',
        'email' => 'dinesh.k@example.com',
        'gender' => 'male',
        'user_id' => null,
        'plan' => '1 Month Basic',
        'start_offset' => '-28 days',
        'expiry_offset' => '+2 days',
        'price' => 1500.00,
        'paid' => 1500.00,
        'method' => 'cash',
        'status' => 'active',
        'notes' => 'Interested in upgrading to 3 Months Pro on renewal.',
        'assign_trainer' => false,
        'has_progress' => false,
    ],
    // 4. Member Expiring in 5 Days (Triggers 7-day Warning)
    [
        'number' => 'A2D-2026-0004',
        'first' => 'Kavitha',
        'last' => 'Ramesh',
        'phone' => '9840567890',
        'email' => 'kavitha.ramesh@example.com',
        'gender' => 'female',
        'user_id' => null,
        'plan' => '3 Months Pro',
        'start_offset' => '-85 days',
        'expiry_offset' => '+5 days',
        'price' => 3800.00,
        'paid' => 3800.00,
        'method' => 'upi',
        'status' => 'active',
        'notes' => 'Prefers evening strength workouts.',
        'assign_trainer' => false,
        'has_progress' => false,
    ],
    // 5. Member with Outstanding Dues (Partial Payment: Paid 2000 of 6800 -> 4800 Due)
    [
        'number' => 'A2D-2026-0005',
        'first' => 'Siddharth',
        'last' => 'Menon',
        'phone' => '9840678901',
        'email' => 'sid.menon@example.com',
        'gender' => 'male',
        'user_id' => null,
        'plan' => '6 Months Premium',
        'start_offset' => '-15 days',
        'expiry_offset' => '+165 days',
        'price' => 6800.00,
        'paid' => 2000.00, // Remaining due 4800.00
        'method' => 'upi',
        'status' => 'active',
        'notes' => 'Balance ₹4,800 promised next Monday via bank transfer.',
        'assign_trainer' => true,
        'has_progress' => false,
    ],
    // 6. Member with Outstanding Dues (Partial Payment: Paid 1800 of 3800 -> 2000 Due)
    [
        'number' => 'A2D-2026-0006',
        'first' => 'Pooja',
        'last' => 'Sundaram',
        'phone' => '9840789012',
        'email' => 'pooja.s@example.com',
        'gender' => 'female',
        'user_id' => null,
        'plan' => '3 Months Pro',
        'start_offset' => '-10 days',
        'expiry_offset' => '+80 days',
        'price' => 3800.00,
        'paid' => 1800.00, // Remaining due 2000.00
        'method' => 'cash',
        'status' => 'active',
        'notes' => 'College student, paying installments.',
        'assign_trainer' => false,
        'has_progress' => false,
    ],
    // 7. Expired Member (Expired 8 days ago)
    [
        'number' => 'A2D-2026-0007',
        'first' => 'Manoj',
        'last' => 'Prabhakar',
        'phone' => '9840890123',
        'email' => 'manoj.p@example.com',
        'gender' => 'male',
        'user_id' => null,
        'plan' => '1 Month Basic',
        'start_offset' => '-38 days',
        'expiry_offset' => '-8 days',
        'price' => 1500.00,
        'paid' => 1500.00,
        'method' => 'cash',
        'status' => 'expired',
        'notes' => 'Followed up on WhatsApp, requested callback.',
        'assign_trainer' => false,
        'has_progress' => false,
    ],
    // 8. Expired Member (Expired 25 days ago)
    [
        'number' => 'A2D-2026-0008',
        'first' => 'Divya',
        'last' => 'Bharathi',
        'phone' => '9840901234',
        'email' => 'divya.b@example.com',
        'gender' => 'female',
        'user_id' => null,
        'plan' => '3 Months Pro',
        'start_offset' => '-115 days',
        'expiry_offset' => '-25 days',
        'price' => 3800.00,
        'paid' => 3800.00,
        'method' => 'bank_transfer',
        'status' => 'expired',
        'notes' => 'Relocated temporarily for work.',
        'assign_trainer' => false,
        'has_progress' => false,
    ],
    // 9. Today New Enrolment (Paid today -> Collections Today metric!)
    [
        'number' => 'A2D-2026-0009',
        'first' => 'Harish',
        'last' => 'Balaji',
        'phone' => '9840012345',
        'email' => 'harish.balaji@example.com',
        'gender' => 'male',
        'user_id' => null,
        'plan' => '3 Months Pro',
        'start_offset' => 'today',
        'expiry_offset' => '+90 days',
        'price' => 3800.00,
        'paid' => 3800.00,
        'method' => 'upi',
        'status' => 'active',
        'notes' => 'Joined today after demo session.',
        'assign_trainer' => true,
        'has_progress' => false,
    ],
    // 10. Today Renewal (Paid today -> Collections Today metric!)
    [
        'number' => 'A2D-2026-0010',
        'first' => 'Meera',
        'last' => 'Krishnan',
        'phone' => '9840123450',
        'email' => 'meera.k@example.com',
        'gender' => 'female',
        'user_id' => null,
        'plan' => '1 Month Basic',
        'start_offset' => 'today',
        'expiry_offset' => '+30 days',
        'price' => 1500.00,
        'paid' => 1500.00,
        'method' => 'cash',
        'status' => 'active',
        'notes' => 'Renewed at desk this morning.',
        'assign_trainer' => false,
        'has_progress' => false,
    ],
    // 11. Active Member 6 Months
    [
        'number' => 'A2D-2026-0011',
        'first' => 'Venkatesh',
        'last' => 'Iyer',
        'phone' => '9840234501',
        'email' => 'venkatesh.iyer@example.com',
        'gender' => 'male',
        'user_id' => null,
        'plan' => '6 Months Premium',
        'start_offset' => '-45 days',
        'expiry_offset' => '+135 days',
        'price' => 6800.00,
        'paid' => 6800.00,
        'method' => 'bank_transfer',
        'status' => 'active',
        'notes' => 'Consistent attendance, 5x per week.',
        'assign_trainer' => false,
        'has_progress' => false,
    ],
    // 12. Active Member 1 Year Elite
    [
        'number' => 'A2D-2026-0012',
        'first' => 'Anand',
        'last' => 'Srinivasan',
        'phone' => '9840345612',
        'email' => 'anand.srini@example.com',
        'gender' => 'male',
        'user_id' => null,
        'plan' => '1 Year Elite',
        'start_offset' => '-120 days',
        'expiry_offset' => '+245 days',
        'price' => 12000.00,
        'paid' => 12000.00,
        'method' => 'card',
        'status' => 'active',
        'notes' => 'Annual package with nutrition consulting.',
        'assign_trainer' => true,
        'has_progress' => true,
    ],
    // 13. Active Member (Expiring in 20 days)
    [
        'number' => 'A2D-2026-0013',
        'first' => 'Revathi',
        'last' => 'Chandran',
        'phone' => '9840456723',
        'email' => 'revathi.c@example.com',
        'gender' => 'female',
        'user_id' => null,
        'plan' => '3 Months Pro',
        'start_offset' => '-70 days',
        'expiry_offset' => '+20 days',
        'price' => 3800.00,
        'paid' => 3800.00,
        'method' => 'upi',
        'status' => 'active',
        'notes' => 'Pre-booked annual renewal on expiry.',
        'assign_trainer' => false,
        'has_progress' => false,
    ],
    // 14. Active Member 1 Month
    [
        'number' => 'A2D-2026-0014',
        'first' => 'Gautam',
        'last' => 'Rajesh',
        'phone' => '9840567834',
        'email' => 'gautam.r@example.com',
        'gender' => 'male',
        'user_id' => null,
        'plan' => '1 Month Basic',
        'start_offset' => '-12 days',
        'expiry_offset' => '+18 days',
        'price' => 1500.00,
        'paid' => 1500.00,
        'method' => 'cash',
        'status' => 'active',
        'notes' => 'Focusing on weight loss & cardio.',
        'assign_trainer' => false,
        'has_progress' => false,
    ],
    // 15. Active Member 3 Months
    [
        'number' => 'A2D-2026-0015',
        'first' => 'Swetha',
        'last' => 'Manikandan',
        'phone' => '9840678945',
        'email' => 'swetha.m@example.com',
        'gender' => 'female',
        'user_id' => null,
        'plan' => '3 Months Pro',
        'start_offset' => '-40 days',
        'expiry_offset' => '+50 days',
        'price' => 3800.00,
        'paid' => 3800.00,
        'method' => 'upi',
        'status' => 'active',
        'notes' => 'Zumba and functional fitness fan.',
        'assign_trainer' => false,
        'has_progress' => false,
    ],
    // 16. Active Member with Partial Dues (Paid 5000 of 12000 -> 7000 Due)
    [
        'number' => 'A2D-2026-0016',
        'first' => 'Kishore',
        'last' => 'Kumar',
        'phone' => '9840789056',
        'email' => 'kishore.k@example.com',
        'gender' => 'male',
        'user_id' => null,
        'plan' => '1 Year Elite',
        'start_offset' => '-10 days',
        'expiry_offset' => '+355 days',
        'price' => 12000.00,
        'paid' => 5000.00, // Remaining due 7000.00
        'method' => 'bank_transfer',
        'status' => 'active',
        'notes' => 'Corporate employee, 2-part corporate fee scheme.',
        'assign_trainer' => true,
        'has_progress' => false,
    ],
];

$recCounter = 101;
$portalMemberDbId = null;

foreach ($membersDataset as $m) {
    $stmt = $pdo->prepare("SELECT id FROM `members` WHERE `gym_id` = :gym_id AND `member_number` = :num LIMIT 1");
    $stmt->execute([':gym_id' => $gymId, ':num' => $m['number']]);
    $memberDbId = $stmt->fetchColumn();

    $startDate = $m['start_offset'] === 'today' ? date('Y-m-d') : date('Y-m-d', strtotime($m['start_offset']));
    $expiryDate = $m['expiry_offset'] === 'today' ? date('Y-m-d') : date('Y-m-d', strtotime($m['expiry_offset']));

    if (!$memberDbId) {
        $stmtIns = $pdo->prepare("
            INSERT INTO `members` 
                (`gym_id`, `user_id`, `member_number`, `first_name`, `last_name`, `phone`, `email`, `gender`, `notes`, `is_archived`, `created_at`)
            VALUES 
                (:gym_id, :user_id, :num, :first, :last, :phone, :email, :gender, :notes, 0, :created_at)
        ");
        $stmtIns->execute([
            ':gym_id' => $gymId,
            ':user_id' => $m['user_id'],
            ':num' => $m['number'],
            ':first' => $m['first'],
            ':last' => $m['last'],
            ':phone' => $m['phone'],
            ':email' => $m['email'],
            ':gender' => $m['gender'],
            ':notes' => $m['notes'],
            ':created_at' => $startDate . ' 08:30:00',
        ]);
        $memberDbId = (int) $pdo->lastInsertId();

        // Membership assignment
        $planId = $planIds[$m['plan']] ?? null;
        $stmtMem = $pdo->prepare("
            INSERT INTO `memberships` 
                (`gym_id`, `member_id`, `plan_id`, `plan_name_snapshot`, `start_date`, `expiry_date`, `original_price`, `discount_amount`, `agreed_price`, `status`, `created_at`)
            VALUES 
                (:gym_id, :member_id, :plan_id, :plan_name, :start_date, :expiry_date, :orig_price, 0.00, :agreed_price, :status, :created_at)
        ");
        $stmtMem->execute([
            ':gym_id' => $gymId,
            ':member_id' => $memberDbId,
            ':plan_id' => $planId,
            ':plan_name' => $m['plan'],
            ':start_date' => $startDate,
            ':expiry_date' => $expiryDate,
            ':orig_price' => $m['price'],
            ':agreed_price' => $m['price'],
            ':status' => $m['status'],
            ':created_at' => $startDate . ' 08:35:00',
        ]);
        $membershipId = (int) $pdo->lastInsertId();

        // Payment record
        if ($m['paid'] > 0) {
            $stmtCheckPay = $pdo->prepare("SELECT id FROM `payments` WHERE `gym_id` = :gym_id AND `membership_id` = :mid LIMIT 1");
            $stmtCheckPay->execute([':gym_id' => $gymId, ':mid' => $membershipId]);
            if (!$stmtCheckPay->fetchColumn()) {
                $recNum = sprintf('REC-%s-%05d', date('Y'), rand(10000, 99999));
                $stmtPay = $pdo->prepare("
                    INSERT INTO `payments` 
                        (`gym_id`, `membership_id`, `member_id`, `user_id`, `receipt_number`, `amount`, `payment_method`, `payment_date`, `reference_number`, `notes`, `status`, `created_at`)
                    VALUES 
                        (:gym_id, :membership_id, :member_id, :user_id, :rec, :amount, :method, :pay_date, :ref, :notes, 'paid', :created_at)
                ");
                $refNumber = $m['method'] === 'upi' ? 'UPI' . rand(10000000, 99999999) : ($m['method'] === 'card' ? 'TXN' . rand(10000000, 99999999) : null);
                $stmtPay->execute([
                    ':gym_id' => $gymId,
                    ':membership_id' => $membershipId,
                    ':member_id' => $memberDbId,
                    ':user_id' => $ownerId,
                    ':rec' => $recNum,
                    ':amount' => $m['paid'],
                    ':method' => $m['method'],
                    ':pay_date' => $startDate,
                    ':ref' => $refNumber,
                    ':notes' => 'Enrolment fee payment',
                    ':created_at' => $startDate . ' 08:40:00',
                ]);
            }
        }

        // Trainer Assignment
        if ($m['assign_trainer']) {
            $stmtCheckAssign = $pdo->prepare("SELECT id FROM `trainer_member_assignments` WHERE `gym_id` = :gym_id AND `member_id` = :mid AND `status` = 'active' LIMIT 1");
            $stmtCheckAssign->execute([':gym_id' => $gymId, ':mid' => $memberDbId]);
            if (!$stmtCheckAssign->fetchColumn()) {
                $stmtAssign = $pdo->prepare("
                    INSERT INTO `trainer_member_assignments` 
                        (`gym_id`, `trainer_user_id`, `member_id`, `status`, `assigned_by_user_id`, `notes`, `assigned_at`, `created_at`)
                    VALUES 
                        (:gym_id, :trainer_id, :member_id, 'active', :owner_id, 'Assigned by management upon enrolment', :assigned_at, NOW())
                ");
                $stmtAssign->execute([
                    ':gym_id' => $gymId,
                    ':trainer_id' => $trainerId,
                    ':member_id' => $memberDbId,
                    ':owner_id' => $ownerId,
                    ':assigned_at' => $startDate . ' 09:00:00',
                ]);
            }
        }

        // Trainee Progress Record
        if ($m['has_progress']) {
            $stmtCheckProg = $pdo->prepare("SELECT id FROM `training_progress_records` WHERE `gym_id` = :gym_id AND `member_id` = :mid LIMIT 1");
            $stmtCheckProg->execute([':gym_id' => $gymId, ':mid' => $memberDbId]);
            if (!$stmtCheckProg->fetchColumn()) {
                $stmtProg = $pdo->prepare("
                    INSERT INTO `training_progress_records`
                        (`gym_id`, `trainer_user_id`, `member_id`, `record_date`, `weight_kg`, `body_fat_percentage`, `workout_summary`, `trainer_feedback`, `created_at`)
                    VALUES
                        (:gym_id, :trainer_id, :member_id, :rec_date, :weight, :fat, :summary, :feedback, NOW())
                ");
                $stmtProg->execute([
                    ':gym_id' => $gymId,
                    ':trainer_id' => $trainerId,
                    ':member_id' => $memberDbId,
                    ':rec_date' => date('Y-m-d', strtotime('-5 days')),
                    ':weight' => 74.5,
                    ':fat' => 16.2,
                    ':summary' => "Bench Press 4x8 (60kg), Incline Dumbbell Press 3x10 (22kg each), Cable Flyes 3x12, Tricep Rope Pushdowns 4x12.",
                    ':feedback' => "Solid form on presses. Recommend increasing protein intake by 20g and staying well hydrated during sessions.",
                ]);
            }
        }

        echo "  [OK] Seeded Member: {$m['first']} {$m['last']} (#{$m['number']})\n";
    }

    if ($m['user_id'] === $memberUserId) {
        $portalMemberDbId = (int) $memberDbId;
    }
}

// 9. Seed Training Sessions for Portal Member (Rohan Varma) & Coach Surya
if ($portalMemberDbId) {
    $stmt = $pdo->prepare("SELECT count(*) as c FROM `training_sessions` WHERE `gym_id` = :gym_id AND `member_id` = :member_id");
    $stmt->execute([':gym_id' => $gymId, ':member_id' => $portalMemberDbId]);
    if ((int) $stmt->fetchColumn() === 0) {
        $stmtSess = $pdo->prepare("
            INSERT INTO `training_sessions` 
                (`gym_id`, `trainer_user_id`, `member_id`, `session_date`, `start_time`, `end_time`, `status`, `session_notes`, `created_by_user_id`, `created_at`)
            VALUES 
                (:gym_id, :trainer_id, :member_id, :sess_date, :start, :end, :status, :notes, :owner_id, NOW())
        ");

        // Tomorrow's session
        $stmtSess->execute([
            ':gym_id' => $gymId,
            ':trainer_id' => $trainerId,
            ':member_id' => $portalMemberDbId,
            ':sess_date' => date('Y-m-d', strtotime('+1 day')),
            ':start' => '07:00:00',
            ':end' => '08:00:00',
            ':status' => 'scheduled',
            ':notes' => 'Upper Body Power & Core Stabilization',
            ':owner_id' => $ownerId,
        ]);

        // Next week session
        $stmtSess->execute([
            ':gym_id' => $gymId,
            ':trainer_id' => $trainerId,
            ':member_id' => $portalMemberDbId,
            ':sess_date' => date('Y-m-d', strtotime('+4 days')),
            ':start' => '07:00:00',
            ':end' => '08:00:00',
            ':status' => 'scheduled',
            ':notes' => 'Squats, Deadlifts & Posterior Chain',
            ':owner_id' => $ownerId,
        ]);
        echo "  [OK] Scheduled 2 upcoming training sessions for Rohan Varma with Coach Surya.\n";
    }

    // 10. Seed Offline Payment Request for Rohan Varma (Testing Phase D flow)
    $stmt = $pdo->prepare("SELECT count(*) as c FROM `member_payment_requests` WHERE `gym_id` = :gym_id AND `member_id` = :member_id");
    $stmt->execute([':gym_id' => $gymId, ':member_id' => $portalMemberDbId]);
    if ((int) $stmt->fetchColumn() === 0) {
        // Find membership
        $memRow = Database::fetchOne("SELECT id FROM `memberships` WHERE `gym_id` = :gym_id AND `member_id` = :member_id LIMIT 1", [
            ':gym_id' => $gymId,
            ':member_id' => $portalMemberDbId,
        ]);
        if ($memRow) {
            $stmtReq = $pdo->prepare("
                INSERT INTO `member_payment_requests`
                    (`gym_id`, `member_id`, `membership_id`, `amount`, `payment_method`, `payment_date`, `reference_number`, `notes`, `status`, `created_at`)
                VALUES
                    (:gym_id, :member_id, :membership_id, :amount, 'upi', :pdate, :ref, :notes, 'pending', NOW())
            ");
            $stmtReq->execute([
                ':gym_id' => $gymId,
                ':member_id' => $portalMemberDbId,
                ':membership_id' => $memRow['id'],
                ':amount' => 1500.00,
                ':pdate' => date('Y-m-d'),
                ':ref' => 'UPI' . rand(10000000, 99999999),
                ':notes' => 'Pre-payment submitted via Google Pay for upcoming extension.',
            ]);
            echo "  [OK] Created sample offline payment request for owner approval queue.\n";
        }
    }
}

// 11. Seed Historical Monthly Payments for Beautiful Chart.js Revenue Trend
$histStmt = $pdo->prepare("SELECT count(*) as c FROM `payments` WHERE `gym_id` = :gym_id AND `payment_date` < DATE_SUB(CURDATE(), INTERVAL 30 DAY)");
$histStmt->execute([':gym_id' => $gymId]);
if ((int) $histStmt->fetchColumn() < 5) {
    // Pick member #2
    $mem2 = Database::fetchOne("SELECT id FROM `members` WHERE `gym_id` = :gym_id AND `member_number` = 'A2D-2026-0002'", [':gym_id' => $gymId]);
    $mem2Id = (int) ($mem2['id'] ?? 1);
    $memRow = Database::fetchOne("SELECT id FROM `memberships` WHERE `gym_id` = :gym_id AND `member_id` = :mid LIMIT 1", [':gym_id' => $gymId, ':mid' => $mem2Id]);
    $membership2Id = (int) ($memRow['id'] ?? 1);

    $monthlyDist = [
        ['-5 months', 22000.00, 'cash', 'May Revenue intake'],
        ['-4 months', 27500.00, 'upi', 'June Revenue intake'],
        ['-3 months', 31200.00, 'card', 'July Mid-year promotion'],
        ['-2 months', 34800.00, 'bank_transfer', 'August Revenue intake'],
        ['-1 month', 38600.00, 'upi', 'September Revenue intake'],
    ];

    $stmtHist = $pdo->prepare("
        INSERT INTO `payments` 
            (`gym_id`, `membership_id`, `member_id`, `user_id`, `receipt_number`, `amount`, `payment_method`, `payment_date`, `status`, `created_at`)
        VALUES 
            (:gym_id, :mem_id, :member_id, :user_id, :receipt, :amount, :method, :pay_date, 'paid', :created_at)
    ");

    $hCount = 200;
    foreach ($monthlyDist as [$mOffset, $amt, $method, $note]) {
        $hDate = date('Y-m-15', strtotime($mOffset));
        $rNum = sprintf('REC-%s-%05d', date('Y', strtotime($mOffset)), $hCount++);
        $stmtHist->execute([
            ':gym_id' => $gymId,
            ':mem_id' => $membership2Id,
            ':member_id' => $mem2Id,
            ':user_id' => $ownerId,
            ':receipt' => $rNum,
            ':amount' => $amt,
            ':method' => $method,
            ':pay_date' => $hDate,
            ':created_at' => $hDate . ' 10:00:00',
        ]);
    }
    echo "  [OK] Seeded 5-month historical revenue payments for Chart.js trend.\n";
}

// 12. Seed Gym Settings
$settings = [
    'expiry_warning_days' => '7',
    'currency_symbol' => '₹',
    'currency_code' => 'INR',
    'whatsapp_reminder_template' => "Hi {name}, your membership at A2D gym expires on {expiry_date}. Please renew to maintain your workout streak!",
];

foreach ($settings as $k => $v) {
    $stmt = $pdo->prepare("
        INSERT INTO `gym_settings` (`gym_id`, `setting_key`, `setting_value`, `created_at`)
        VALUES (:gym_id, :k, :v, NOW())
        ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`)
    ");
    $stmt->execute([':gym_id' => $gymId, ':k' => $k, ':v' => $v]);
}
echo "  [OK] Seeded/Verified gym settings for A2D gym.\n";

echo "\n🎉 A2D Gym (Gym ID 6) Demo Seeding Completed Successfully!\n";
