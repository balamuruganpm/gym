<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\Database;
use App\Services\Policy;
use App\Services\Session;
use App\Services\TenantContext;

class AuditLogController extends Controller
{
    public function index(): string
    {
        $gymId = TenantContext::getGymId();
        $userRole = (string) (Session::get('user.role') ?? Session::get('user_role') ?? '');

        if (!Policy::allows($userRole, 'audit_logs.view') && !Policy::isReadOnlySupportMode()) {
            http_response_code(403);
            return view('errors.404', ['message' => 'Access Denied. Only Gym Owners can inspect security audit logs.']);
        }

        $actionFilter = trim((string) ($_GET['action'] ?? 'all'));
        $moduleFilter = trim((string) ($_GET['module'] ?? 'all'));
        $search = trim((string) ($_GET['search'] ?? ''));

        $params = [':gym_id' => $gymId];
        $where = ["a.gym_id = :gym_id"];

        if ($actionFilter !== '' && $actionFilter !== 'all') {
            $where[] = "a.action = :action";
            $params[':action'] = $actionFilter;
        }
        if ($moduleFilter !== '' && $moduleFilter !== 'all') {
            $where[] = "a.entity_type = :mod";
            $params[':mod'] = $moduleFilter;
        }
        if ($search !== '') {
            $where[] = "(a.action LIKE :q1 OR a.entity_type LIKE :q2 OR CAST(a.details AS CHAR) LIKE :q3 OR u.name LIKE :q4)";
            $like = '%' . $search . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
        }

        $whereSql = implode(' AND ', $where);

        $logs = Database::fetchAll("
            SELECT
                a.*,
                u.name AS actor_name,
                u.email AS actor_email
            FROM `audit_logs` a
            LEFT JOIN `users` u ON u.id = a.user_id
            WHERE {$whereSql}
            ORDER BY a.id DESC
            LIMIT 100
        ", $params);

        $actions = array_column(Database::fetchAll(
            "SELECT DISTINCT `action` FROM `audit_logs` WHERE `gym_id` = :g ORDER BY `action` ASC",
            [':g' => $gymId]
        ), 'action');

        $modules = array_column(Database::fetchAll(
            "SELECT DISTINCT `entity_type` FROM `audit_logs` WHERE `gym_id` = :g ORDER BY `entity_type` ASC",
            [':g' => $gymId]
        ), 'entity_type');

        // KPI & Activity Summary stats
        $allGymLogs = Database::fetchAll(
            "SELECT `action`, `entity_type` FROM `audit_logs` WHERE `gym_id` = :g",
            [':g' => $gymId]
        );
        $totalActivities = count($allGymLogs);
        $membersAdded = 0;
        $recordsUpdated = 0;
        $recordsDeleted = 0;
        $createdCount = 0;
        foreach ($allGymLogs as $row) {
            $act = strtolower((string) $row['action']);
            $ent = strtolower((string) $row['entity_type']);
            if ($ent === 'member' && (str_contains($act, 'create') || str_contains($act, 'add'))) {
                $membersAdded++;
            } elseif (str_contains($act, 'update') || str_contains($act, 'toggle') || str_contains($act, 'edit')) {
                $recordsUpdated++;
            } elseif (str_contains($act, 'delete') || str_contains($act, 'void') || str_contains($act, 'archive')) {
                $recordsDeleted++;
            } elseif (str_contains($act, 'create')) {
                $createdCount++;
            }
        }
        $othersCount = max(0, $totalActivities - ($membersAdded + $recordsUpdated + $recordsDeleted + $createdCount));

        return $this->view('audit_logs.index', [
            'pageTitle' => 'Audit Logs - ' . company_info('brand_name', 'G7 Gym OS'),
            'logs' => $logs,
            'actions' => $actions,
            'modules' => $modules,
            'currentAction' => $actionFilter,
            'currentModule' => $moduleFilter,
            'search' => $search,
            'stats' => [
                'total' => $totalActivities,
                'members_added' => $membersAdded,
                'updated' => $recordsUpdated,
                'deleted' => $recordsDeleted,
                'created' => $createdCount,
                'others' => $othersCount,
            ],
        ]);
    }
}
