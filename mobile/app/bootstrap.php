<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

define('APP_NAME', 'Jasa Kita');
define('BASE_URL', rtrim(getenv('APP_BASE_URL') ?: '', '/'));

$host = getenv('DB_HOST') ?: '127.0.0.1';
$db = getenv('DB_NAME') ?: 'jasa_kita';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Throwable $e) {
    $pdo = null;
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function role_home(string $role): string
{
    return match ($role) {
        'admin' => '/public/admin/dashboard.php',
        'provider' => '/public/provider/dashboard.php',
        'customer' => '/public/customer/dashboard.php',
        default => '/public/guest/beranda.php',
    };
}

function require_role(string $role): void
{
    if (
        empty($_SESSION['guest'])
        && !empty($_SESSION['user'])
        && ($_SESSION['user']['role'] ?? '') === $role
    ) {
        return;
    }

    $userRole = $_SESSION['user']['role'] ?? '';
    if (in_array($userRole, ['admin', 'provider', 'customer'], true)) {
        header('Location: ' . role_home($userRole));
        exit;
    }

    $_SESSION['auth_notice'] = 'Fitur ini memerlukan akun. Silakan masuk atau daftar terlebih dahulu.';
    header('Location: /public/auth/login.php');
    exit;
}

function current_user(): array
{
    return $_SESSION['user'] ?? [];
}
