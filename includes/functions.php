<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/session.php';

function sanitize($data) {
    return htmlspecialchars(trim(stripslashes($data)), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePassword($password) {
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]{8,}$/', $password);
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function usernameExists($username, $excludeId = null) {
    $conn = getConnection();
    $sql = "SELECT id FROM users WHERE username = ?";
    if ($excludeId) $sql .= " AND id != ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($excludeId) mysqli_stmt_bind_param($stmt, "si", $username, $excludeId);
    else mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    return mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
}

function emailExists($email, $excludeId = null) {
    $conn = getConnection();
    $sql = "SELECT id FROM users WHERE email = ?";
    if ($excludeId) $sql .= " AND id != ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($excludeId) mysqli_stmt_bind_param($stmt, "si", $email, $excludeId);
    else mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    return mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
}

function getUserById($userId) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function getAllUsers() {
    $conn = getConnection();
    $result = mysqli_query($conn, "SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.created_at DESC");
    $users = [];
    while ($row = mysqli_fetch_assoc($result)) $users[] = $row;
    return $users;
}

function getUserCount() {
    $conn = getConnection();
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
    return mysqli_fetch_assoc($result)['count'];
}

function uploadProfilePicture($file, $userId) {
    $targetDir = __DIR__ . '/../uploads/profiles/';
    if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
    
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($fileExtension, $allowedTypes)) {
        return ['success' => false, 'message' => 'Only JPG, JPEG, PNG & GIF allowed.'];
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'File must be less than 5MB.'];
    }
    
    $newFileName = 'user_' . $userId . '_' . time() . '.' . $fileExtension;
    if (move_uploaded_file($file['tmp_name'], $targetDir . $newFileName)) {
        return ['success' => true, 'filename' => $newFileName];
    }
    return ['success' => false, 'message' => 'Upload failed.'];
}

function showFlashMessage() {
    $output = '';
    if (isset($_SESSION['success'])) {
        $output .= '<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i>' . $_SESSION['success'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        $output .= '<div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-2"></i>' . $_SESSION['error'] . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION['error']);
    }
    return $output;
}
?> 