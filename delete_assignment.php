<?php
require 'config.php';
require 'includes/auth.php';
requireRole('parent');

$assignment_id = $_POST['assignment_id'] ?? '';

$stmt = $pdo->prepare("SELECT id FROM assignments WHERE id = ?");
$stmt->execute([$assignment_id]);
if (!$stmt->fetch()) {
    header("Location: dashboard.php");
    exit;
}

$pdo->beginTransaction();

$stmt = $pdo->prepare("
    DELETE aq FROM attempt_questions aq
    JOIN attempts att ON att.id = aq.attempt_id
    WHERE att.assignment_id = ?
");
$stmt->execute([$assignment_id]);

$stmt = $pdo->prepare("DELETE FROM attempts WHERE assignment_id = ?");
$stmt->execute([$assignment_id]);

$stmt = $pdo->prepare("DELETE FROM assignments WHERE id = ?");
$stmt->execute([$assignment_id]);

$pdo->commit();

header("Location: dashboard.php");
exit;
