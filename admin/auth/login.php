<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: ../dashboard.php");
    exit;
}

require_once __DIR__ . "/../../config/db.php";

$error = '';
$loginValue = '';
$hasUsersTable = false;
$tableCheck = $conn->query("SHOW TABLES LIKE 'users'");
$loginColumn = 'username';
$loginLabel = 'Username';
$lockdownFallback = false;

if ($tableCheck !== false) {
    $hasUsersTable = $tableCheck->num_rows > 0;
}

if ($hasUsersTable) {
    $usernameColumnCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'username'");
    $emailColumnCheck = $conn->query("SHOW COLUMNS FROM users LIKE 'email'");
    $hasUsernameColumn = $usernameColumnCheck && $usernameColumnCheck->num_rows > 0;
    $hasEmailColumn = $emailColumnCheck && $emailColumnCheck->num_rows > 0;
    if ($hasUsernameColumn) {
        $loginColumn = 'username';
        $loginLabel = 'Username';
    } elseif ($hasEmailColumn) {
        $loginColumn = 'email';
        $loginLabel = 'Email';
    } else {
        $loginColumn = 'name';
        $loginLabel = 'Name';
    }
} else {
    $lockdownFallback = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginValue = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($loginValue === '' || $password === '') {
        $error = sprintf('%s and password are required.', $loginLabel);
    } elseif ($lockdownFallback) {
        if ($loginValue === 'admin' && $password === 'admin123') {
            $_SESSION['user_id'] = 1;
            $_SESSION['username'] = 'admin';
            header("Location: ../dashboard.php");
            exit;
        }
        $error = 'Invalid fallback credentials.';
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE {$loginColumn} = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $loginValue);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if ($user) {
                $storedPassword = $user['password'];
                if (password_verify($password, $storedPassword) || $password === $storedPassword) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $loginValue;
                    header("Location: ../dashboard.php");
                    exit;
                }
            }

            $error = 'Invalid '.$loginLabel.' or password.';
        } else {
            $error = 'Authentication could not be initialized.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Login | Garments GMS</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
            background: #f4f6f8;
        }
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }
        .login-image-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            overflow: hidden;
        }
        .login-image-section img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .login-form-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #ffffff;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 14px;
            padding: 40px;
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.08);
        }
        .login-card h1 {
            font-size: 1.75rem;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 700;
        }
        .login-card .subtitle {
            font-size: 0.95rem;
            color: #6b7280;
            margin-bottom: 32px;
        }
        .login-card label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #4a4f55;
            font-size: 0.9rem;
        }
        .login-card input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        .login-card input:focus {
            outline: none;
            border-color: #2c3e50;
        }
        .login-card .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
        .login-card .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .login-card .remember-me input[type="checkbox"] {
            width: auto;
            margin: 0;
        }
        .login-card .remember-me label {
            margin: 0;
            font-weight: 400;
            font-size: 0.9rem;
            color: #6b7280;
        }
        .login-card .forgot-password {
            color: #2c3e50;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .login-card .forgot-password:hover {
            text-decoration: underline;
        }
        .login-card button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #2c3e50;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .login-card button:hover {
            background: #1f2b37;
        }
        .login-card .helper {
            margin-top: 20px;
            font-size: 0.85rem;
            color: #6b7280;
            text-align: center;
        }
        .login-card .error {
            background: #fee2e2;
            color: #991b1b;
            border-radius: 6px;
            padding: 12px 14px;
            margin-bottom: 20px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
            }
            .login-image-section {
                display: none;
            }
            .login-form-section {
                padding: 20px;
            }
            .login-card {
                padding: 32px 24px;
            }
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-image-section">
        <img src="../../assets/login-page.jpg" alt="Garment Factory">
    </div>
    <div class="login-form-section">
        <div class="login-card">
            <h1>Sign In</h1>
            <p class="subtitle">Welcome back! Please sign in to your account</p>
            <?php if ($error !== ''): ?>
                <div class="error"><?= htmlspecialchars($error, ENT_QUOTES) ?></div>
            <?php endif; ?>
            <form method="post">
                <label for="login"><?= htmlspecialchars($loginLabel, ENT_QUOTES) ?></label>
                <input id="login" name="login" type="<?= $loginColumn === 'email' ? 'email' : 'text' ?>" value="<?= htmlspecialchars($loginValue, ENT_QUOTES) ?>" placeholder="your@email.com" required autocomplete="<?= $loginColumn === 'email' ? 'email' : 'username' ?>">

                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="••••••••" required autocomplete="current-password">

                <div class="form-options">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Remember me</label>
                    </div>
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>

                <button type="submit">Log in</button>
            </form>
            <p class="helper">
                <?= $hasUsersTable ? 'Use your registered ' . strtolower($loginLabel) . ' to log in.' : 'No users exist in the database. Use admin/admin123.' ?>
            </p>
            <?php if ($hasUsersTable): ?>
                <p class="helper">
                    Forgot credentials? Ask your administrator to reset them in the `users` table.
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>

