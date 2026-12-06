<?php

return [
    'host' => $_ENV['DB_HOST'] ?? 'localhost',
    'port' => (int) ($_ENV['DB_PORT'] ?? 3306),
    'database' => $_ENV['DB_NAME'] ?? 'gym-premium',
    'username' => $_ENV['DB_USER'] ?? 'root',
    'password' => $_ENV['DB_PASS'] ?? '123',
    'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
    // 'host' => $_ENV['DB_HOST'] ?? 'srv833.hstgr.io',
    // 'port' => (int) ($_ENV['DB_PORT'] ?? 3306),
    // 'database' => $_ENV['DB_NAME'] ?? 'u697833284_gym',
    // 'username' => $_ENV['DB_USER'] ?? 'u697833284_gymuser',
    // 'password' => $_ENV['DB_PASS'] ?? '!AgCV4YJ+.pGbt!22',
    // 'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
];
