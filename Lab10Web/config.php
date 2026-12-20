<?php
declare(strict_types=1);

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'lab10web');
define('DB_USER', 'root');
define('DB_PASS', '');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function appBasePath(): string
{
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $directory = dirname($script);

    return $directory === '/' || $directory === '.' ? '' : rtrim($directory, '/');
}

function routeUrl(string $route, array $parameters = []): string
{
    return appBasePath() . '/index.php?' . http_build_query(['route' => $route] + $parameters);
}

function assetUrl(string $path): string
{
    return appBasePath() . '/' . ltrim($path, '/');
}
