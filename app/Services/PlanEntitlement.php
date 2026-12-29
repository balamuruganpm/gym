<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Single source of truth for G7 Gym OS plan entitlements (Basic vs Advance).
 * Pure "this or that" model controlled by Super Admin:
 * - Basic Plan: Single gym, Manual Attendance, Basic Dashboard & Reports.
 * - Advance Plan: Multi-Branch, Branch Filter, QR + Manual Attendance, Trainers, Finance Reports.
 */
final class PlanEntitlement
{
    public const PLAN_BASIC = 'basic';
    public const PLAN_ADVANCE = 'advance';

    /**
     * Fetch live entitlement settings for a gym from the database.
     */
    public static function forGym(int $gymId): array
    {
        try {
            $row = Database::fetchOne("
                SELECT `plan_tier`, `max_branches`
                FROM `gyms`
                WHERE `id` = :id
                LIMIT 1
            ", [':id' => $gymId]);
        } catch (\Throwable $e) {
            $row = null;
        }

        $tier = ($row['plan_tier'] ?? self::PLAN_BASIC) === self::PLAN_ADVANCE
            ? self::PLAN_ADVANCE
            : self::PLAN_BASIC;

        $isAdvance = $tier === self::PLAN_ADVANCE;

        return [
            'plan_tier' => $tier,
            'plan_label' => $isAdvance ? 'Advance Plan (Multi-Branch)' : 'Basic Plan',
            'is_advance' => $isAdvance,
            'is_basic' => !$isAdvance,
            'max_branches' => $isAdvance ? max(2, (int) ($row['max_branches'] ?? 2)) : 1,
            'qr_attendance_enabled' => $isAdvance,
            'branch_manager_enabled' => $isAdvance,
            'features' => [
                'multi_branch' => $isAdvance,
                'branch_filter' => $isAdvance,
                'qr_attendance' => $isAdvance,
                'manual_attendance' => true,
                'trainer_management' => $isAdvance,
                'finance_reports' => $isAdvance,
                'branch_manager_role' => $isAdvance,
                'automation' => $isAdvance,
            ],
        ];
    }

    /**
     * Get live entitlements for the currently authenticated tenant gym.
     */
    public static function current(): array
    {
        $gymId = (int) (Session::get('gym_id') ?? 0);
        if ($gymId <= 0) {
            return [
                'plan_tier' => self::PLAN_BASIC,
                'plan_label' => 'Basic Plan',
                'is_advance' => false,
                'is_basic' => true,
                'max_branches' => 1,
                'qr_attendance_enabled' => false,
                'branch_manager_enabled' => false,
                'features' => [
                    'multi_branch' => false,
                    'branch_filter' => false,
                    'qr_attendance' => false,
                    'manual_attendance' => true,
                    'trainer_management' => false,
                    'finance_reports' => false,
                    'branch_manager_role' => false,
                    'automation' => false,
                ],
            ];
        }

        return self::forGym($gymId);
    }

    public static function hasFeature(string $feature, ?int $gymId = null): bool
    {
        $ent = $gymId ? self::forGym($gymId) : self::current();
        return !empty($ent['features'][$feature]);
    }

    public static function isAdvance(?int $gymId = null): bool
    {
        $ent = $gymId ? self::forGym($gymId) : self::current();
        return !empty($ent['is_advance']);
    }

    public static function isBasic(?int $gymId = null): bool
    {
        return !self::isAdvance($gymId);
    }

    /**
     * Refresh the active gym's plan metadata inside the session after changes.
     */
    public static function syncSession(int $gymId): void
    {
        $gym = Session::get('gym');
        if (!is_array($gym) || (int) ($gym['id'] ?? 0) !== $gymId) {
            return;
        }
        $ent = self::forGym($gymId);
        $gym['plan_tier'] = $ent['plan_tier'];
        $gym['max_branches'] = $ent['max_branches'];
        $gym['qr_attendance_enabled'] = $ent['qr_attendance_enabled'] ? 1 : 0;
        $gym['branch_manager_enabled'] = $ent['branch_manager_enabled'] ? 1 : 0;
        Session::set('gym', $gym);
    }
}
