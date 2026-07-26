<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

session_start();

function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /login.php'); // we'll use absolute path or relative based on setup. Actually just login.php might be an issue. Let's redirect to index.php.
        // Wait, better to let index.php redirect.
        header('Location: ../index.php');
        exit;
    }
}

function checkRole($role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        // Not authorized, redirect based on actual role or to index
        if (isset($_SESSION['role'])) {
            if ($_SESSION['role'] == 'user') header('Location: ../user/dashboard.php');
            else if ($_SESSION['role'] == 'admin') header('Location: ../admin/dashboard.php');
            else if ($_SESSION['role'] == 'superadmin') header('Location: ../superadmin/dashboard.php');
            else header('Location: ../index.php');
        } else {
            header('Location: ../index.php');
        }
        exit;
    }
}
?>
