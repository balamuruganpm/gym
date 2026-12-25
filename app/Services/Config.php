<?php

declare(strict_types=1);

namespace App\Services;

class Config
{
    private static array $items = [];
    private static bool $loaded = false;

    public static function load(string $baseDir): void
    {
        if (self::$loaded) {
            return;
        }

        // Determine environment before loading files so .env.testing or .env.production can take precedence
        $appEnv = $_ENV['APP_ENV'] ?? (getenv('APP_ENV') !== false ? getenv('APP_ENV') : null);
        $httpHost = strtolower(explode(':', (string) ($_SERVER['HTTP_HOST'] ?? ''))[0]);
        $isRemoteHost = $httpHost !== ''
            && !in_array($httpHost, ['localhost', '127.0.0.1', '::1'], true)
            && !str_ends_with($httpHost, '.test')
            && !str_ends_with($httpHost, '.local');

        $envFiles = [];
        if ($appEnv === 'testing' && file_exists($baseDir . '/.env.testing')) {
            $envFiles[] = $baseDir . '/.env.testing';
        } elseif (($appEnv === 'production' || $isRemoteHost) && file_exists($baseDir . '/.env.production')) {
            $envFiles[] = $baseDir . '/.env.production';
        }
        $envFiles[] = $baseDir . '/.env';

        foreach ($envFiles as $envFile) {
            self::loadEnvFile($envFile);
        }

        // Load config files
        $configDir = $baseDir . '/config';
        if (is_dir($configDir)) {
            foreach (glob($configDir . '/*.php') as $file) {
                $name = basename($file, '.php');
                self::$items[$name] = require $file;
            }
        }

        self::$loaded = true;
    }

    private static function loadEnvFile(string $envFile): void
    {
        if (!file_exists($envFile)) {
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if (empty($line) || str_starts_with($line, '#')) {
                continue;
            }
            if (str_contains($line, '=')) {
                [$key, $value] = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                // Remove surrounding quotes if present
                if ((str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                    (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                    $value = substr($value, 1, -1);
                }

                // Respect existing environment variables (never overwrite process/test overrides)
                if (array_key_exists($key, $_ENV) || getenv($key) !== false) {
                    if (!array_key_exists($key, $_ENV) && getenv($key) !== false) {
                        $_ENV[$key] = getenv($key);
                    }
                    continue;
                }

                $_ENV[$key] = $value;
                putenv("{$key}={$value}");
            }
        }
    }

    public static function isProduction(): bool
    {
        $env = strtolower((string) self::get('app.env', $_ENV['APP_ENV'] ?? 'development'));
        if ($env === 'production') {
            return true;
        }
        $httpHost = strtolower(explode(':', (string) ($_SERVER['HTTP_HOST'] ?? ''))[0]);
        return $httpHost !== ''
            && !in_array($httpHost, ['localhost', '127.0.0.1', '::1'], true)
            && !str_ends_with($httpHost, '.test')
            && !str_ends_with($httpHost, '.local');
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $parts = explode('.', $key);
        $data = self::$items;

        foreach ($parts as $part) {
            if (!is_array($data) || !array_key_exists($part, $data)) {
                // Check $_ENV fallback
                $envKey = strtoupper(str_replace('.', '_', $key));
                return $_ENV[$envKey] ?? $default;
            }
            $data = $data[$part];
        }

        return $data;
    }

    public static function env(string $key, mixed $default = null): mixed
    {
        return $_ENV[$key] ?? getenv($key) ?: $default;
    }
}
