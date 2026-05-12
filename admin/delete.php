<?php
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require '../config/db.php';

// Allow POST only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    header('Location: dashboard.php');
    exit;
}

// Delete safely
$stmt = $pdo->prepare("DELETE FROM contact_leads WHERE id = ?");
$stmt->execute([$id]);

header('Location: dashboard.php');
exit;
?>