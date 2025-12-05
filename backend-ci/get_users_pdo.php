<?php
$host = 'localhost';
$db   = 'task_monitoring';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    $stmt = $pdo->query("SELECT id, username, name FROM users WHERE username IN ('Cakra', 'Richard') OR name IN ('Cakra', 'Richard')");
    while ($row = $stmt->fetch()) {
        echo "User: " . $row['username'] . " (Name: " . $row['name'] . ") - ID: " . $row['id'] . "\n";
    }
} catch (\PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
