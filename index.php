<?php
require 'config.php';
$users = $pdo->query("SELECT id, name, role FROM users ORDER BY role DESC, name")->fetchAll();
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Math Practice - Log In</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Math Practice</h1>
    <div class="card">
        <form method="post" action="login.php">
            <p>Who are you?</p>
            <select name="user_id" required>
                <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>">
                        <?= htmlspecialchars($u['name']) ?> (<?= $u['role'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <br>
            <input type="password" name="pin" placeholder="PIN" required>
            <br>
            <?php if ($error === '1'): ?>
                <p style="color:#c0392b;">Wrong PIN, try again.</p>
            <?php endif; ?>
            <button class="btn" type="submit">Log In</button>
        </form>
    </div>
</body>
</html>
