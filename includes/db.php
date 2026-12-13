<?php
// DATABASE CONNECTION (leader only).
// Include this file only in pages that need the database:
//   require_once 'includes/db.php';   then use $pdo

if (!file_exists(__DIR__ . '/../config.php')) {
    die('config.php is missing. Copy config.sample.php to config.php first.');
}
require __DIR__ . '/../config.php';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('Could not connect to the database. Is MySQL running in XAMPP?');
}
