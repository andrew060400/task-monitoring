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
    
    // Fix collation issue
    // tasks is utf8mb4_general_ci
    // master_tasks is utf8mb4_unicode_ci
    
    // Let's convert master_tasks to utf8mb4_general_ci to match tasks (or vice versa, but tasks is what we just created)
    // Or just cast in query.
    
    $sql = "UPDATE tasks t 
            JOIN master_tasks mt ON t.title COLLATE utf8mb4_unicode_ci = mt.title 
            SET t.master_task_id = mt.id 
            WHERE t.master_task_id IS NULL";
            
    // Try with explicit collation
    try {
        $count = $pdo->exec($sql);
        echo "Updated $count tasks with master_task_id.\n";
    } catch (\PDOException $e) {
        // Try converting table collation if query fails
        echo "Query failed: " . $e->getMessage() . "\nConverting table collation...\n";
        $pdo->exec("ALTER TABLE master_tasks CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
        $count = $pdo->exec("UPDATE tasks t JOIN master_tasks mt ON t.title = mt.title SET t.master_task_id = mt.id WHERE t.master_task_id IS NULL");
        echo "Updated $count tasks with master_task_id.\n";
    }

} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
