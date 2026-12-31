<?php
require __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!empty($_POST['website'])) {
    header('Location: index.php?sent=1#contact');
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || mb_strlen($name) > 100 || mb_strlen($message) > 2000) {
    header('Location: index.php?error=1#contact');
    exit;
}

$stmt = $db->prepare('INSERT INTO contact (c_name, c_email, c_message) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $name, $email, $message);
$stmt->execute();

header('Location: index.php?sent=1#contact');
exit;