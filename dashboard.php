<?php
require 'config.php';
require 'includes/auth.php';
requireRole('parent');

$children = $pdo->query("SELECT id, name FROM users WHERE role = 'child' ORDER BY name")->fetchAll();

$assignments = $pdo->query("
    SELECT a.id, a.type, a.param, a.question_count, a.due_date, u.name AS child_name,
           (SELECT att.score FROM attempts att
             WHERE att.assignment_id = a.id AND att.finished_at IS NOT NULL
             ORDER BY att.finished_at DESC LIMIT 1) AS last_score,
           (SELECT att.total FROM attempts att
             WHERE att.assignment_id = a.id AND att.finished_at IS NOT NULL
             ORDER BY att.finished_at DESC LIMIT 1) AS last_total
    FROM assignments a
    JOIN users u ON u.id = a.child_id
    ORDER BY a.due_date IS NULL, a.due_date, a.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Math Practice - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <span>Hi, <?= htmlspecialchars(currentUserName()) ?></span>
        <a href="logout.php">Log out</a>
    </nav>
    <h1>Parent Dashboard</h1>

    <div class="card">
        <h2>New Assignment</h2>
        <form method="post" action="new_assignment.php">
            <select name="child_id" required>
                <?php foreach ($children as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <br>
            <select name="type" required>
                <option value="multiplication">Multiplication table</option>
                <option value="combination">Number combinations (a + ? = sum)</option>
            </select>
            <br>
            <input type="number" name="param" placeholder="Table number or target sum" min="1" max="100" required>
            <br>
            <input type="number" name="question_count" placeholder="Number of questions" min="1" max="50" value="10" required>
            <br>
            <input type="date" name="due_date">
            <br>
            <button class="btn" type="submit">Assign</button>
        </form>
    </div>

    <div class="card">
        <h2>Assignments</h2>
        <?php if (!$assignments): ?>
            <p>No assignments yet.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Child</th>
                    <th>Task</th>
                    <th>Questions</th>
                    <th>Due</th>
                    <th>Last Score</th>
                    <th></th>
                </tr>
                <?php foreach ($assignments as $a): ?>
                    <tr>
                        <td><?= htmlspecialchars($a['child_name']) ?></td>
                        <td>
                            <?php if ($a['type'] === 'multiplication'): ?>
                                <?= (int)$a['param'] ?>x table
                            <?php else: ?>
                                Sums to <?= (int)$a['param'] ?>
                            <?php endif; ?>
                        </td>
                        <td><?= (int)$a['question_count'] ?></td>
                        <td><?= $a['due_date'] ? htmlspecialchars($a['due_date']) : '—' ?></td>
                        <td>
                            <?= $a['last_score'] !== null ? (int)$a['last_score'] . '/' . (int)$a['last_total'] : 'Not attempted' ?>
                        </td>
                        <td>
                            <form method="post" action="delete_assignment.php" onsubmit="return confirm('Delete this assignment and its attempts?');">
                                <input type="hidden" name="assignment_id" value="<?= $a['id'] ?>">
                                <button class="btn btn-secondary" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
