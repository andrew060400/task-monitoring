<?php
// create_admin_user.php - helper script to create an admin account

require_once __DIR__ . '/config/database.php';

$email = $argv[1] ?? 'admin2@example.com';
$name = $argv[2] ?? 'Additional Administrator';
$password = 'password123';

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "Database connection failed.\n";
    exit(1);
}

try {
    $checkStmt = $db->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
    $checkStmt->bindParam(':email', $email);
    $checkStmt->execute();

    if ($checkStmt->rowCount() > 0) {
        echo "User with email {$email} already exists.\n";
        exit(0);
    }

    $hash = password_hash($password, PASSWORD_BCRYPT);

    $insertStmt = $db->prepare("
        INSERT INTO users (email, password, role, ref_id, name, is_active)
        VALUES (:email, :password, 'admin', NULL, :name, 1)
    ");

    $insertStmt->bindParam(':email', $email);
    $insertStmt->bindParam(':password', $hash);
    $insertStmt->bindParam(':name', $name);
    $insertStmt->execute();

    echo "Admin account created successfully.\n";
    echo "Email   : {$email}\n";
    echo "Password: {$password}\n";
    echo "Name    : {$name}\n";
} catch (PDOException $e) {
    echo "Error creating admin user: " . $e->getMessage() . "\n";
    exit(1);
}




