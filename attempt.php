<?php
require 'config.php';
require 'includes/auth.php';
requireRole('child');

$child_id = currentUserId();
$attempt_id = $_GET['attempt_id'] ?? ($_POST['attempt_id'] ?? '');

// Make sure this attempt belongs to the logged-in child.
$stmt = $pdo->prepare("
    SELECT att.* FROM attempts att
    JOIN assignments a ON a.id = att.assignment_id
    WHERE att.id = ? AND a.child_id = ?
");
$stmt->execute([$attempt_id, $child_id]);
$attempt = $stmt->fetch();

if (!$attempt) {
    header("Location: practice.php");
    exit;
}

if ($attempt['finished_at']) {
    header("Location: result.php?attempt_id=$attempt_id");
    exit;
}

// Handle an answer submission for the current question.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['position'], $_POST['answer'])) {
    $position = (int)$_POST['position'];
    $given = (int)$_POST['answer'];

    $stmt = $pdo->prepare("SELECT * FROM attempt_questions WHERE attempt_id = ? AND position = ?");
    $stmt->execute([$attempt_id, $position]);
    $question = $stmt->fetch();

    if ($question && $question['given_answer'] === null) {
        $is_correct = ($given === (int)$question['correct_answer']) ? 1 : 0;
        $stmt = $pdo->prepare(
            "UPDATE attempt_questions SET given_answer = ?, is_correct = ? WHERE id = ?"
        );
        $stmt->execute([$given, $is_correct, $question['id']]);
    }

    $next_position = $position + 1;

    if ($next_position > (int)$attempt['total']) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM attempt_questions WHERE attempt_id = ? AND is_correct = 1");
        $stmt->execute([$attempt_id]);
        $score = (int)$stmt->fetchColumn();

        $stmt = $pdo->prepare("UPDATE attempts SET finished_at = NOW(), score = ? WHERE id = ?");
        $stmt->execute([$score, $attempt_id]);

        header("Location: result.php?attempt_id=$attempt_id");
        exit;
    }

    header("Location: attempt.php?attempt_id=$attempt_id&position=$next_position");
    exit;
}

$position = (int)($_GET['position'] ?? 1);

$stmt = $pdo->prepare("SELECT * FROM attempt_questions WHERE attempt_id = ? AND position = ?");
$stmt->execute([$attempt_id, $position]);
$question = $stmt->fetch();

if (!$question) {
    header("Location: practice.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Math Practice - Question <?= $position ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <span>Hi, <?= htmlspecialchars(currentUserName()) ?></span>
        <a href="logout.php">Log out</a>
    </nav>
    <div class="card">
        <p class="progress">Question <?= $position ?> of <?= (int)$attempt['total'] ?></p>
        <p class="question"><?= htmlspecialchars($question['question_text']) ?></p>
        <form method="post" action="attempt.php">
            <input type="hidden" name="attempt_id" value="<?= $attempt_id ?>">
            <input type="hidden" name="position" value="<?= $position ?>">
            <input type="number" name="answer" required autofocus>
            <br>
            <button class="btn" type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
