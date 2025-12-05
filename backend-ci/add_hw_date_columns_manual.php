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
    
    // HW Columns
    $sql = "ALTER TABLE tasks 
            ADD COLUMN hw_ui_opai DECIMAL(5,2) DEFAULT 0 AFTER pic_integrasi_modul,
            ADD COLUMN hw_ui DECIMAL(5,2) DEFAULT 0 AFTER hw_ui_opai,
            ADD COLUMN hw_ux DECIMAL(5,2) DEFAULT 0 AFTER hw_ui,
            ADD COLUMN hw_api DECIMAL(5,2) DEFAULT 0 AFTER hw_ux,
            ADD COLUMN hw_integrasi_modul DECIMAL(5,2) DEFAULT 0 AFTER hw_api";
    try {
        $pdo->exec($sql);
        echo "HW Columns added successfully.\n";
    } catch (\PDOException $e) {
        echo "HW Columns error: " . $e->getMessage() . "\n";
    }

    // Date Columns
    $sql = "ALTER TABLE tasks 
            ADD COLUMN start_date_ui_opai DATE NULL,
            ADD COLUMN end_date_ui_opai DATE NULL,
            ADD COLUMN start_date_ui DATE NULL,
            ADD COLUMN end_date_ui DATE NULL,
            ADD COLUMN start_date_ux DATE NULL,
            ADD COLUMN end_date_ux DATE NULL,
            ADD COLUMN start_date_api DATE NULL,
            ADD COLUMN end_date_api DATE NULL,
            ADD COLUMN start_date_integrasi_modul DATE NULL,
            ADD COLUMN end_date_integrasi_modul DATE NULL";
    try {
        $pdo->exec($sql);
        echo "Date Columns added successfully.\n";
    } catch (\PDOException $e) {
        echo "Date Columns error: " . $e->getMessage() . "\n";
    }

} catch (\PDOException $e) {
    echo "Connection error: " . $e->getMessage();
}
