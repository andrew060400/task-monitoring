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
    
    // Add missing HW columns if they don't exist
    // hw_ui_opai, hw_integrasi_modul
    // And PIC columns? Master tasks usually don't have PICs, but user said "masukkan di master_tasknya pun hasilnya banyak yang tidak ke set dan menjadi null"
    // Maybe they mean HW values are null?
    // Or maybe they WANT PICs in master_tasks too as defaults?
    
    // Let's check columns first
    $stmt = $pdo->query("DESCRIBE master_tasks");
    $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $sqls = [];
    if (!in_array('hw_ui_opai', $cols)) {
        $sqls[] = "ALTER TABLE master_tasks ADD COLUMN hw_ui_opai DECIMAL(5,2) DEFAULT 0 AFTER hw_ui";
    }
    if (!in_array('hw_integrasi_modul', $cols)) {
        $sqls[] = "ALTER TABLE master_tasks ADD COLUMN hw_integrasi_modul DECIMAL(5,2) DEFAULT 0 AFTER hw_api";
    }
    
    // Check for PIC columns in master_tasks. If user wants them, I should add them.
    // "pic programmer , dan operator ai nya setkan Cakra semua dulu saja"
    // This implies master_tasks might need default PICs?
    // Let's add them just in case to satisfy "setkan untuk tasknya... selain itu masukkan di master_tasknya pun"
    
    $picCols = ['pic_ui_opai', 'pic_ui', 'pic_ux', 'pic_api', 'pic_integrasi_modul'];
    foreach ($picCols as $col) {
        if (!in_array($col, $cols)) {
            $sqls[] = "ALTER TABLE master_tasks ADD COLUMN $col INT(11) NULL";
        }
    }
    
    foreach ($sqls as $sql) {
        $pdo->exec($sql);
        echo "Executed: $sql\n";
    }
    
    if (empty($sqls)) {
        echo "No schema changes needed.\n";
    }

} catch (\PDOException $e) {
    echo "Error: " . $e->getMessage();
}
