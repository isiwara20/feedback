<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration (XAMPP defaults)
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'chandila_feedback');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Get a shared PDO instance.
 */
function get_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        // Connect without dbname and auto-create the database if it doesn't exist
        $serverDsn = sprintf('mysql:host=%s;charset=%s', DB_HOST, DB_CHARSET);
        $serverPdo = new PDO($serverDsn, DB_USER, DB_PASS, $options);
        $serverPdo->exec(
            'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` '
            . 'DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
        );

        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    ensure_schema_and_seed($pdo);
    return $pdo;
}

/**
 * Ensure tables, default admin account (admin / admin123), and sample reviews exist.
 */
function ensure_schema_and_seed(PDO $pdo): void
{
    static $checked = false;
    if ($checked) {
        return;
    }
    $checked = true;

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS `admins` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `username` VARCHAR(50) NOT NULL UNIQUE,
            `password_hash` VARCHAR(255) NOT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS `feedbacks` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `customer_name` VARCHAR(100) NOT NULL,
            `customer_email` VARCHAR(150) DEFAULT NULL,
            `service_type` VARCHAR(100) NOT NULL DEFAULT \'Web Development\',
            `rating` TINYINT UNSIGNED NOT NULL,
            `message` TEXT NOT NULL,
            `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );

    $stmt = $pdo->prepare('SELECT id FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute(['admin']);
    if (!$stmt->fetch()) {
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $insert = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)');
        $insert->execute(['admin', $hash]);
    }

    $count = (int)$pdo->query('SELECT COUNT(*) FROM feedbacks')->fetchColumn();
    if ($count === 0) {
        $insertFb = $pdo->prepare(
            'INSERT INTO feedbacks (customer_name, customer_email, service_type, rating, message) VALUES (?, ?, ?, ?, ?)'
        );
        $samples = [
            ['Rohan Sharma', 'rohan@example.com', 'Custom Website', 5, 'Chandila delivered a fast, modern website for our business ahead of schedule. Their attention to design detail and mobile responsiveness is outstanding.'],
            ['Priya Patel', 'priya@example.com', 'E-Commerce Store', 5, 'Our online store looks incredible and checkout is seamless. Great communication throughout the entire web development process.'],
            ['Vikram Singh', 'vikram@example.com', 'UI/UX Redesign', 4, 'Clean redesign that gave our brand a fresh, professional look. Support team was responsive to every tweak we requested.'],
        ];
        foreach ($samples as $row) {
            $insertFb->execute($row);
        }
    }
}

/**
 * Escape output for safe HTML rendering.
 */
function esc(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * CSRF token helper.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash message helpers.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Check if an admin is logged in.
 */
function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
