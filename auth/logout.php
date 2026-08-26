<?php
require_once __DIR__ . '/../includes/session.php';
destroyUserSession();
header('Location: login.php');
exit();
?>