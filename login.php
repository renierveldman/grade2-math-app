<?php
require 'config.php';

$user_id = $_POST['user_id'] ?? '';
$pin = $_POST['pin'] ?? '';

$stmt = $pdo->prepare("SELECT id, name, role, pin FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user || $user['pin'] !== $pin) {
    header("Location: index.php?error=1");
    exit;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['name'] = $user['name'];

if ($user['role'] === 'parent') {
    header("Location: dashboard.php");
} else {
    header("Location: practice.php");
}
exit;
