<?php
require 'config.php';
require 'includes/auth.php';
requireRole('parent');

$child_id = $_POST['child_id'] ?? '';
$type = $_POST['type'] ?? '';
$param = $_POST['param'] ?? '';
$question_count = $_POST['question_count'] ?? 10;
$due_date = $_POST['due_date'] ?: null;

if (!in_array($type, ['multiplication', 'combination'], true)) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'child'");
$stmt->execute([$child_id]);
if (!$stmt->fetch()) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare(
    "INSERT INTO assignments (child_id, type, param, question_count, due_date) VALUES (?, ?, ?, ?, ?)"
);
$stmt->execute([$child_id, $type, (int)$param, (int)$question_count, $due_date]);

header("Location: dashboard.php");
exit;
