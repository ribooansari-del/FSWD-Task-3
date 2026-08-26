<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $roleId = (int)($_POST['role_id'] ?? 2);
    $status = $_POST['status'] ?? 'active';
    
    if (empty($fullName) || empty($username) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (usernameExists($username)) {
        $error = 'Username already exists.';
    } elseif (emailExists($email)) {
        $error = 'Email already exists.';
    } else {
        $conn = getConnection();
        $hashedPassword = hashPassword($password);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, username, email, password, role_id, status) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssis", $fullName, $username, $email, $hashedPassword, $roleId, $status);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = 'User added successfully!';
            header('Location: users.php');
            exit();
        } else {
            $error = 'Failed to add user.';
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">Add New User</div>
            <div class="card-body">
                <?php if($error): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?></div><?php endif; ?>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($_POST['full_name']??''); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($_POST['username']??''); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($_POST['email']??''); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Role</label><select name="role_id" class="form-select"><option value="2">User</option><option value="1">Admin</option></select></div>
                    <div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="active">Active</option><option value="inactive">Inactive</option></select></div>
                    <button type="submit" class="btn btn-primary-custom"><i class="bi bi-person-plus me-2"></i>Add User</button>
                    <a href="users.php" class="btn btn-outline-custom ms-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>