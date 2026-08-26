<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();

$users = getAllUsers();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">User Management</h4>
    <a href="add-user.php" class="btn btn-primary-custom"><i class="bi bi-person-plus me-2"></i>Add New User</a>
</div>

<div class="card">
    <div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>#</th><th>User</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr></thead><tbody>
        <?php $i=1; foreach($users as $user): ?>
        <tr>
            <td><?php echo $i++; ?></td>
            <td><div class="d-flex align-items-center gap-2"><img src="../uploads/profiles/<?php echo $user['profile_picture']?:'default.png'; ?>" class="rounded-circle" width="32" height="32" style="object-fit:cover"><span class="fw-medium"><?php echo htmlspecialchars($user['full_name']); ?></span></div></td>
            <td>@<?php echo htmlspecialchars($user['username']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><span class="badge-role <?php echo $user['role_name']==='admin'?'badge-admin':'badge-user'; ?>"><?php echo ucfirst($user['role_name']); ?></span></td>
            <td><span class="badge-role <?php echo $user['status']==='active'?'badge-active':'badge-inactive'; ?>"><?php echo ucfirst($user['status']); ?></span></td>
            <td><small class="text-muted"><?php echo date('M d, Y',strtotime($user['created_at'])); ?></small></td>
            <td>
                <a href="edit-user.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-custom me-1"><i class="bi bi-pencil"></i></a>
                <button onclick="confirmDelete(<?php echo $user['id']; ?>,'<?php echo htmlspecialchars($user['full_name']); ?>')" class="btn btn-sm btn-danger-custom"><i class="bi bi-trash"></i></button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody></table></div></div>
</div>

<script>
function confirmDelete(id,name){
    if(confirm('Are you sure you want to delete user: '+name+'?\nThis action cannot be undone.')){
        window.location.href='delete-user.php?id='+id;
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>