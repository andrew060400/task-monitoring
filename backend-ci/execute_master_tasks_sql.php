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
    
    // Truncate master_tasks first? User said "hasilnya banyak yang tidak ke set dan menjadi null"
    // Maybe they want a fresh start for master_tasks too?
    // But master_tasks might be used by other things.
    // Let's just insert.
    
    $sqlFile = 'c:/xampp/htdocs/task-monitoring/backend-ci/insert_master_tasks.sql';
    if (!file_exists($sqlFile)) {
        die("SQL file not found.");
    }
    
    $handle = fopen($sqlFile, "r");
    if ($handle) {
        $count = 0;
        // We already have START TRANSACTION in the file, but let's do it here for safety if we read line by line
        // Actually the file has START TRANSACTION and COMMIT.
        // But reading line by line means we execute one by one.
        // Let's buffer.
        
        $pdo->beginTransaction();
        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if ($line && $line !== 'START TRANSACTION;' && $line !== 'COMMIT;') {
                try {
                    $pdo->exec($line);
                    $count++;
                    if ($count % 500 == 0) {
                        echo "Processed $count statements...\n";
                    }
                } catch (\PDOException $e) {
                    echo "Error on line: $line\nMessage: " . $e->getMessage() . "\n";
                }
            }
        }
        $pdo->commit();
        fclose($handle);
        echo "Done! Total processed: $count\n";
    } else {
        echo "Error opening file.";
    }

} catch (\PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "Connection failed: " . $e->getMessage();
}
