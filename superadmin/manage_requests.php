<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAuth();
checkRole('superadmin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $id = $_POST['request_id'];
        $status = $_POST['status'];
        $stmt = $pdo->prepare("UPDATE book_requests SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $id])) {
            $message = "Request status updated.";
        }
    } elseif (isset($_POST['delete_request'])) {
        $id = $_POST['request_id'];
        $stmt = $pdo->prepare("DELETE FROM book_requests WHERE id = ?");
        if ($stmt->execute([$id])) {
            $message = "Request deleted.";
        }
    }
}

$stmt = $pdo->query("
    SELECT br.*, u.username 
    FROM book_requests br 
    JOIN users u ON br.user_id = u.id 
    ORDER BY br.created_at DESC
");
$requests = $stmt->fetchAll();
?>
<?php require_once '../includes/header.php'; ?>
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4">Manage Book Requests</h2>
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Book Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $req): ?>
                        <tr>
                            <td><?php echo $req['id']; ?></td>
                            <td><?php echo htmlspecialchars($req['username']); ?></td>
                            <td><?php echo htmlspecialchars($req['book_title']); ?></td>
                            <td><?php echo htmlspecialchars($req['category']); ?></td>
                            <td>
                                <form method="POST" action="" class="d-flex align-items-center">
                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                    <select name="status" class="form-select form-select-sm me-2" style="width: 120px;">
                                        <option value="pending" <?php if($req['status']=='pending') echo 'selected'; ?>>Pending</option>
                                        <option value="in_progress" <?php if($req['status']=='in_progress') echo 'selected'; ?>>In Progress</option>
                                        <option value="completed" <?php if($req['status']=='completed') echo 'selected'; ?>>Completed</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                </form>
                            </td>
                            <td><?php echo date('Y-m-d', strtotime($req['created_at'])); ?></td>
                            <td>
                                <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete this request?');">
                                    <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                    <button type="submit" name="delete_request" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
