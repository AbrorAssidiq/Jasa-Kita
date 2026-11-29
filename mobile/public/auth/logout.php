<?php
session_start();
session_destroy();
header('Location: /public/guest/beranda.php');
exit;