<?php
require 'config.php';
require 'includes/auth.php';
requireRole('child');

$child_id = currentUserId();

$assignments = $pdo->prepare("
    SELECT a.id, a.type, a.param, a.question_count, a.due_date,
           (SELECT att.id FROM attempts att
             WHERE att.assignment_id = a.id AND att.finished_at IS NOT NULL
             ORDER BY att.finished_at DESC LIMIT 1) AS last_attempt_id,
           (SELECT att.score FROM attempts att
             WHERE att.assignment_id = a.id AND att.finished_at IS NOT NULL
             ORDER BY att.finished_at DESC LIMIT 1) AS last_score,
           (SELECT att.total FROM attempts att
             WHERE att.assignment_id = a.id AND att.finished_at IS NOT NULL
             ORDER BY att.finished_at DESC LIMIT 1) AS last_total
    FROM assignments a
    WHERE a.child_id = ?
    ORDER BY a.due_date IS NULL, a.due_date, a.created_at DESC
");
$assignments->execute([$child_id]);
$assignments = $assignments->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Math Practice</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <span>Hi, <?= htmlspecialchars(currentUserName()) ?></span>
        <a href="logout.php">Log out</a>
    </nav>
    <h1>My Assignments</h1>

    <?php if (!$assignments): ?>
        <div class="card"><p>No assignments yet. Ask a parent to give you one!</p></div>
    <?php else: ?>
        <?php foreach ($assignments as $a): ?>
            <div class="card">
                <p>
                    <?php if ($a['type'] === 'multiplication'): ?>
                        <?= (int)$a['param'] ?>x table — <?= (int)$a['question_count'] ?> questions
                    <?php else: ?>
                        Number combos to <?= (int)$a['param'] ?> — <?= (int)$a['question_count'] ?> questions
                    <?php endif; ?>
                </p>
                <?php if ($a['due_date']): ?>
                    <p class="progress">Due <?= htmlspecialchars($a['due_date']) ?></p>
                <?php endif; ?>
                <?php if ($a['last_score'] !== null): ?>
                    <p>Last score: <?= (int)$a['last_score'] ?>/<?= (int)$a['last_total'] ?></p>
                <?php endif; ?>
                <form method="post" action="start_attempt.php">
                    <input type="hidden" name="assignment_id" value="<?= $a['id'] ?>">
                    <button class="btn" type="submit">
                        <?= $a['last_score'] !== null ? 'Try Again' : 'Start' ?>
                    </button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
