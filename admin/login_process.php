<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header("Location: login.php?error=Please+fill+in+all+fields");
    exit();
}

// Admin credentials — set via environment variables in production
// (defaults to username: admin, password: admin123 for development)
$admin_user = getenv('ADMIN_USER') ?: 'admin';
$admin_pass = getenv('ADMIN_PASS') ?: 'admin123';

if ($username === $admin_user && $password === $admin_pass) {
    session_regenerate_id(true);
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    header("Location: dashboard.php");
    exit();
}

header("Location: login.php?error=Invalid+username+or+password");
exit();
