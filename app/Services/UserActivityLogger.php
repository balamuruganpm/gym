<?php

declare(strict_types=1);

namespace App\Services;

/**
 * JSON-based User Login & Logout Activity Logger.
 * Stores monthly JSON records in `storage/logs/user-activity-YYYY-MM.json`
 * without bloating the relational database.
 */
final class UserActivityLogger
{
    private static function getFilePath(?string $month = null): string
    {
        $dir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        $ym = $month ?: date('Y-m');
        return $dir . '/user-activity-' . $ym . '.json';
    }

    public static function recordLogin(array $user, string $role, ?int $gymId = null, ?int $branchId = null): string
    {
        $sessionKey = bin2hex(random_bytes(8));
        $file = self::getFilePath();
        $entries = self::readFile($file);

        $entries[] = [
            'session_key' => $sessionKey,
            'user_id' => (int) ($user['id'] ?? 0),
            'name' => (string) ($user['name'] ?? 'User'),
            'email' => (string) ($user['email'] ?? ''),
            'role' => $role,
            'gym_id' => $gymId,
            'branch_id' => $branchId,
            'login_at' => date('Y-m-d H:i:s'),
            'logout_at' => null,
            'duration_seconds' => null,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? (PHP_SAPI === 'cli' ? 'cli' : '127.0.0.1'),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? PHP_SAPI), 0, 160),
        ];

        // Keep file bounded to last 2000 sessions per month
        if (count($entries) > 2000) {
            $entries = array_slice($entries, -2000);
        }

        self::writeFile($file, $entries);
        return $sessionKey;
    }

    public static function recordLogout(?string $sessionKey, ?int $userId = null): void
    {
        $file = self::getFilePath();
        $entries = self::readFile($file);
        if (empty($entries)) {
            return;
        }

        $updated = false;
        for ($i = count($entries) - 1; $i >= 0; $i--) {
            $matchByKey = $sessionKey && ($entries[$i]['session_key'] ?? '') === $sessionKey;
            $matchByUser = !$sessionKey && $userId && (int) ($entries[$i]['user_id'] ?? 0) === $userId && empty($entries[$i]['logout_at']);
            if ($matchByKey || $matchByUser) {
                $now = date('Y-m-d H:i:s');
                $entries[$i]['logout_at'] = $now;
                $loginTs = strtotime((string) ($entries[$i]['login_at'] ?? $now));
                $entries[$i]['duration_seconds'] = max(0, time() - ($loginTs ?: time()));
                $updated = true;
                break;
            }
        }

        if ($updated) {
            self::writeFile($file, $entries);
        }
    }

    public static function getRecentActivity(int $limit = 100): array
    {
        $dir = dirname(__DIR__, 2) . '/storage/logs';
        $files = glob($dir . '/user-activity-*.json') ?: [];
        rsort($files);

        $all = [];
        foreach ($files as $f) {
            $rows = self::readFile($f);
            for ($i = count($rows) - 1; $i >= 0; $i--) {
                $all[] = $rows[$i];
                if (count($all) >= $limit) {
                    return $all;
                }
            }
        }
        return $all;
    }

    private static function readFile(string $file): array
    {
        if (!is_file($file)) {
            return [];
        }
        $raw = @file_get_contents($file);
        if (!$raw) {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private static function writeFile(string $file, array $entries): void
    {
        @file_put_contents($file, json_encode($entries, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }
}
