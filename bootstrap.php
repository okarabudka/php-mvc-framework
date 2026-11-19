<?php

declare(strict_types=1);

use App\Models\User;
use Dotenv\Dotenv;
use Okarabudka\PhpMvcCore\Application;

require_once __DIR__ . '/vendor/autoload.php';

Dotenv::createImmutable(__DIR__)->load();

$env = static function (string $key): string {
    $value = $_ENV[$key] ?? null;

    return is_string($value) ? $value : throw new RuntimeException("$key is missing in .env");
};

return new Application(__DIR__, [
    'userClass' => User::class,
    'db' => [
        'dsn' => $env('DB_DSN'),
        'user' => $env('DB_USER'),
        'password' => $env('DB_PASSWORD'),
    ],
]);
