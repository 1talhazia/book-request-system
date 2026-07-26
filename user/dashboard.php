<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAuth();
checkRole('user');

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM book_requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll();
?>
<?php require_once '../includes/header.php'; ?>
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">My Dashboard</h2>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-info">
                <?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">My Book Requests</h5>
                <?php if (count($requests) > 0): ?>
                <table class="table table-striped mt-3">
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date Requested</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($req['book_title']); ?></td>
                            <td><?php echo htmlspecialchars($req['category']); ?></td>
                            <td>
                                <?php if ($req['status'] === 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php elseif ($req['status'] === 'in_progress'): ?>
                                    <span class="badge bg-primary">In Progress</span>
                                    <div class="small text-muted mt-1">Notification: Your request is currently in progress.</div>
                                <?php elseif ($req['status'] === 'completed'): ?>
                                    <span class="badge bg-success">Completed</span>
                                    <div class="small text-muted mt-1">Notification: Your request for <?php echo htmlspecialchars($req['book_title']); ?> is now completed.</div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('Y-m-d H:i', strtotime($req['created_at'])); ?></td>
                            <td>
                                <?php if ($req['status'] === 'pending'): ?>
                                    <a href="cancel_request.php?id=<?php echo $req['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to cancel this request?');">Cancel</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p class="text-muted">You have no book requests yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
