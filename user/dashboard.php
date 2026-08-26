<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$user = getUserById($_SESSION['user_id']);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">User Dashboard</h4>
        <p class="text-muted mb-0">Welcome back, <?php echo $_SESSION['full_name']; ?></p>
    </div>
</div>

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <img src="../uploads/profiles/<?php echo $user['profile_picture']?:'default.png'; ?>" class="rounded-circle mb-3" width="100" height="100" style="object-fit:cover;border:3px solid var(--teal-600)">
                <h5 class="fw-bold"><?php echo htmlspecialchars($user['full_name']); ?></h5>
                <p class="text-muted small">@<?php echo htmlspecialchars($user['username']); ?></p>
                <span class="badge-role badge-user">User</span>
                <p class="mt-2 small text-muted"><?php echo htmlspecialchars($user['bio'] ?: 'No bio added yet.'); ?></p>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Account Information</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><td class="fw-semibold" width="150">Full Name</td><td><?php echo htmlspecialchars($user['full_name']); ?></td></tr>
                    <tr><td class="fw-semibold">Username</td><td>@<?php echo htmlspecialchars($user['username']); ?></td></tr>
                    <tr><td class="fw-semibold">Email</td><td><?php echo htmlspecialchars($user['email']); ?></td></tr>
                    <tr><td class="fw-semibold">Phone</td><td><?php echo htmlspecialchars($user['phone'] ?: 'N/A'); ?></td></tr>
                    <tr><td class="fw-semibold">Member Since</td><td><?php echo date('F d, Y', strtotime($user['created_at'])); ?></td></tr>
                    <tr><td class="fw-semibold">Last Login</td><td><?php echo $user['last_login'] ? date('F d, Y h:i A', strtotime($user['last_login'])) : 'N/A'; ?></td></tr>
                </table>
                <a href="profile.php" class="btn btn-primary-custom"><i class="bi bi-pencil me-2"></i>Edit Profile</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?> 