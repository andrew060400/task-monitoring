<?php
// api_debug.php - API debugging tool
// Save this as backend/api_debug.php

header("Content-Type: text/html; charset=UTF-8");

echo "<h2>Task Monitoring API Debug Tool</h2>";

// Test 1: Environment Check
echo "<h3>1. Environment Check</h3>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Server: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Script Path: " . __FILE__ . "<br>";
echo "Current Working Directory: " . getcwd() . "<br><br>";

// Test 2: Extensions Check
echo "<h3>2. Required Extensions</h3>";
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'session'];
foreach ($required_extensions as $ext) {
    $loaded = extension_loaded($ext);
    echo "$ext: " . ($loaded ? '<span style="color: green;">✓ Loaded</span>' : '<span style="color: red;">✗ Missing</span>') . "<br>";
}
echo "<br>";

// Test 3: File Permissions
echo "<h3>3. File Permissions</h3>";
$files_to_check = [
    'config/database.php',
    'api/login.php',
    'api/index.php',
    'auth_middleware.php',
    'models/Task.php'
];

foreach ($files_to_check as $file) {
    $full_path = dirname(__FILE__) . '/' . $file;
    if (file_exists($full_path)) {
        $perms = substr(sprintf('%o', fileperms($full_path)), -4);
        echo "$file: <span style='color: green;'>✓ Exists</span> (Permissions: $perms)<br>";
    } else {
        echo "$file: <span style='color: red;'>✗ Missing</span><br>";
    }
}
echo "<br>";

// Test 4: Database Connection
echo "<h3>4. Database Connection Test</h3>";
try {
    if (file_exists('config/database.php')) {
        include_once 'config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db) {
            echo '<span style="color: green;">✓ Database connection successful</span><br>';
            
            // Check tables
            $tables = ['users', 'master_tasks', 'tasks', 'programmers', 'qc_personnel'];
            foreach ($tables as $table) {
                $query = "SHOW TABLES LIKE '$table'";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $exists = $stmt->rowCount() > 0;
                echo "Table $table: " . ($exists ? '<span style="color: green;">✓ Exists</span>' : '<span style="color: red;">✗ Missing</span>') . "<br>";
            }
            
            // Check users count
            $stmt = $db->prepare("SELECT COUNT(*) as count FROM users");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            echo "Users in database: <strong>{$result['count']}</strong><br>";
            
        } else {
            echo '<span style="color: red;">✗ Database connection failed</span><br>';
        }
    } else {
        echo '<span style="color: red;">✗ Database config file missing</span><br>';
    }
} catch (Exception $e) {
    echo '<span style="color: red;">✗ Database error: ' . $e->getMessage() . '</span><br>';
}
echo "<br>";

// Test 5: Session Check
echo "<h3>5. Session Configuration</h3>";
echo "Session module loaded: " . (extension_loaded('session') ? '<span style="color: green;">✓ Yes</span>' : '<span style="color: red;">✗ No</span>') . "<br>";
echo "Session save path: " . session_save_path() . "<br>";
echo "Session name: " . session_name() . "<br>";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
    echo "Session status: <span style='color: green;'>✓ Started</span><br>";
} else {
    echo "Session status: <span style='color: orange;'>Already active</span><br>";
}
echo "Session ID: " . session_id() . "<br><br>";

// Test 6: API Endpoints Test
echo "<h3>6. API Endpoints Test</h3>";

// Test login endpoint
$base_url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']);
$login_url = str_replace('/api_debug.php', '/api/login.php', $base_url);

echo "Base URL: $base_url<br>";
echo "Login URL: $login_url<br><br>";

// Test manual login
echo "<h3>7. Manual Login Test</h3>";
if ($_POST['test_login']) {
    include_once 'auth_middleware.php';
    include_once 'config/database.php';
    
    $database = new Database();
    $db = $database->getConnection();
    
    $email = 'john.doe@example.com';
    $password = 'password123';
    
    $result = Auth::login($email, $password, $db);
    
    echo "Login test result:<br>";
    echo "<pre>" . print_r($result, true) . "</pre>";
}

echo '<form method="post">
    <button name="test_login" value="1" type="submit">Test Login Function</button>
</form><br>';

// Test 8: Headers Check
echo "<h3>8. HTTP Headers Check</h3>";
echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";
echo "Content Type: " . ($_SERVER['CONTENT_TYPE'] ?? 'Not set') . "<br>";
echo "Origin: " . ($_SERVER['HTTP_ORIGIN'] ?? 'Not set') . "<br>";
echo "User Agent: " . ($_SERVER['HTTP_USER_AGENT'] ?? 'Not set') . "<br><br>";

// Test 9: Error Logs Location
echo "<h3>9. Error Logs</h3>";
echo "Error log location: " . ini_get('error_log') . "<br>";
echo "Display errors: " . (ini_get('display_errors') ? 'ON' : 'OFF') . "<br>";
echo "Log errors: " . (ini_get('log_errors') ? 'ON' : 'OFF') . "<br><br>";

// Test 10: Quick Fixes
echo "<h3>10. Quick Fixes</h3>";
echo '<a href="password_test.php" style="background: #1a73e8; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; margin-right: 10px;">Test Passwords</a>';
echo '<a href="../frontend/login.html" style="background: #34a853; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; margin-right: 10px;">Go to Login</a>';
echo '<a href="api/" style="background: #f9ab00; color: black; padding: 10px 15px; text-decoration: none; border-radius: 4px;">Test API</a><br><br>';

echo "<h3>11. Manual SQL Fix</h3>";
echo "If login still fails, run this SQL in your database:<br>";
echo "<textarea style='width: 100%; height: 150px; font-family: monospace;'>
-- Fix user passwords
UPDATE users SET password = '" . password_hash('password123', PASSWORD_DEFAULT) . "' 
WHERE email = 'john.doe@example.com';

-- Verify user exists
SELECT id, email, role, name, is_active FROM users WHERE email = 'john.doe@example.com';

-- Create user if missing
INSERT IGNORE INTO users (email, password, role, ref_id, name, is_active) VALUES 
('john.doe@example.com', '" . password_hash('password123', PASSWORD_DEFAULT) . "', 'programmer', 1, 'John Doe', 1);
</textarea><br><br>";

echo "<small>Access this debug tool at: http://localhost:8000/backend/api_debug.php</small>";
?>