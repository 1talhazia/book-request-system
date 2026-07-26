<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAuth();
checkRole('superadmin');
?>
<?php require_once '../includes/header.php'; ?>
<div class="row">
    <div class="col-md-12 text-center">
        <h2 class="mb-4">Super Admin Dashboard</h2>
        <p class="lead">Welcome to the Super Admin control panel. From here you have full control over the system.</p>
        
        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="manage_requests.php" class="btn btn-primary btn-lg">Manage Requests</a>
            <a href="manage_users.php" class="btn btn-success btn-lg">Manage Users</a>
            <a href="manage_admins.php" class="btn btn-warning btn-lg">Manage Admins</a>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
