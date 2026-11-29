<?php
session_start();
require __DIR__ . '/app/bootstrap.php';
if (!empty($_SESSION['user'])) {
    $role = $_SESSION['user']['role'] ?? 'customer';
    header('Location: ' . role_home($role));
    exit;
}
header('Location: /public/guest/beranda.php');
exit;