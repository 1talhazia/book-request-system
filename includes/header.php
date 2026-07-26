<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Get base path to handle subdirectories relative to project root
$base_path = dirname($_SERVER['SCRIPT_NAME']);
// if we are in a subdirectory like /user, we want the root base to be one level up, but relying on relative paths is easier if we just use standard links or pass a base URL.
// We will use relative paths from the files themselves if needed, or simple CSS from CDN.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Request System</title>
    <!-- Use Bootstrap for simple styling as requested for a modern, clean UI -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { margin-bottom: 20px; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border: none; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Book System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] === 'user'): ?>
                <li class="nav-item"><a class="nav-link" href="../user/dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="../user/request_book.php">Request Book</a></li>
            <?php elseif($_SESSION['role'] === 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="../admin/dashboard.php">Dashboard</a></li>
            <?php elseif($_SESSION['role'] === 'superadmin'): ?>
                <li class="nav-item"><a class="nav-link" href="../superadmin/dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="../superadmin/manage_requests.php">Requests</a></li>
                <li class="nav-item"><a class="nav-link" href="../superadmin/manage_users.php">Users</a></li>
                <li class="nav-item"><a class="nav-link" href="../superadmin/manage_admins.php">Admins</a></li>
            <?php endif; ?>
            <li class="nav-item"><a class="nav-link" href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
        <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="../user/login.php">User Login</a></li>
            <li class="nav-item"><a class="nav-link" href="../user/register.php">Register</a></li>
            <li class="nav-item"><a class="nav-link" href="../admin/login.php">Admin Login</a></li>
            <li class="nav-item"><a class="nav-link" href="../superadmin/login.php">Super Admin Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
