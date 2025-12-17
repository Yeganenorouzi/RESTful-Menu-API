<?php

function env(string $key, $default = null)
{
    $value = getenv($key);
    return $value === false ? $default : $value;
}

return [
    'db' => [
        'dsn' => env('DB_DSN', 'mysql:host=localhost;dbname=menu;charset=utf8mb4'),
        'user' => env('DB_USER', 'root'),
        'password' => env('DB_PASSWORD', ''),
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ],
    ],
];

