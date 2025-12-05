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
    
    $sqlFile = 'c:/xampp/htdocs/task-monitoring/backend-ci/insert_tasks.sql';
    if (!file_exists($sqlFile)) {
        die("SQL file not found.");
    }
    
    $handle = fopen($sqlFile, "r");
    if ($handle) {
        $count = 0;
        $pdo->beginTransaction();
        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if ($line) {
                $pdo->exec($line);
                $count++;
                if ($count % 500 == 0) {
                    $pdo->commit();
                    $pdo->beginTransaction();
                    echo "Inserted $count tasks...\n";
                }
            }
        }
        $pdo->commit();
        fclose($handle);
        echo "Done! Total inserted: $count\n";
    } else {
        echo "Error opening file.";
    }

} catch (\PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "Connection failed: " . $e->getMessage();
}
