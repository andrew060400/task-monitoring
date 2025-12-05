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
    
    // Create Cakra
    $stmt = $pdo->prepare("INSERT INTO programmers (name, email) VALUES (?, ?)");
    $stmt->execute(['Cakra', 'cakra@example.com']);
    $cakraId = $pdo->lastInsertId();
    echo "Created Cakra with ID: $cakraId\n";

    // Create Richard
    $stmt = $pdo->prepare("INSERT INTO qc_personnel (name, email) VALUES (?, ?)");
    $stmt->execute(['Richard', 'richard@example.com']);
    $richardId = $pdo->lastInsertId();
    echo "Created Richard with ID: $richardId\n";

} catch (\PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
