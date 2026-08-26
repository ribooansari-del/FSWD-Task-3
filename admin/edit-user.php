<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$userId = (int)($_GET['id'] ?? 0);
$user = getUserById($userId);

if (!$user) {
    $_SESSION['error'] = 'User not found.';
    header('Location: users.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $roleId = (int)($_POST['role_id'] ?? 2);
    $status = $_POST['status'] ?? 'active';
    $password = $_POST['password'] ?? '';
    
    if (empty($fullName) || empty($username) || empty($email)) {
        $error = 'Please fill in all required fields.';
    } elseif (usernameExists($username, $userId)) {
        $error = 'Username already exists.';
    } elseif (emailExists($email, $userId)) {
        $error = 'Email already exists.';
    } else {
        $conn = getConnection();
        
        if (!empty($password)) {
            $hashedPassword = hashPassword($password);
            $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, username=?, email=?, password=?, role_id=?, status=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssssisi", $fullName, $username, $email, $hashedPassword, $roleId, $status, $userId);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, username=?, email=?, role_id=?, status=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssisi", $fullName, $username, $email, $roleId, $status, $userId);
        }
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = 'User updated successfully!';
            header('Location: users.php');
            exit();
        } else {
            $error = 'Failed to update user.';
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Edit User: <?php echo htmlspecialchars($user['full_name']); ?></div>
            <div class="card-body">
                <?php if($error): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?></div><?php endif; ?>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($_POST['full_name']??$user['full_name']); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($_POST['username']??$user['username']); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($_POST['email']??$user['email']); ?>" required></div>
                    <div class="mb-3"><label class="form-label">New Password (leave blank to keep current)</label><input type="password" name="password" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Role</label><select name="role_id" class="form-select"><option value="2" <?php echo $user['role_id']==2?'selected':''; ?>>User</option><option value="1" <?php echo $user['role_id']==1?'selected':''; ?>>Admin</option></select></div>
                    <div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active" <?php echo $user['status']=='active'?'selected':''; ?>>Active</option><option value="inactive" <?php echo $user['status']=='inactive'?'selected':''; ?>>Inactive</option></select></div>
                    <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-lg me-2"></i>Update User</button>
                    <a href="users.php" class="btn btn-outline-custom ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>