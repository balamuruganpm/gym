<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Centralized Role-Based Permission Policy Gate (ISS-13).
 */
final class Policy
{
    private const MATRIX = [
        'owner' => [
            'members.manage', 'plans.manage', 'payments.record', 'payments.reverse',
            'payment_requests.review', 'reports.view', 'trainers.manage',
            'sessions.manage', 'staff.manage', 'settings.manage', 'audit_logs.view',
            'imports.manage', 'branches.manage', 'attendance.manage', 'attendance.qr',
        ],
        'branch_manager' => [
            'members.manage', 'plans.view', 'payments.record',
            'payment_requests.review', 'reports.view_restricted', 'trainers.view',
            'attendance.manage', 'attendance.qr', 'branches.view_own',
        ],
        'staff' => [
            'members.manage', 'plans.view', 'payments.record',
            'payment_requests.review', 'reports.view_restricted', 'trainers.view',
            'attendance.manage',
        ],
        'trainer' => [
            'members.view_assigned', 'sessions.manage_assigned', 'progress.manage_assigned',
            'attendance.manage',
        ],
        'member' => [
            'portal.view_own', 'payment_requests.submit_own', 'receipts.view_own',
        ],
        'supreme_leader' => [
            'admin.system', 'admin.logs', 'admin.provision_owner', 'admin.support_readonly',
        ],
    ];

    public static function allows(?string $role, string $ability): bool
    {
        if (!$role || !isset(self::MATRIX[$role])) {
            return false;
        }
        return in_array($ability, self::MATRIX[$role], true);
    }

    public static function isReadOnlySupportMode(): bool
    {
        return (bool) Session::get('is_supreme_leader') && Session::get('support_mode') === true;
    }
}

