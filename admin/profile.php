<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$userId = $_SESSION['user_id'];
$user = getUserById($userId);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $bio = sanitize($_POST['bio'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $profilePicture = $user['profile_picture'];
    
    // Handle file upload
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $uploadResult = uploadProfilePicture($_FILES['profile_picture'], $userId);
        if ($uploadResult['success']) {
            $profilePicture = $uploadResult['filename'];
        } else {
            $error = $uploadResult['message'];
        }
    }
    
    if (empty($error)) {
        $conn = getConnection();
        
        if (!empty($password)) {
            $hashedPassword = hashPassword($password);
            $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, phone=?, bio=?, profile_picture=?, password=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "sssssi", $fullName, $phone, $bio, $profilePicture, $hashedPassword, $userId);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE users SET full_name=?, phone=?, bio=?, profile_picture=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "ssssi", $fullName, $phone, $bio, $profilePicture, $userId);
        }
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['full_name'] = $fullName;
            $_SESSION['profile_picture'] = $profilePicture;
            $_SESSION['success'] = 'Profile updated successfully!';
            header('Location: profile.php');
            exit();
        } else {
            $error = 'Failed to update profile.';
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <img src="../uploads/profiles/<?php echo $user['profile_picture']?:'default.png'; ?>" class="rounded-circle mb-3" width="120" height="120" style="object-fit:cover;border:3px solid var(--teal-600)">
                <h5 class="fw-bold"><?php echo htmlspecialchars($user['full_name']); ?></h5>
                <p class="text-muted small">@<?php echo htmlspecialchars($user['username']); ?></p>
                <span class="badge-role badge-admin">Admin</span>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Edit Profile</div>
            <div class="card-body">
                <?php if($error): ?><div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?></div><?php endif; ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3 text-center">
                        <label class="form-label">Profile Picture</label>
                        <input type="file" name="profile_picture" class="form-control" accept="image/*">
                        <small class="text-muted">Max 5MB | JPG, PNG, GIF</small>
                    </div>
                    <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" required></div>
                    <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>"></div>
                    <div class="mb-3"><label class="form-label">Bio</label><textarea name="bio" class="form-control" rows="3"><?php echo htmlspecialchars($user['bio']); ?></textarea></div>
                    <div class="mb-3"><label class="form-label">New Password (leave blank to keep current)</label><input type="password" name="password" class="form-control"></div>
                    <button type="submit" class="btn btn-primary-custom"><i class="bi bi-check-lg me-2"></i>Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>