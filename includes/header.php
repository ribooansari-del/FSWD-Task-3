<?php require_once __DIR__ . '/session.php'; require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 3 | Backend & Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --teal-50:#f0fdfa;--teal-100:#ccfbf1;--teal-200:#99f6e4;--teal-400:#2dd4bf;
            --teal-600:#0d9488;--teal-700:#0f766e;--teal-800:#115e59;
            --coral-500:#f43f5e;
            --slate-50:#f8fafc;--slate-100:#f1f5f9;--slate-200:#e2e8f0;--slate-300:#cbd5e1;
            --slate-400:#94a3b8;--slate-500:#64748b;--slate-600:#475569;--slate-700:#334155;--slate-800:#1e293b;--slate-900:#0f172a;
            --green-500:#22c55e;--red-500:#ef4444;--amber-500:#f59e0b;
            --font-main:'Plus Jakarta Sans',sans-serif;
        }
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:var(--font-main);background:var(--slate-50);color:var(--slate-800);min-height:100vh;display:flex;flex-direction:column}
        .navbar{background:rgba(255,255,255,0.85)!important;backdrop-filter:blur(20px);border-bottom:1px solid var(--slate-200);padding:.75rem 0;box-shadow:0 1px 3px rgba(0,0,0,.04)}
        .navbar-brand{font-size:1.4rem;font-weight:800;color:var(--teal-700)!important;letter-spacing:-.5px}
        .navbar-brand span{color:var(--coral-500)}
        .nav-link{font-weight:500!important;color:var(--slate-700)!important;padding:.5rem 1rem!important;border-radius:50px;font-size:.9rem}
        .nav-link:hover,.nav-link.active{background:var(--teal-50)!important;color:var(--teal-600)!important}
        .user-avatar{width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid var(--teal-600)}
        .dropdown-menu{border:1px solid var(--slate-200);border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.08);padding:.5rem 0}
        .dropdown-item{padding:.6rem 1.2rem;font-size:.9rem;font-weight:500}
        .dropdown-item:hover{background:var(--teal-50);color:var(--teal-600)}
        .main-content{flex:1;padding:2rem 0}
        .footer{background:white;border-top:1px solid var(--slate-200);padding:1.2rem 0;margin-top:auto}
        .card{border:1px solid var(--slate-200);border-radius:16px;box-shadow:0 1px 3px rgba(0,0,0,.03)}
        .card-header{background:white;border-bottom:1px solid var(--slate-200);border-radius:16px 16px 0 0!important;padding:1rem 1.5rem;font-weight:700}
        .btn-primary-custom{background:var(--teal-600);color:white;border:none;border-radius:50px;padding:.6rem 1.5rem;font-weight:600;font-size:.9rem;transition:all .3s}
        .btn-primary-custom:hover{background:var(--teal-700);transform:translateY(-1px);box-shadow:0 4px 12px rgba(13,148,136,.3);color:white}
        .btn-outline-custom{border:1.5px solid var(--slate-200);background:white;border-radius:50px;padding:.6rem 1.5rem;font-weight:600;font-size:.9rem;color:var(--slate-700)}
        .btn-outline-custom:hover{background:var(--slate-50);border-color:var(--teal-400);color:var(--teal-600)}
        .btn-danger-custom{background:var(--red-500);color:white;border:none;border-radius:50px;padding:.6rem 1.5rem;font-weight:600;font-size:.9rem}
        .btn-danger-custom:hover{background:#dc2626;color:white}
        .table{margin-bottom:0}
        .table th{background:var(--slate-50);font-weight:600;font-size:.8rem;text-transform:uppercase;letter-spacing:.5px;color:var(--slate-500);border-bottom:2px solid var(--slate-200)}
        .table td{vertical-align:middle;font-size:.9rem}
        .form-label{font-weight:600;font-size:.85rem;color:var(--slate-700)}
        .form-control,.form-select{border:1.5px solid var(--slate-200);border-radius:10px;padding:.65rem 1rem;font-size:.9rem}
        .form-control:focus,.form-select:focus{border-color:var(--teal-400);box-shadow:0 0 0 3px rgba(20,184,166,.08)}
        .badge-role{padding:.3rem .8rem;border-radius:50px;font-weight:600;font-size:.75rem}
        .badge-admin{background:#ede9fe;color:#7c3aed}
        .badge-user{background:#dbeafe;color:#2563eb}
        .badge-active{background:#dcfce7;color:#16a34a}
        .badge-inactive{background:#fee2e2;color:#dc2626}
        .stat-card{background:white;border:1px solid var(--slate-200);border-radius:16px;padding:1.5rem;transition:all .3s}
        .stat-card:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(0,0,0,.05)}
        .stat-icon{width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.5rem}
        .stat-icon.teal{background:#ccfbf1;color:#0d9488}
        .stat-icon.purple{background:#ede9fe;color:#7c3aed}
        .stat-icon.green{background:#dcfce7;color:#16a34a}
        .stat-icon.amber{background:#fef3c7;color:#d97706}
        @media(max-width:768px){.main-content{padding:1rem 0}}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?php echo isLoggedIn() ? (isAdmin() ? '../admin/dashboard.php' : '../user/dashboard.php') : '../index.php'; ?>">Task 3<span>.</span></a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':''; ?>" href="../admin/dashboard.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='users.php'?'active':''; ?>" href="../admin/users.php"><i class="bi bi-people me-1"></i>Users</a></li>
                        <li class="nav-item"><a class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=='add-user.php'?'active':''; ?>" href="../admin/add-user.php"><i class="bi bi-person-plus me-1"></i>Add User</a></li>
                    <?php endif; ?>
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                            <img src="../uploads/profiles/<?php echo $_SESSION['profile_picture']??'default.png'; ?>" alt="Avatar" class="user-avatar">
                            <span class="d-none d-md-inline"><?php echo $_SESSION['full_name']; ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?php echo isAdmin()?'../admin/profile.php':'../user/profile.php'; ?>"><i class="bi bi-person"></i> My Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="../auth/login.php"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="../auth/register.php"><i class="bi bi-person-plus me-1"></i>Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="main-content"><div class="container"><?php echo showFlashMessage(); ?> 