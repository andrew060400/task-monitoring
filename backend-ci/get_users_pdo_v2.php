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
    $stmt = $pdo->query("SELECT id, name, role FROM users WHERE name LIKE '%Cakra%' OR name LIKE '%Richard%'");
    while ($row = $stmt->fetch()) {
        echo "Name: " . $row['name'] . " - ID: " . $row['id'] . " - Role: " . $row['role'] . "\n";
    }
} catch (\PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
