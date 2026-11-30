<?php

declare(strict_types=1);

/**
 * Shared Test Bootstrap with Fail-Closed Production Database Protection (ISS-08).
 *
 * Ensures all test suites run strictly against the isolated `gym-premium-test`
 * database and immediately abort if connected to the production `gym-premium` DB.
 */

$baseDir = dirname(__DIR__);
require_once $baseDir . '/vendor/autoload.php';

// Force testing environment before Config::load() so .env.testing is loaded
putenv('APP_ENV=testing');
$_ENV['APP_ENV'] = 'testing';

\App\Services\Config::load($baseDir);

$activeDb = (string) \App\Services\Database::query('SELECT DATABASE()')->fetchColumn();

if ($activeDb === 'gym-premium' || !str_ends_with($activeDb, '-test')) {
    fwrite(
        STDERR,
        "\n[FATAL] Fail-closed test guard triggered: Refusing to execute tests against '{$activeDb}'.\n" .
        "Tests must run against an isolated test database ending in '-test' (e.g. 'gym-premium-test').\n"
    );
    exit(1);
}

