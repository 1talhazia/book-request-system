<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAuth();
checkRole('admin');

// Fetch Stats
$totalUsers = $pdo->query("SELECT COUNT(DISTINCT user_id) FROM book_requests")->fetchColumn();
$totalRequests = $pdo->query("SELECT COUNT(*) FROM book_requests")->fetchColumn();
$inProgress = $pdo->query("SELECT COUNT(*) FROM book_requests WHERE status = 'in_progress'")->fetchColumn();
$completed = $pdo->query("SELECT COUNT(*) FROM book_requests WHERE status = 'completed'")->fetchColumn();
?>
<?php require_once '../includes/header.php'; ?>
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">Admin Dashboard</h2>
        
        <div class="row">
            <div class="col-md-3">
                <div class="card bg-info text-white mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Unique Users</h5>
                        <h2 class="display-4"><?php echo $totalUsers; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-primary text-white mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Requests</h5>
                        <h2 class="display-4"><?php echo $totalRequests; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">In Progress</h5>
                        <h2 class="display-4"><?php echo $inProgress; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white mb-3">
                    <div class="card-body text-center">
                        <h5 class="card-title">Completed</h5>
                        <h2 class="display-4"><?php echo $completed; ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
