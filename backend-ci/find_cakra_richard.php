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
    $stmt = $pdo->query("SELECT * FROM programmers WHERE name LIKE '%Cakra%'");
    while ($row = $stmt->fetch()) {
        echo "ID: " . $row['id'] . " - Name: " . $row['name'] . "\n";
    }
    echo "\nQC Personnel:\n";
    $stmt = $pdo->query("SELECT * FROM qc_personnel WHERE name LIKE '%Richard%'");
    while ($row = $stmt->fetch()) {
        echo "ID: " . $row['id'] . " - Name: " . $row['name'] . "\n";
    }
} catch (\PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
