<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AttendanceService;
use App\Services\BranchService;
use App\Services\Database;
use App\Services\MembershipService;
use App\Services\Money;
use App\Services\PlanEntitlement;
use App\Services\TenantContext;

class DashboardController extends Controller
{
    public function index(): string
    {
        $gymId = TenantContext::getGymId();
        $gym = current_gym() ?? ['name' => 'G7 Gym OS'];
        $ent = PlanEntitlement::forGym($gymId);
        $isAdvance = !empty($ent['is_advance']);

        $requestedBranch = isset($_GET['branch_id']) ? (int) $_GET['branch_id'] : null;
        $selectedBranchId = $isAdvance ? BranchService::resolveSelectedBranchId($gymId, $requestedBranch) : null;
        $branches = $isAdvance ? BranchService::allForGym($gymId, true) : [];

        $period = (string) ($_GET['period'] ?? 'this_month');
        if (!in_array($period, ['this_month', 'last_month', 'this_year'], true)) {
            $period = 'this_month';
        }

        // Branch scoping fragment
        $bMemberFilter = $selectedBranchId ? " AND `branch_id` = :b_id" : "";
        $bAliasFilter = $selectedBranchId ? " AND m.`branch_id` = :b_id" : "";
        $bPayFilter = $selectedBranchId ? " AND `branch_id` = :b_id" : "";
        $bParam = $selectedBranchId ? [':b_id' => $selectedBranchId] : [];

        // 1. Core KPIs
        $totalMembers = (int) Database::query(
            "SELECT COUNT(*) FROM `members` WHERE `gym_id` = :gym_id AND `is_archived` = 0{$bMemberFilter}",
            array_merge([':gym_id' => $gymId], $bParam)
        )->fetchColumn();

        $activeMembers = (int) Database::query("
            SELECT COUNT(DISTINCT m.member_id) FROM `memberships` m
            INNER JOIN `members` mem ON mem.id = m.member_id
            WHERE m.gym_id = :gym_id AND mem.is_archived = 0
              AND m.status = 'active' AND CURRENT_DATE() BETWEEN m.start_date AND m.expiry_date
              " . ($selectedBranchId ? " AND mem.branch_id = :b_id" : ""),
            array_merge([':gym_id' => $gymId], $bParam)
        )->fetchColumn();

        $expiringSoon = (int) Database::query("
            SELECT COUNT(DISTINCT m.member_id) FROM `memberships` m
            INNER JOIN `members` mem ON mem.id = m.member_id
            WHERE m.gym_id = :gym_id AND mem.is_archived = 0
              AND m.status = 'active'
              AND m.expiry_date BETWEEN CURRENT_DATE() AND DATE_ADD(CURRENT_DATE(), INTERVAL 7 DAY)
              " . ($selectedBranchId ? " AND mem.branch_id = :b_id" : ""),
            array_merge([':gym_id' => $gymId], $bParam)
        )->fetchColumn();

        $expiredMembers = (int) Database::query("
            SELECT COUNT(*) FROM `members` mem
            INNER JOIN (
                SELECT m1.member_id, m1.expiry_date
                FROM `memberships` m1
                INNER JOIN (
                    SELECT member_id, MAX(id) AS max_id
                    FROM `memberships`
                    WHERE `gym_id` = :g1 AND `status` != 'cancelled'
                    GROUP BY member_id
                ) m2 ON m1.id = m2.max_id
            ) latest ON latest.member_id = mem.id
            WHERE mem.gym_id = :g2 AND mem.is_archived = 0 AND latest.expiry_date < CURRENT_DATE()
              " . ($selectedBranchId ? " AND mem.branch_id = :b_id" : ""),
            array_merge([':g1' => $gymId, ':g2' => $gymId], $bParam)
        )->fetchColumn();

        // 2. Revenue metrics
        $todayCollections = Money::toFloat(Money::toCents((string) (Database::query(
            "SELECT COALESCE(SUM(amount), '0.00') FROM `payments` WHERE `gym_id` = :gym_id AND `payment_date` = CURRENT_DATE() AND `status` = 'paid'{$bPayFilter}",
            array_merge([':gym_id' => $gymId], $bParam)
        )->fetchColumn() ?: '0.00')));

        $monthCollections = Money::toFloat(Money::toCents((string) (Database::query(
            "SELECT COALESCE(SUM(amount), '0.00') FROM `payments` WHERE `gym_id` = :gym_id AND MONTH(`payment_date`) = MONTH(CURRENT_DATE()) AND YEAR(`payment_date`) = YEAR(CURRENT_DATE()) AND `status` = 'paid'{$bPayFilter}",
            array_merge([':gym_id' => $gymId], $bParam)
        )->fetchColumn() ?: '0.00')));

        $lastMonthCollections = Money::toFloat(Money::toCents((string) (Database::query(
            "SELECT COALESCE(SUM(amount), '0.00') FROM `payments` WHERE `gym_id` = :gym_id AND MONTH(`payment_date`) = MONTH(DATE_SUB(CURRENT_DATE(), INTERVAL 1 MONTH)) AND YEAR(`payment_date`) = YEAR(DATE_SUB(CURRENT_DATE(), INTERVAL 1 MONTH)) AND `status` = 'paid'{$bPayFilter}",
            array_merge([':gym_id' => $gymId], $bParam)
        )->fetchColumn() ?: '0.00')));

        $yearCollections = Money::toFloat(Money::toCents((string) (Database::query(
            "SELECT COALESCE(SUM(amount), '0.00') FROM `payments` WHERE `gym_id` = :gym_id AND YEAR(`payment_date`) = YEAR(CURRENT_DATE()) AND `status` = 'paid'{$bPayFilter}",
            array_merge([':gym_id' => $gymId], $bParam)
        )->fetchColumn() ?: '0.00')));

        $growthPct = $lastMonthCollections > 0
            ? round((($monthCollections - $lastMonthCollections) / $lastMonthCollections) * 100, 1)
            : ($monthCollections > 0 ? 100.0 : 0.0);

        $duesRow = Database::fetchOne("
            SELECT
                COALESCE(SUM(m.agreed_price), '0.00') AS total_agreed,
                COALESCE(SUM(p.paid_amount), '0.00') AS total_paid
            FROM `memberships` m
            LEFT JOIN (
                SELECT membership_id, SUM(amount) as paid_amount
                FROM `payments` WHERE `status` = 'paid' AND `gym_id` = :g1
                GROUP BY membership_id
            ) p ON p.membership_id = m.id
            WHERE m.gym_id = :g2 AND m.status != 'cancelled'{$bAliasFilter}
        ", array_merge([':g1' => $gymId, ':g2' => $gymId], $bParam));

        $outstandingDues = Money::toFloat(Money::maxZero(
            Money::toCents((string) ($duesRow['total_agreed'] ?? '0.00'))
            - Money::toCents((string) ($duesRow['total_paid'] ?? '0.00'))
        ));

        // 3. Today's Attendance Stats
        $todayAttendance = AttendanceService::getTodayStats($gymId, $selectedBranchId);

        // 4. Recent Payments (Latest 5)
        $recentPayments = Database::fetchAll("
            SELECT p.*, m.member_number, m.first_name, m.last_name, mem.plan_name_snapshot, b.name AS branch_name
            FROM `payments` p
            INNER JOIN `members` m ON m.id = p.member_id
            INNER JOIN `memberships` mem ON mem.id = p.membership_id
            LEFT JOIN `branches` b ON b.id = p.branch_id
            WHERE p.gym_id = :gym_id " . ($selectedBranchId ? " AND p.branch_id = :b_id" : "") . "
            ORDER BY p.id DESC
            LIMIT 5
        ", array_merge([':gym_id' => $gymId], $bParam));

        // 5. Upcoming Renewals / Expiring Soon (Top 5)
        $expiringList = MembershipService::getExpiringMembers($gymId, 7);
        if ($selectedBranchId) {
            $memberIdsInBranch = array_column(
                Database::fetchAll("SELECT `id` FROM `members` WHERE `gym_id` = :g AND `branch_id` = :b", [':g' => $gymId, ':b' => $selectedBranchId]),
                'id'
            );
            $memberIdsInBranch = array_map('intval', $memberIdsInBranch);
            $expiringList = array_values(array_filter($expiringList, fn($e) => in_array((int) $e['member_id'], $memberIdsInBranch, true)));
        }
        $expiringList = array_slice($expiringList, 0, 5);
        foreach ($expiringList as &$exp) {
            $exp['whatsapp_url'] = MembershipService::generateWhatsAppReminder($gym, [
                'first_name' => $exp['first_name'],
                'phone' => $exp['phone'],
            ], [
                'plan_name_snapshot' => $exp['plan_name_snapshot'],
                'expiry_date' => $exp['expiry_date'],
                'days_left' => $exp['days_left'],
            ]);
        }
        unset($exp);

        // 6. Payment Alerts (Pending Payment Requests / Dues + Expiring + Expired)
        $pendingRequestsCount = (int) Database::query(
            "SELECT COUNT(*) FROM `member_payment_requests` WHERE `gym_id` = :g AND `status` = 'pending'",
            [':g' => $gymId]
        )->fetchColumn();

        // 7. Revenue Trend Chart (Last 6 Months)
        $trendLabels = [];
        $trendData = [];
        $firstOfMonth = new \DateTimeImmutable('first day of this month');
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = $firstOfMonth->modify("-{$i} months");
            $monthNum = (int) $monthDate->format('m');
            $yearNum = (int) $monthDate->format('Y');
            $sum = (float) Database::query(
                "SELECT COALESCE(SUM(amount), 0) FROM `payments` WHERE `gym_id` = :gym_id AND MONTH(`payment_date`) = :m AND YEAR(`payment_date`) = :y AND `status` = 'paid'{$bPayFilter}",
                array_merge([':gym_id' => $gymId, ':m' => $monthNum, ':y' => $yearNum], $bParam)
            )->fetchColumn();
            $trendLabels[] = $monthDate->format('M Y');
            $trendData[] = $sum;
        }

        // 8. Plan Distribution
        $planBreakdown = Database::fetchAll("
            SELECT plan_name_snapshot, COUNT(*) as subscriber_count
            FROM `memberships` m
            WHERE m.`gym_id` = :gym_id{$bAliasFilter}
            GROUP BY `plan_name_snapshot`
            ORDER BY subscriber_count DESC
            LIMIT 5
        ", array_merge([':gym_id' => $gymId], $bParam));

        $planLabels = array_column($planBreakdown, 'plan_name_snapshot');
        $planCounts = array_map('intval', array_column($planBreakdown, 'subscriber_count'));

        // 9. Advance-only widgets: Branch-wise Revenue, Branch Attendance, Trainers Overview
        $branchRevenue = [];
        $branchAttendance = [];
        $trainersOverview = [];
        if ($isAdvance) {
            $branchRevenue = Database::fetchAll("
                SELECT b.id, b.name,
                       COALESCE(SUM(CASE WHEN p.status = 'paid' AND MONTH(p.payment_date) = MONTH(CURRENT_DATE()) AND YEAR(p.payment_date) = YEAR(CURRENT_DATE()) THEN p.amount ELSE 0 END), 0) AS revenue
                FROM `branches` b
                LEFT JOIN `payments` p ON p.branch_id = b.id AND p.gym_id = b.gym_id
                WHERE b.gym_id = :g AND b.status = 'active'
                GROUP BY b.id, b.name
                ORDER BY revenue DESC, b.id ASC
            ", [':g' => $gymId]);

            $branchAttendance = Database::fetchAll("
                SELECT b.id, b.name,
                       (SELECT COUNT(*) FROM `members` m WHERE m.branch_id = b.id AND m.gym_id = b.gym_id AND m.is_archived = 0) AS total_members,
                       (SELECT COUNT(*) FROM `member_attendances` a WHERE a.branch_id = b.id AND a.gym_id = b.gym_id AND a.check_in_date = CURRENT_DATE()) AS checked_in_today
                FROM `branches` b
                WHERE b.gym_id = :g AND b.status = 'active'
                ORDER BY b.is_default DESC, b.id ASC
            ", [':g' => $gymId]);

            $trainersOverview = Database::fetchAll("
                SELECT u.name, b.name AS branch_name,
                       (SELECT COUNT(*) FROM `trainer_member_assignments` tma WHERE tma.trainer_user_id = u.id AND tma.gym_id = gu.gym_id AND tma.status = 'active') AS active_members
                FROM `gym_users` gu
                INNER JOIN `users` u ON u.id = gu.user_id
                LEFT JOIN `branches` b ON b.id = gu.branch_id
                WHERE gu.gym_id = :g AND gu.role = 'trainer' AND gu.is_active = 1
                ORDER BY u.name ASC
                LIMIT 5
            ", [':g' => $gymId]);
        }

        return $this->view('dashboard.index', [
            'pageTitle' => ($isAdvance ? 'Advance Dashboard' : 'Dashboard') . ' - G7 Gym OS',
            'gym' => $gym,
            'entitlements' => $ent,
            'branches' => $branches,
            'selectedBranchId' => $selectedBranchId,
            'period' => $period,
            'stats' => [
                'total_members' => $totalMembers,
                'active_members' => $activeMembers,
                'expiring_soon' => $expiringSoon,
                'expired_members' => $expiredMembers,
                'today_collections' => $todayCollections,
                'month_collections' => $monthCollections,
                'last_month_collections' => $lastMonthCollections,
                'year_collections' => $yearCollections,
                'growth_pct' => $growthPct,
                'outstanding_dues' => $outstandingDues,
                'today_check_ins' => $todayAttendance['check_ins'],
                'today_check_outs' => $todayAttendance['check_outs'],
                'pending_requests' => $pendingRequestsCount,
            ],
            'recentPayments' => $recentPayments,
            'expiringList' => $expiringList,
            'branchRevenue' => $branchRevenue,
            'branchAttendance' => $branchAttendance,
            'trainersOverview' => $trainersOverview,
            'charts' => [
                'trendLabels' => $trendLabels,
                'trendData' => $trendData,
                'planLabels' => $planLabels,
                'planCounts' => $planCounts,
            ],
        ]);
    }
}
