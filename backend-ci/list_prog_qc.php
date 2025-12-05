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
    echo "Programmers:\n";
    $stmt = $pdo->query("SELECT * FROM programmers");
    while ($row = $stmt->fetch()) {
        echo "ID: " . $row['id'] . " - Name: " . $row['name'] . "\n";
    }
    echo "\nQC:\n";
    $stmt = $pdo->query("SELECT * FROM qc");
    while ($row = $stmt->fetch()) {
        echo "ID: " . $row['id'] . " - Name: " . $row['name'] . "\n";
    }
} catch (\PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
