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
    
    $sql = "ALTER TABLE tasks 
            ADD COLUMN pic_ui_opai INT(11) NULL AFTER programmer_id,
            ADD COLUMN pic_ui INT(11) NULL AFTER pic_ui_opai,
            ADD COLUMN pic_ux INT(11) NULL AFTER pic_ui,
            ADD COLUMN pic_api INT(11) NULL AFTER pic_ux,
            ADD COLUMN pic_integrasi_modul INT(11) NULL AFTER pic_api";
            
    $pdo->exec($sql);
    echo "Columns added successfully.\n";

} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
