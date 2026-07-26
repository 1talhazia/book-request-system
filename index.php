<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'user') {
        header('Location: user/dashboard.php');
    } elseif ($_SESSION['role'] === 'admin') {
        header('Location: admin/dashboard.php');
    } elseif ($_SESSION['role'] === 'superadmin') {
        header('Location: superadmin/dashboard.php');
    }
    exit;
} else {
    header('Location: user/login.php');
    exit;
}
?>
