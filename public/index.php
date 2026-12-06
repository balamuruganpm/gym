<?php

declare(strict_types=1);

// 2. Autoloader
$baseDir = dirname(__DIR__);
require_once $baseDir . '/vendor/autoload.php';

use App\Services\Config;
use App\Services\Session;
use App\Services\Router;

// 3. Load Environment & Configuration
Config::load($baseDir);

$isDebug = (bool) Config::get('app.debug', false);
ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('display_startup_errors', $isDebug ? '1' : '0');
ini_set('expose_php', '0');

// Anti-leak & anti-clickjacking security headers
if (!headers_sent()) {
    header_remove('X-Powered-By');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
    if ($isHttps) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

// 4. Register Safe Exception/Error Logging Handlers
\App\Services\Logger::registerHandlers();

// 5. Set Timezone
date_default_timezone_set(Config::get('app.timezone', 'Asia/Kolkata'));

// 5. Initialize Session
Session::start();

// 6. Load Web Routes
require_once $baseDir . '/routes/web.php';

// 7. Dispatch HTTP Request
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';

Router::dispatch($method, $uri);
