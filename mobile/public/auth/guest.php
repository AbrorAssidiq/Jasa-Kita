<?php
require_once __DIR__ . '/../../app/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit;
}
if (!empty($_SESSION['user'])) {
    header('Location: ' . role_home($_SESSION['user']['role'] ?? 'customer'));
    exit;
}
$_SESSION['guest'] = true;
unset($_SESSION['auth_notice']);
header('Location: /public/guest/beranda.php');
exit;