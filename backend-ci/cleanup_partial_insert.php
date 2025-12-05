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
    
    // Delete tasks inserted in the failed run
    $count = $pdo->exec("DELETE FROM tasks WHERE id > 3");
    echo "Deleted $count tasks.\n";
    
    // Reset AUTO_INCREMENT if possible (optional)
    $pdo->exec("ALTER TABLE tasks AUTO_INCREMENT = 4");

} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
