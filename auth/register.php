<?php
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? '../admin/dashboard.php' : '../user/dashboard.php'));
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitize($_POST['full_name'] ?? '');
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($fullName) || empty($username) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (strlen($fullName) < 2) {
        $error = 'Full name must be at least 2 characters.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters.';
    } elseif (!validateEmail($email)) {
        $error = 'Please enter a valid email address.';
    } elseif (!validatePassword($password)) {
        $error = 'Password must be 8+ characters with uppercase, lowercase, number, and special character.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif (usernameExists($username)) {
        $error = 'Username already taken.';
    } elseif (emailExists($email)) {
        $error = 'Email already registered.';
    } else {
        $conn = getConnection();
        $hashedPassword = hashPassword($password);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, username, email, password, role_id, status) VALUES (?, ?, ?, ?, 2, 'active')");
        mysqli_stmt_bind_param($stmt, "ssss", $fullName, $username, $email, $hashedPassword);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Account created successfully! You can now <a href="login.php" class="link-teal">login</a>.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task 3 | Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --teal-600: #0d9488; --teal-700: #0f766e;
            --coral-500: #f43f5e;
            --slate-50: #f8fafc; --slate-200: #e2e8f0; --slate-400: #94a3b8; --slate-500: #64748b; --slate-800: #1e293b;
            --green-500: #22c55e; --red-500: #ef4444; --amber-500: #f59e0b;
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
            max-width: 460px;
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
            padding: 0.65rem 0.8rem;
            color: var(--slate-400);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }
        .form-control {
            border: none;
            padding: 0.65rem 0.5rem;
            font-size: 0.9rem;
            width: 100%;
            outline: none;
        }
        .toggle-password {
            background: var(--slate-50);
            border: none;
            padding: 0.65rem 0.8rem;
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
        .btn-register {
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
        .btn-register:hover {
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
        .alert-success {
            background: #dcfce7;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
        .password-strength {
            height: 5px;
            background: var(--slate-200);
            border-radius: 10px;
            margin-top: 0.5rem;
            overflow: hidden;
            display: none;
        }
        .strength-bar {
            height: 100%;
            border-radius: 10px;
            transition: all 0.3s;
            width: 0%;
        }
        .strength-text {
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }
        .match-text {
            font-size: 0.78rem;
            margin-top: 0.25rem;
            display: none;
            font-weight: 500;
        }
        .match-text.show { display: block; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <div class="brand">Task 3<span>.</span></div>
            <h2>Create Account</h2>
            <p>Join Task 3 — it's free</p>
        </div>
        <div class="auth-body">
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
                </div>
            <?php else: ?>
            
            <form method="POST" action="" id="registerForm">
                <!-- Full Name -->
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="full_name" class="form-control" 
                               placeholder="Areeba Ansari" 
                               value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Username -->
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text">@</span>
                        <input type="text" name="username" class="form-control" 
                               placeholder="areebaansari" 
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control" 
                               placeholder="you@example.com" 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                    </div>
                </div>

                <!-- Password with Toggle -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" name="password" id="registerPassword" class="form-control" 
                               placeholder="Min 8 characters" required>
                        <button type="button" class="toggle-password" data-target="registerPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="password-strength" id="strengthBar">
                        <div class="strength-bar" id="strengthFill"></div>
                    </div>
                    <small class="strength-text" id="strengthText"></small>
                </div>

                <!-- Confirm Password with Toggle -->
                <div class="mb-4">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                        <input type="password" name="confirm_password" id="confirmPassword" class="form-control" 
                               placeholder="Re-enter password" required>
                        <button type="button" class="toggle-password" data-target="confirmPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <small class="match-text" id="matchText" style="color: var(--green-500);">
                        <i class="bi bi-check-circle"></i> Passwords match
                    </small>
                </div>

                <button type="submit" class="btn-register mb-3">Create Account</button>
                <p class="text-center mb-0 small text-muted">
                    Already registered? <a href="login.php" class="link-teal">Sign in</a>
                </p>
            </form>
            <?php endif; ?>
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

        // Password Strength Checker
        document.getElementById('registerPassword').addEventListener('input', function() {
            const pw = this.value;
            const bar = document.getElementById('strengthBar');
            const fill = document.getElementById('strengthFill');
            const text = document.getElementById('strengthText');
            
            if (pw.length > 0) {
                bar.style.display = 'block';
                let s = 0;
                if (pw.length >= 8) s++;
                if (pw.length >= 12) s++;
                if (/[a-z]/.test(pw)) s++;
                if (/[A-Z]/.test(pw)) s++;
                if (/[0-9]/.test(pw)) s++;
                if (/[^a-zA-Z0-9]/.test(pw)) s++;
                
                if (s <= 2) {
                    fill.style.width = '33%';
                    fill.style.background = '#ef4444';
                    text.textContent = 'Weak';
                    text.style.color = '#ef4444';
                } else if (s <= 4) {
                    fill.style.width = '66%';
                    fill.style.background = '#f59e0b';
                    text.textContent = 'Medium';
                    text.style.color = '#f59e0b';
                } else {
                    fill.style.width = '100%';
                    fill.style.background = '#22c55e';
                    text.textContent = 'Strong!';
                    text.style.color = '#22c55e';
                }
            } else {
                bar.style.display = 'none';
                text.textContent = '';
            }
        });

        // Password Match Check
        document.getElementById('confirmPassword').addEventListener('input', function() {
            const match = document.getElementById('matchText');
            if (this.value === document.getElementById('registerPassword').value) {
                match.classList.add('show');
            } else {
                match.classList.remove('show');
            }
        });
    </script>
</body>
</html>