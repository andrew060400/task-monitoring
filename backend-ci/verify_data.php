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
    
    // Check for nulls in master_tasks
    $stmt = $pdo->query("SELECT COUNT(*) FROM master_tasks WHERE hw_ui_opai IS NULL OR pic_ui_opai IS NULL");
    $count = $stmt->fetchColumn();
    echo "Master tasks with null HW/PIC: $count\n";
    
    // Check for nulls in tasks
    $stmt = $pdo->query("SELECT COUNT(*) FROM tasks WHERE master_task_id IS NULL");
    $count = $stmt->fetchColumn();
    echo "Tasks without master_task_id: $count\n";

} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
