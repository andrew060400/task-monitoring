<?php
// password_test.php - Test password hashing and verification
// Save this file as password_test.php in your backend directory

echo "<h2>Password Hash Generator & Tester</h2>";

// Test password
$password = 'password123';

// Generate new hash
$new_hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h3>1. Generate New Hash</h3>";
echo "Password: <strong>$password</strong><br>";
echo "New Hash: <code>$new_hash</code><br>";
echo "Hash Length: " . strlen($new_hash) . "<br><br>";

// Test existing hash
$existing_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

echo "<h3>2. Test Existing Hash</h3>";
echo "Existing Hash: <code>$existing_hash</code><br>";
echo "Hash Length: " . strlen($existing_hash) . "<br>";

// Verify password
$verify_result = password_verify($password, $existing_hash);
echo "Verification Result: " . ($verify_result ? '<span style="color: green;">✓ SUCCESS</span>' : '<span style="color: red;">✗ FAILED</span>') . "<br><br>";

// Test database connection
echo "<h3>3. Test Database Connection</h3>";
try {
    include_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo '<span style="color: green;">✓ Database connection successful</span><br>';
        
        // Test user query
        $query = "SELECT id, email, password, role, ref_id, name, is_active 
                  FROM users 
                  WHERE email = :email AND is_active = 1";
        
        $stmt = $db->prepare($query);
        $email = 'john.doe@example.com';
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() === 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            echo '<span style="color: green;">✓ User found in database</span><br>';
            echo "User ID: {$user['id']}<br>";
            echo "Email: {$user['email']}<br>";
            echo "Role: {$user['role']}<br>";
            echo "Name: {$user['name']}<br>";
            echo "Password Hash Length: " . strlen($user['password']) . "<br>";
            
            // Test password verification with database hash
            $db_verify = password_verify($password, $user['password']);
            echo "Database Password Verification: " . ($db_verify ? '<span style="color: green;">✓ SUCCESS</span>' : '<span style="color: red;">✗ FAILED</span>') . "<br>";
            
            if (!$db_verify) {
                echo '<br><span style="color: orange;">⚠ Password verification failed. Updating with correct hash...</span><br>';
                
                // Update password with correct hash
                $update_query = "UPDATE users SET password = :password WHERE email = :email";
                $update_stmt = $db->prepare($update_query);
                $update_stmt->bindParam(':password', $new_hash);
                $update_stmt->bindParam(':email', $email);
                
                if ($update_stmt->execute()) {
                    echo '<span style="color: green;">✓ Password updated successfully</span><br>';
                } else {
                    echo '<span style="color: red;">✗ Failed to update password</span><br>';
                }
            }
            
        } else {
            echo '<span style="color: red;">✗ User not found in database</span><br>';
        }
        
    } else {
        echo '<span style="color: red;">✗ Database connection failed</span><br>';
    }
    
} catch (Exception $e) {
    echo '<span style="color: red;">✗ Database error: ' . $e->getMessage() . '</span><br>';
}

echo "<br><h3>4. Test Login API</h3>";
echo "You can test the login API with these credentials:<br>";
echo "<strong>Email:</strong> john.doe@example.com<br>";
echo "<strong>Password:</strong> password123<br><br>";

echo "<h3>5. Update All Users SQL</h3>";
echo "Run this SQL to update all user passwords:<br>";
echo "<code>
UPDATE users SET password = '$new_hash' WHERE email IN (
    'admin@example.com',
    'john.doe@example.com', 
    'jane.smith@example.com',
    'bob.johnson@example.com',
    'mike.wilson@example.com',
    'sarah.brown@example.com',
    'tom.davis@example.com'
);
</code><br><br>";

echo "<h3>6. Manual User Creation (if needed)</h3>";
echo "If users don't exist, run this SQL:<br>";
echo "<code>
INSERT INTO users (email, password, role, ref_id, name, is_active) VALUES 
('john.doe@example.com', '$new_hash', 'programmer', 1, 'John Doe', 1);
</code><br><br>";

echo "<small>Access this file at: http://localhost:8000/backend/password_test.php</small>";
?>