<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    set_flash('error', 'Invalid form submission. Please try again.');
    header('Location: index.php#leave-feedback');
    exit;
}

$name    = trim((string)($_POST['customer_name'] ?? ''));
$email   = trim((string)($_POST['customer_email'] ?? ''));
$service = trim((string)($_POST['service_type'] ?? 'Web Development'));
$rating  = (int)($_POST['rating'] ?? 0);
$message = trim((string)($_POST['message'] ?? ''));

$allowedServices = [
    'Custom Website',
    'E-Commerce Store',
    'Web Application',
    'UI/UX Redesign',
    'Landing Page',
    'Website Maintenance',
];
if (!in_array($service, $allowedServices, true)) {
    $service = 'Custom Website';
}

if ($name === '' || mb_strlen($name) > 100) {
    set_flash('error', 'Please enter your name (maximum 100 characters).');
    header('Location: index.php#leave-feedback');
    exit;
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Please enter a valid email address or leave it blank.');
    header('Location: index.php#leave-feedback');
    exit;
}

if ($rating < 1 || $rating > 5) {
    set_flash('error', 'Please select a star rating between 1 and 5.');
    header('Location: index.php#leave-feedback');
    exit;
}

if ($message === '' || mb_strlen($message) < 5 || mb_strlen($message) > 1500) {
    set_flash('error', 'Please write a review between 5 and 1,500 characters.');
    header('Location: index.php#leave-feedback');
    exit;
}

try {
    $pdo = get_db();
    $stmt = $pdo->prepare(
        'INSERT INTO feedbacks (customer_name, customer_email, service_type, rating, message)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $name,
        $email !== '' ? $email : null,
        $service,
        $rating,
        $message,
    ]);

    set_flash('success', 'Thank you, ' . $name . '! Your feedback has been published.');
    header('Location: index.php#reviews');
    exit;
} catch (Throwable $e) {
    set_flash('error', 'Could not save your feedback. Please make sure the database is set up in phpMyAdmin.');
    header('Location: index.php#leave-feedback');
    exit;
}
