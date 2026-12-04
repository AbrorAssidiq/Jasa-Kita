<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_name('JASA_KITA_ADMINSESSID');
}

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestPath = is_string($requestPath) ? rawurldecode($requestPath) : '/';
$pathSegments = explode('/', $requestPath);

if (str_contains($requestPath, "\0") || in_array('..', $pathSegments, true)) {
    http_response_code(404);
    exit('Not Found');
}

if ($requestPath === '/') {
    header('Location: /public/auth/login.php?role=admin');
    exit;
}

if ($requestPath === '/public/auth/login.php' && ($_GET['role'] ?? '') !== 'admin') {
    header('Location: /public/auth/login.php?role=admin');
    exit;
}

if (str_starts_with($requestPath, '/assets/')) {
    $assetRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'assets');
    $assetPath = realpath(__DIR__ . DIRECTORY_SEPARATOR . ltrim(
        str_replace('/', DIRECTORY_SEPARATOR, $requestPath),
        DIRECTORY_SEPARATOR
    ));

    if (
        $assetRoot !== false
        && $assetPath !== false
        && is_file($assetPath)
        && str_starts_with(
            strtolower($assetPath),
            strtolower($assetRoot . DIRECTORY_SEPARATOR)
        )
    ) {
        return false;
    }
}

$authPaths = [
    '/public/auth/login.php',
    '/public/auth/logout.php',
    '/public/auth/forgot-password.php',
    '/public/auth/reset-password.php',
];
$isAdminPage = str_starts_with($requestPath, '/public/admin/')
    && str_ends_with($requestPath, '.php');
$isAllowedAuthPage = in_array($requestPath, $authPaths, true);

if ($isAdminPage || $isAllowedAuthPage) {
    $requestedFile = realpath(__DIR__ . DIRECTORY_SEPARATOR . ltrim(
        str_replace('/', DIRECTORY_SEPARATOR, $requestPath),
        DIRECTORY_SEPARATOR
    ));
    $allowedRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . (
        $isAdminPage ? 'public' . DIRECTORY_SEPARATOR . 'admin' : 'public' . DIRECTORY_SEPARATOR . 'auth'
    ));

    if (
        $requestedFile !== false
        && $allowedRoot !== false
        && is_file($requestedFile)
        && str_starts_with(
            strtolower($requestedFile),
            strtolower($allowedRoot . DIRECTORY_SEPARATOR)
        )
    ) {
        return false;
    }
}

http_response_code(404);
header('Content-Type: text/plain; charset=utf-8');
echo 'Not Found';
