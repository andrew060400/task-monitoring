<?php
// setup-dependencies.php - Setup script for checking and installing dependencies
header("Content-Type: text/html; charset=UTF-8");

echo "<h1>Task Monitoring System - Dependencies Setup</h1>";
echo "<div style='max-width: 800px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif;'>";

$errors = [];
$warnings = [];
$success = [];

// Check PHP version
echo "<h2>1. PHP Version Check</h2>";
$phpVersion = phpversion();
echo "Current PHP Version: <strong>$phpVersion</strong><br>";

if (version_compare($phpVersion, '7.4', '>=')) {
    echo "<span style='color: green;'>✓ PHP version is compatible</span><br>";
    $success[] = "PHP version OK";
} else {
    echo "<span style='color: red;'>✗ PHP version 7.4+ required</span><br>";
    $errors[] = "PHP version too old";
}

// Check Composer
echo "<h2>2. Composer Check</h2>";
$composerPath = null;

// Check if composer is available
$composerCommands = ['composer', 'php composer.phar'];
foreach ($composerCommands as $cmd) {
    $output = shell_exec("$cmd --version 2>&1");
    if (strpos($output, 'Composer') !== false) {
        $composerPath = $cmd;
        break;
    }
}

if ($composerPath) {
    echo "<span style='color: green;'>✓ Composer found: $composerPath</span><br>";
    $success[] = "Composer available";
} else {
    echo "<span style='color: red;'>✗ Composer not found</span><br>";
    echo "<p>Please install Composer from <a href='https://getcomposer.org/download/' target='_blank'>https://getcomposer.org/download/</a></p>";
    $errors[] = "Composer not installed";
}

// Check vendor directory
echo "<h2>3. Dependencies Check</h2>";
$vendorPath = __DIR__ . '/vendor';
$composerJsonPath = __DIR__ . '/composer.json';

if (file_exists($composerJsonPath)) {
    echo "<span style='color: green;'>✓ composer.json found</span><br>";
    $success[] = "composer.json exists";
} else {
    echo "<span style='color: red;'>✗ composer.json not found</span><br>";
    $errors[] = "composer.json missing";
}

if (is_dir($vendorPath)) {
    echo "<span style='color: green;'>✓ vendor directory exists</span><br>";
    $success[] = "vendor directory exists";
} else {
    echo "<span style='color: orange;'>⚠ vendor directory not found</span><br>";
    $warnings[] = "vendor directory missing";
}

// Check autoloader
$autoloaderPath = $vendorPath . '/autoload.php';
if (file_exists($autoloaderPath)) {
    echo "<span style='color: green;'>✓ Composer autoloader found</span><br>";
    $success[] = "autoloader available";
    
    // Try to load autoloader
    try {
        require_once $autoloaderPath;
        echo "<span style='color: green;'>✓ Autoloader loaded successfully</span><br>";
        $success[] = "autoloader loaded";
    } catch (Exception $e) {
        echo "<span style='color: red;'>✗ Error loading autoloader: " . $e->getMessage() . "</span><br>";
        $errors[] = "autoloader error";
    }
} else {
    echo "<span style='color: red;'>✗ Composer autoloader not found</span><br>";
    $errors[] = "autoloader missing";
}

// Check PHPSpreadsheet
echo "<h2>4. PHPSpreadsheet Check</h2>";
if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
    echo "<span style='color: green;'>✓ PHPSpreadsheet is available</span><br>";
    $success[] = "PHPSpreadsheet loaded";
    
    // Test creating a simple spreadsheet
    try {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Test');
        echo "<span style='color: green;'>✓ PHPSpreadsheet test successful</span><br>";
        $success[] = "PHPSpreadsheet works";
    } catch (Exception $e) {
        echo "<span style='color: red;'>✗ PHPSpreadsheet test failed: " . $e->getMessage() . "</span><br>";
        $errors[] = "PHPSpreadsheet test failed";
    }
} else {
    echo "<span style='color: red;'>✗ PHPSpreadsheet not found</span><br>";
    $errors[] = "PHPSpreadsheet missing";
}

// Check Ratchet (WebSocket)
echo "<h2>5. Ratchet WebSocket Check</h2>";
if (class_exists('\Ratchet\Server\IoServer')) {
    echo "<span style='color: green;'>✓ Ratchet WebSocket library is available</span><br>";
    $success[] = "Ratchet loaded";
} else {
    echo "<span style='color: red;'>✗ Ratchet WebSocket library not found</span><br>";
    $errors[] = "Ratchet missing";
}

// Installation suggestions
echo "<h2>6. Installation Instructions</h2>";

