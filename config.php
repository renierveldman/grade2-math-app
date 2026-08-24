<?php
// ------------------------------------------------------------------
// Database connection settings
// MAMP defaults: host 'localhost', socket sometimes needed on Mac.
// If you get a "No such file or directory" error connecting, try
// host = "127.0.0.1" and port = "8889" (MAMP's default MySQL port).
// ------------------------------------------------------------------
$DB_HOST = "localhost";
$DB_PORT = "8889";      // MAMP default MySQL port
$DB_NAME = "mathapp";
$DB_USER = "root";
$DB_PASS = "root";      // MAMP default password is "root"

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage() .
        "<br><br>Check config.php - make sure MAMP is running and the " .
        "'mathapp' database has been created and imported from schema.sql.");
}

session_start();
