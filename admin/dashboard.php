<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$totalUsers = getUserCount();
$conn = getConnection();
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE status='active'");
$activeUsers = mysqli_fetch_assoc($result)['count'];
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM login_logs WHERE DATE(login_time) = CURDATE()");
$todayLogins = mysqli_fetch_assoc($result)['count'];
$recentUsers = mysqli_query($conn, "SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id ORDER BY u.created_at DESC LIMIT 5");
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Admin Dashboard</h4>
        <p class="text-muted mb-0">Welcome back, <?php echo $_SESSION['full_name']; ?></p>
    </div>
    <a href="add-user.php" class="btn btn-primary-custom"><i class="bi bi-person-plus me-2"></i>Add New User</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6"><div class="stat-card"><div class="d-flex justify-content-between align-items-start"><div><small class="text-muted">Total Users</small><h3 class="fw-bold mb-0"><?php echo $totalUsers; ?></h3></div><div class="stat-icon teal"><i class="bi bi-people-fill"></i></div></div></div></div>
    <div class="col-md-3 col-6"><div class="stat-card"><div class="d-flex justify-content-between align-items-start"><div><small class="text-muted">Active Users</small><h3 class="fw-bold mb-0"><?php echo $activeUsers; ?></h3></div><div class="stat-icon green"><i class="bi bi-person-check-fill"></i></div></div></div></div>
    <div class="col-md-3 col-6"><div class="stat-card"><div class="d-flex justify-content-between align-items-start"><div><small class="text-muted">Today Logins</small><h3 class="fw-bold mb-0"><?php echo $todayLogins; ?></h3></div><div class="stat-icon purple"><i class="bi bi-box-arrow-in-right"></i></div></div></div></div>
    <div class="col-md-3 col-6"><div class="stat-card"><div class="d-flex justify-content-between align-items-start"><div><small class="text-muted">Roles</small><h3 class="fw-bold mb-0">2</h3></div><div class="stat-icon amber"><i class="bi bi-shield-check"></i></div></div></div></div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center"><span>Recent Users</span><a href="users.php" class="btn btn-outline-custom btn-sm">View All</a></div>
    <div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>User</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th></tr></thead><tbody>
        <?php while($user = mysqli_fetch_assoc($recentUsers)): ?>
        <tr>
            <td><div class="d-flex align-items-center gap-2"><img src="../uploads/profiles/<?php echo $user['profile_picture']?:'default.png'; ?>" class="rounded-circle" width="32" height="32" style="object-fit:cover"><span class="fw-medium"><?php echo htmlspecialchars($user['full_name']); ?></span></div></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><span class="badge-role <?php echo $user['role_name']==='admin'?'badge-admin':'badge-user'; ?>"><?php echo ucfirst($user['role_name']); ?></span></td>
            <td><span class="badge-role <?php echo $user['status']==='active'?'badge-active':'badge-inactive'; ?>"><?php echo ucfirst($user['status']); ?></span></td>
            <td><small class="text-muted"><?php echo date('M d, Y',strtotime($user['created_at'])); ?></small></td>
        </tr>
        <?php endwhile; ?>
    </tbody></table></div></div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>