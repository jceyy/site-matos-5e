<?php
// Read DB credentials from environment variables (works well with Docker)
$db_host = getenv('DB_HOST') ?: '127.0.0.1';
$db_port = getenv('DB_PORT') ?: '3306';
$db_name = getenv('DB_NAME') ?: 'site_db';
$db_user = getenv('DB_USER') ?: 'site_user';
$db_pass = getenv('DB_PASSWORD') ?: 'change_me';

$dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // In production, avoid echoing DB errors. This is helpful during development.
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}
