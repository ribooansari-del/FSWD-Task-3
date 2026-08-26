<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? '../admin/dashboard.php' : '../user/dashboard.php'));
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif (!validateEmail($email)) {
        $error = 'Please enter a valid email address.';
    } else {
        $conn = getConnection();
        $stmt = mysqli_prepare($conn, 
            "SELECT u.*, r.role_name FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ? AND u.status = 'active'"
        );
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            if (verifyPassword($password, $user['password'])) {
                setUserSession($user);
                
                $updateStmt = mysqli_prepare($conn, "UPDATE users SET last_login = NOW() WHERE id = ?");
                mysqli_stmt_bind_param($updateStmt, "i", $user['id']);
                mysqli_stmt_execute($updateStmt);
                
                $logStmt = mysqli_prepare($conn, "INSERT INTO login_logs (user_id, ip_address, status) VALUES (?, ?, 'success')");
                $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
                mysqli_stmt_bind_param($logStmt, "is", $user['id'], $ip);
                mysqli_stmt_execute($logStmt);
                
                header('Location: ' . ($user['role_name'] === 'admin' ? '../admin/dashboard.php' : '../user/dashboard.php'));
                exit();
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Invalid email or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 3 | Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --teal-600: #0d9488; --teal-700: #0f766e;
            --coral-500: #f43f5e;
            --slate-50: #f8fafc; --slate-200: #e2e8f0; --slate-400: #94a3b8; --slate-500: #64748b; --slate-800: #1e293b;
            --font-main: 'Plus Jakarta Sans', sans-serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: var(--font-main);
            background: linear-gradient(180deg, #f0fdfa 0%, #ffffff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-card {
            background: white;
            border: 1px solid var(--slate-200);
            border-radius: 20px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 420px;
            animation: slideUp 0.5s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .auth-header {
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid var(--slate-200);
        }
        .brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--teal-700);
            margin-bottom: 0.5rem;
        }
        .brand span { color: var(--coral-500); }
        .auth-header h2 {
            font-weight: 700;
            color: var(--slate-800);
            font-size: 1.5rem;
        }
        .auth-header p {
            color: var(--slate-500);
            font-size: 0.9rem;
            margin: 0;
        }
        .auth-body { padding: 2rem; }
        .form-label {
            font-weight: 600;
            font-size: 0.82rem;
            color: var(--slate-800);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.35rem;
        }
        .input-group {
            display: flex;
            border: 1.5px solid var(--slate-200);
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.2s ease;
        }
        .input-group:focus-within {
            border-color: var(--teal-600);
            box-shadow: 0 0 0 3px rgba(13,148,136,0.08);
        }
        .input-group-text {
            background: var(--slate-50);
            border: none;
            padding: 0.7rem 0.8rem;
            color: var(--slate-400);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }
        .form-control {
            border: none;
            padding: 0.7rem 0.5rem;
            font-size: 0.95rem;
            width: 100%;
            outline: none;
        }
        .toggle-password {
            background: var(--slate-50);
            border: none;
            padding: 0.7rem 0.8rem;
            color: var(--slate-400);
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }
        .toggle-password:hover {
            color: var(--slate-700);
            background: #e2e8f0;
        }
        .btn-login {
            background: var(--teal-600);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.75rem;
            font-weight: 600;
            font-size: 0.95rem;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: var(--teal-700);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(13,148,136,0.3);
        }
        .link-teal {
            color: var(--teal-600);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .link-teal:hover { color: var(--teal-700); }
        .mb-3 { margin-bottom: 1rem; }
        .mb-4 { margin-bottom: 1.5rem; }
        .text-center { text-align: center; }
        .text-muted { color: var(--slate-500); }
        .small { font-size: 0.85rem; }
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        .alert-danger {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <div class="brand">Task 3<span>.</span></div>
            <h2>Welcome Back</h2>
            <p>Sign in to your account</p>
        </div>
        <div class="auth-body">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <!-- Email Field -->
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" 
                               placeholder="you@example.com" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Password Field with Toggle -->
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="loginPassword" class="form-control" 
                               placeholder="••••••••" required>
                        <button type="button" class="toggle-password" data-target="loginPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login mb-3">Sign In</button>
                <p class="text-center mb-0 small text-muted">
                    Don't have an account? <a href="register.php" class="link-teal">Register</a>
                </p>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password Toggle Feature
        document.querySelectorAll('.toggle-password').forEach(btn => {
            btn.addEventListener('click', function() {
                const input = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');
                if (input) {
                    const isPassword = input.type === 'password';
                    input.type = isPassword ? 'text' : 'password';
                    icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                }
            });
        });
    </script>
</body>
</html>