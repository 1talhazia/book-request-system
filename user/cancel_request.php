<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
checkAuth();
checkRole('user');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Ensure the request belongs to the user and is pending
    $stmt = $pdo->prepare("DELETE FROM book_requests WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$id, $user_id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['message'] = "Request cancelled successfully.";
    } else {
        $_SESSION['message'] = "Could not cancel request. It may no longer be pending or doesn't belong to you.";
    }
}

header('Location: dashboard.php');
exit;
?>