if (!empty($errors) || !empty($warnings)) {
    echo "<div style='background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3>Setup Required</h3>";
    
    if (!$composerPath) {
        echo "<h4>Step 1: Install Composer</h4>";
        echo "<p>Download and install Composer from <a href='https://getcomposer.org/download/' target='_blank'>https://getcomposer.org/download/</a></p>";
        echo "<p>Or run these commands:</p>";
        echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 3px;'>";
        echo "curl -sS https://getcomposer.org/installer | php\n";
        echo "sudo mv composer.phar /usr/local/bin/composer\n";
        echo "</pre>";
    }
    
    if (!is_dir($vendorPath) || !class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
        echo "<h4>Step 2: Install Dependencies</h4>";
        echo "<p>Run this command in your backend directory:</p>";
        echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 3px;'>";
        echo "cd " . __DIR__ . "\n";
        echo "composer install\n";
        echo "</pre>";
        
        if ($composerPath) {
            echo "<p><strong>Or click this button to install automatically:</strong></p>";
            echo "<form method='post' style='margin: 10px 0;'>";
            echo "<button type='submit' name='install_dependencies' style='background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Install Dependencies Now</button>";
            echo "</form>";
        }
    }
    
    echo "</div>";
} else {
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3 style='color: #155724;'>✓ All Dependencies Installed Successfully!</h3>";
    echo "<p>Your Task Monitoring System is ready to use Excel import/export features.</p>";
    echo "</div>";
}

// Handle installation request
if (isset($_POST['install_dependencies']) && $composerPath) {
    echo "<h2>7. Installing Dependencies...</h2>";
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    
    $currentDir = __DIR__;
    $command = "cd $currentDir && $composerPath install 2>&1";
    
    echo "<p>Running: <code>$command</code></p>";
    echo "<pre style='background: #fff; padding: 10px; border: 1px solid #ddd; border-radius: 3px; max-height: 400px; overflow-y: auto;'>";
    
    $output = shell_exec($command);
    echo htmlspecialchars($output);
    
    echo "</pre>";
    
    // Check if installation was successful
    if (file_exists($autoloaderPath)) {
        echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 5px; margin: 10px 0;'>";
        echo "<strong style='color: #155724;'>✓ Dependencies installed successfully!</strong>";
        echo "<p><a href='?' style='color: #155724;'>Refresh this page</a> to verify the installation.</p>";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; border-radius: 5px; margin: 10px 0;'>";
        echo "<strong style='color: #721c24;'>✗ Installation may have failed</strong>";
        echo "<p>Please check the output above for any errors.</p>";
        echo "</div>";
    }
    
    echo "</div>";
}

// Directory permissions check
echo "<h2>8. Directory Permissions</h2>";
$directories = [
    __DIR__ => 'Backend root',
    __DIR__ . '/uploads' => 'Uploads directory',
    __DIR__ . '/vendor' => 'Vendor directory'
];

foreach ($directories as $dir => $name) {
    if (is_dir($dir)) {
        $perms = substr(sprintf('%o', fileperms($dir)), -4);
        $writable = is_writable($dir);
        
        echo "$name: ";
        if ($writable) {
            echo "<span style='color: green;'>✓ Writable ($perms)</span><br>";
        } else {
            echo "<span style='color: red;'>✗ Not writable ($perms)</span><br>";
            echo "<p>Run: <code>chmod 755 $dir</code></p>";
        }
    } else {
        echo "$name: <span style='color: orange;'>⚠ Directory not found</span><br>";
        if ($name === 'Uploads directory') {
            echo "<p>The uploads directory will be created automatically when needed.</p>";
        }
    }
}

// Test Excel functions
if (class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
    echo "<h2>9. Excel Functions Test</h2>";
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<p><a href='api/download-template.php' target='_blank' style='background: #007bff; color: white; padding: 8px 16px; text-decoration: none; border-radius: 4px; margin-right: 10px;'>Test Download Template</a></p>";
    echo "<p>If the download works, your Excel export functionality is working correctly.</p>";
    echo "</div>";
}

// Summary
echo "<h2>10. Summary</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "<p><strong>Success:</strong> " . count($success) . " items</p>";
echo "<p><strong>Warnings:</strong> " . count($warnings) . " items</p>";
echo "<p><strong>Errors:</strong> " . count($errors) . " items</p>";

if (empty($errors)) {
    echo "<p style='color: green; font-weight: bold;'>✓ System is ready for Excel import/export!</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>✗ Please resolve the errors above before using Excel features.</p>";
}
echo "</div>";

echo "</div>";
?>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 20px;
        background-color: #f5f5f5;
    }
    h1 {
        color: #333;
        text-align: center;
    }
    h2 {
        color: #666;
        border-bottom: 2px solid #ddd;
        padding-bottom: 5px;
    }
    pre {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 3px;
        overflow-x: auto;
    }
    code {
        background: #f8f9fa;
        padding: 2px 4px;
        border-radius: 3px;
    }
    button {
        background: #007bff;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    button:hover {
        background: #0056b3;
    }
</style>