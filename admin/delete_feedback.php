<?php
declare(strict_types=1);
require_once __DIR__ . '/../config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid security token. Please try again.');
    header('Location: dashboard.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'Invalid review ID.');
    header('Location: dashboard.php');
    exit;
}

try {
    $pdo = get_db();
    $stmt = $pdo->prepare('DELETE FROM feedbacks WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Review deleted successfully.');
    } else {
        set_flash('error', 'Review not found.');
    }
} catch (Throwable $e) {
    set_flash('error', 'Could not delete the review. Please try again.');
}

header('Location: dashboard.php');
exit;
