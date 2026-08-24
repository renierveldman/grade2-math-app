<?php
require 'config.php';
require 'includes/auth.php';
require 'includes/generate_questions.php';
requireRole('child');

$child_id = currentUserId();
$assignment_id = $_POST['assignment_id'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM assignments WHERE id = ? AND child_id = ?");
$stmt->execute([$assignment_id, $child_id]);
$assignment = $stmt->fetch();

if (!$assignment) {
    header("Location: practice.php");
    exit;
}

$questions = generate_questions($assignment['type'], (int)$assignment['param'], (int)$assignment['question_count']);

$pdo->beginTransaction();

$stmt = $pdo->prepare("INSERT INTO attempts (assignment_id, total) VALUES (?, ?)");
$stmt->execute([$assignment_id, count($questions)]);
$attempt_id = $pdo->lastInsertId();

$stmt = $pdo->prepare(
    "INSERT INTO attempt_questions (attempt_id, position, question_text, correct_answer) VALUES (?, ?, ?, ?)"
);
foreach ($questions as $i => $q) {
    $stmt->execute([$attempt_id, $i + 1, $q['text'], $q['answer']]);
}

$pdo->commit();

header("Location: attempt.php?attempt_id=$attempt_id&position=1");
exit;
