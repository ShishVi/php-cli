<?php

declare(strict_types=1);

$root = dirname(__DIR__);

return [
    'db_source' => $_ENV['DB_SOURCE'] ?? 'json',
    'json_path' => $_ENV['JSON_PATH'] ? $root.$_ENV['JSON_PATH'] : $root.'/data/data_base_user.json',
    'mysql' => [
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'port' => (int) ($_ENV['DB_PORT'] ?? 3306),
        'database' => $_ENV['DB_DATABASE'] ?? 'app',
        'user' => $_ENV['DB_USER'] ?? 'root',
        'password' => $_ENV['DB_PASSWORD'] ?? '',
    ],
];
