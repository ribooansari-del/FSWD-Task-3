<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$userId = (int)($_GET['id'] ?? 0);

if ($userId === $_SESSION['user_id']) {
    $_SESSION['error'] = 'You cannot delete yourself.';
} elseif ($userId > 0) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ? AND id != 1");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    
    if (mysqli_stmt_execute($stmt) && mysqli_affected_rows($conn) > 0) {
        $_SESSION['success'] = 'User deleted successfully.';
    } else {
        $_SESSION['error'] = 'Failed to delete user.';
    }
}

header('Location: users.php');
exit();
?>