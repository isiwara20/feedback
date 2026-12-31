<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';

if (is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $error = 'Please enter both username and password.';
        } else {
            try {
                $pdo = get_db();
                $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
                $stmt->execute([$username]);
                $admin = $stmt->fetch();

                if ($admin && password_verify($password, $admin['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = (int)$admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    header('Location: dashboard.php');
                    exit;
                }

                $error = 'Invalid username or password.';
            } catch (Throwable $e) {
                $error = 'Database connection error. Please import database.sql in phpMyAdmin and start MySQL in XAMPP.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Chandila Web Development</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="../assets/images/favicon.svg" type="image/svg+xml">
    <link rel="icon" href="../assets/images/favicon-32.png" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="../assets/images/apple-touch-icon.png" sizes="180x180">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('chandila-theme');
                if (t !== 'light' && t !== 'dark') {
                    t = (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@500;600;700;800&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
    <div class="bg-grid" aria-hidden="true"></div>
    <div class="bg-glow" aria-hidden="true"></div>
    <div class="auth-theme-wrap">
        <button type="button" class="theme-toggle" data-theme-toggle aria-label="Switch theme">
            <svg class="icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"></path></svg>
            <svg class="icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 14.3A8.5 8.5 0 0 1 9.7 3 7 7 0 1 0 21 14.3z"></path></svg>
        </button>
    </div>
    <div class="auth-card card">
        <a href="../index.php" class="auth-logo-link">
            <img src="../assets/images/logo-light.png" alt="Chandila Logo" class="auth-logo" data-logo-light="../assets/images/logo-light.png" data-logo-dark="../assets/images/logo-dark.png">
        </a>
        <h1>Admin login</h1>
        <p class="auth-subtitle">Manage reviews in one clean workspace.</p>

        <?php if ($error): ?>
            <div class="alert alert-error" role="alert"><?= esc($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()) ?>">

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" autocomplete="username" placeholder="admin" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="current-password" placeholder="Enter password" required>
            </div>

            <button type="submit" class="btn btn-gold btn-block">Sign In</button>
        </form>

        <div class="auth-footer">
            <a href="../index.php">&larr; Back to Customer Reviews</a>
        </div>
    </div>
    <script src="../assets/js/theme.js"></script>
</body>
</html>
