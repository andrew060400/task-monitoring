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
    
    // Test INSERT master_tasks
    $sql = "INSERT INTO master_tasks (title, task_code, pic_ui_opai) VALUES ('Test Column', UUID(), 3)";
    $pdo->exec($sql);
    echo "INSERT master_tasks successful.\n";
    
    // Test INSERT tasks
    $sql = "INSERT INTO tasks (title, programmer_id, qc_id, manhour, start_date, pic_ui_opai) VALUES ('Test Column', 3, 4, 1, NOW(), 3)";
    $pdo->exec($sql);
    echo "INSERT tasks successful.\n";
    
    // Cleanup
    $pdo->exec("DELETE FROM master_tasks WHERE title = 'Test Column'");
    $pdo->exec("DELETE FROM tasks WHERE title = 'Test Column'");

} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
