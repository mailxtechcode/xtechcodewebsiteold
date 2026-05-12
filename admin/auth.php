<?php
session_start();

require '../config/admin.php';

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validate credentials
if (
    $username === ADMIN_USERNAME &&
    password_verify($password, ADMIN_PASSWORD)
) {
    // Successful login
    $_SESSION['admin_logged_in'] = true;
    header('Location: dashboard.php');
    exit;
}

// Failed login
header('Location: login.php?error=1');
exit;
