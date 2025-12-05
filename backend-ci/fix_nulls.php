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
    
    // Fix nulls in master_tasks (set to 0 or default PIC)
    $pdo->exec("UPDATE master_tasks SET hw_ui_opai = 0 WHERE hw_ui_opai IS NULL");
    $pdo->exec("UPDATE master_tasks SET pic_ui_opai = 4, pic_ui = 4, pic_ux = 4, pic_api = 4, pic_integrasi_modul = 4 WHERE pic_ui_opai IS NULL");
    
    echo "Fixed nulls in master_tasks.\n";

} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
