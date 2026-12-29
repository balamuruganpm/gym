<?php

declare(strict_types=1);

use App\Services\Session;
use App\Services\Csrf;

if (!function_exists('view')) {
    /**
     * Render a view file with optional data.
     */
    function view(string $path, array $data = []): string
    {
        extract($data);
        $file = __DIR__ . '/Views/' . str_replace('.', '/', $path) . '.php';
        if (!file_exists($file)) {
            throw new RuntimeException("View file not found: {$file}");
        }
        ob_start();
        include $file;
        return (string) ob_get_clean();
    }
}

if (!function_exists('render_component')) {
    /**
     * Render a component partial from app/Views/components/
     */
    function render_component(string $name, array $props = []): string
    {
        return view('components.' . $name, $props);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::token();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        $token = htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8');
        return '<input type="hidden" name="_csrf_token" value="' . $token . '">';
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        return Session::getOldInput($key, $default);
    }
}

if (!function_exists('flash')) {
    function flash(string $key): mixed
    {
        return Session::getFlash($key);
    }
}

if (!function_exists('has_flash')) {
    function has_flash(string $key): bool
    {
        return Session::hasFlash($key);
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return Session::get('user');
    }
}

if (!function_exists('current_gym')) {
    function current_gym(): ?array
    {
        return Session::get('gym');
    }
}

if (!function_exists('user_role')) {
    function user_role(): ?string
    {
        return Session::get('user_role') ?? Session::get('user.role');
    }
}

if (!function_exists('is_owner')) {
    function is_owner(): bool
    {
        return user_role() === 'owner';
    }
}

if (!function_exists('is_trainer')) {
    function is_trainer(): bool
    {
        return user_role() === 'trainer';
    }
}

if (!function_exists('is_member')) {
    function is_member(): bool
    {
        return user_role() === 'member';
    }
}

if (!function_exists('is_supreme_leader')) {
    function is_supreme_leader(): bool
    {
        return (bool) (Session::get('is_supreme_leader') ?? (Session::get('user')['is_supreme_leader'] ?? false));
    }
}

if (!function_exists('plan_entitlements')) {
    function plan_entitlements(): array
    {
        return \App\Services\PlanEntitlement::current();
    }
}

if (!function_exists('is_advance_plan')) {
    function is_advance_plan(): bool
    {
        return \App\Services\PlanEntitlement::isAdvance();
    }
}

if (!function_exists('is_basic_plan')) {
    function is_basic_plan(): bool
    {
        return \App\Services\PlanEntitlement::isBasic();
    }
}

if (!function_exists('has_plan_feature')) {
    function has_plan_feature(string $feature): bool
    {
        return \App\Services\PlanEntitlement::hasFeature($feature);
    }
}

if (!function_exists('company_info')) {
    function company_info(?string $key = null, mixed $default = null): mixed
    {
        $info = \App\Services\Config::get('companyInfoDetails', []);
        if (!is_array($info)) {
            $info = [];
        }
        if ($key === null) {
            return $info;
        }
        return $info[$key] ?? $default;
    }
}

if (!function_exists('trainer_can_register_members')) {
    function trainer_can_register_members(): bool
    {
        if (user_role() !== 'trainer') {
            return false;
        }
        $uid = (int) (Session::get('user.id') ?? Session::get('user')['id'] ?? 0);
        $gid = (int) (Session::get('gym_id') ?? 0);
        if ($uid > 0 && $gid > 0) {
            try {
                $val = \App\Services\Database::query(
                    "SELECT `can_register_members` FROM `gym_users` WHERE `user_id` = :u AND `gym_id` = :g LIMIT 1",
                    [':u' => $uid, ':g' => $gid]
                )->fetchColumn();
                return (int) $val === 1;
            } catch (\Throwable $e) {
                return (bool) Session::get('user_can_register_members', false);
            }
        }
        return (bool) Session::get('user_can_register_members', false);
    }
}

if (!function_exists('e')) {
    function e(mixed $val): string
    {
        return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('format_currency')) {
    function format_currency(float|int|string $amount, string $symbol = '₹'): string
    {
        $val = (float) $amount;
        return $symbol . ' ' . number_format($val, 2);
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
        $scheme = $isHttps ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        
        // Compute base directory from current script
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $scriptDir = ($scriptDir === '/' || $scriptDir === '\\' || $scriptDir === '.') ? '' : str_replace('\\', '/', $scriptDir);
        
        // If current request does not explicitly use /public, strip it from the base directory for clean URLs
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';
        if (!str_contains(strtolower($requestUri), '/public')) {
            if (str_ends_with(strtolower($scriptDir), '/public')) {
                $scriptDir = substr($scriptDir, 0, -7);
            }
        }
        
        // URL-encode directory segments (e.g. Projects All -> Projects%20All)
        $encodedSegments = array_map('rawurlencode', explode('/', $scriptDir));
        $encodedDir = implode('/', $encodedSegments);
        
        $base = rtrim($scheme . '://' . $host . $encodedDir, '/');
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('avatar_html')) {
    function avatar_html(?string $photoUrl = null, string $alt = 'User', int $size = 38): string
    {
        $defaultUrl = asset('images/default-avatar.svg');
        $src = ($photoUrl !== null && trim($photoUrl) !== '') ? $photoUrl : $defaultUrl;
        $safeSrc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
        $safeDefault = htmlspecialchars($defaultUrl, ENT_QUOTES, 'UTF-8');
        $safeAlt = htmlspecialchars($alt, ENT_QUOTES, 'UTF-8');
        return '<img src="' . $safeSrc . '" alt="' . $safeAlt . '" '
            . 'onerror="this.onerror=null;this.src=\'' . $safeDefault . '\';" '
            . 'class="rounded-circle border flex-shrink-0" '
            . 'style="width: ' . $size . 'px; height: ' . $size . 'px; object-fit: cover; background: #e2e8f0;">';
    }
}
