<?php
// Must be included AFTER config.php (session already started there)

function requireRole($role) {
    if (empty($_SESSION['user_id']) || $_SESSION['role'] !== $role) {
        header("Location: index.php");
        exit;
    }
}

function currentUserId() {
    return $_SESSION['user_id'] ?? null;
}

function currentUserName() {
    return $_SESSION['name'] ?? '';
}
