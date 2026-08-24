<?php
require 'config.php';
require 'includes/auth.php';
requireRole('child');

$child_id = currentUserId();
$attempt_id = $_GET['attempt_id'] ?? '';

$stmt = $pdo->prepare("
    SELECT att.* FROM attempts att
    JOIN assignments a ON a.id = att.assignment_id
    WHERE att.id = ? AND a.child_id = ?
");
$stmt->execute([$attempt_id, $child_id]);
$attempt = $stmt->fetch();

if (!$attempt || !$attempt['finished_at']) {
    header("Location: practice.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM attempt_questions WHERE attempt_id = ? ORDER BY position");
$stmt->execute([$attempt_id]);
$questions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Math Practice - Results</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <span>Hi, <?= htmlspecialchars(currentUserName()) ?></span>
        <a href="logout.php">Log out</a>
    </nav>
    <div class="card">
        <h1>Score: <?= (int)$attempt['score'] ?>/<?= (int)$attempt['total'] ?></h1>
        <table>
            <tr>
                <th>Question</th>
                <th>Your Answer</th>
                <th>Correct Answer</th>
            </tr>
            <?php foreach ($questions as $q): ?>
                <tr class="<?= $q['is_correct'] ? 'correct' : 'wrong' ?>">
                    <td><?= htmlspecialchars($q['question_text']) ?></td>
                    <td><?= (int)$q['given_answer'] ?></td>
                    <td><?= (int)$q['correct_answer'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <a class="btn" href="practice.php">Back to Assignments</a>
    </div>
</body>
</html>
