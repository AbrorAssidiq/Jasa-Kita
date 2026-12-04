<?php
session_start();
$isAdmin = ($_SESSION['user']['role'] ?? '') === 'admin';
$_SESSION = [];
session_destroy();
header('Location: ' . ($isAdmin
    ? '/public/auth/login.php?role=admin'
    : '/public/guest/beranda.php'));
exit;