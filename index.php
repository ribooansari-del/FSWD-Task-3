<?php
require_once 'includes/session.php';
if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin/dashboard.php' : 'user/dashboard.php'));
} else {
    header('Location: auth/login.php');
}
exit();
?> 