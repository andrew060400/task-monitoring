<?php
/**
 * Script untuk update frontend/index.html ke CI4 format
 */

$inputFile = __DIR__ . '/frontend/index.html';
$outputFile = __DIR__ . '/backend-ci/app/Views/dashboard/index.php';

if (!file_exists($inputFile)) {
    die("File $inputFile tidak ditemukan.\n");
}

echo "Reading file: $inputFile\n";
$content = file_get_contents($inputFile);

// Update API_URL
$content = str_replace(
    "const API_URL = 'http://localhost:8000/backend/api';",
    "const API_URL = '/api';",
    $content
);

// Update semua endpoint .php ke format CI4
$endpoints = [
    'programmers.php' => 'programmers',
    'qc-personnel.php' => 'qc-personnel',
    'tasks.php' => 'tasks',
    'master-tasks.php' => 'master-tasks',
    'upload-master-tasks.php' => 'upload-master-tasks',
    'download-template.php' => 'download-template',
    'update-task-status.php' => 'update-task-status',
    'plan-alokasi.php' => 'plan-alokasi',
    'programmer-qc-assignments.php' => 'programmer-qc-assignments',
    'master-task-assignments.php' => 'master-task-assignments',
    'admin-dashboard.php' => 'admin-dashboard',
    'login.php' => 'login',
    'logout.php' => 'logout',
    'check-auth.php' => 'check-auth',
];

foreach ($endpoints as $old => $new) {
    // Update dengan API_URL prefix
    $content = str_replace(
        "`\${API_URL}/{$old}",
        "`\${API_URL}/{$new}",
        $content
    );
    
    // Update tanpa API_URL prefix (jika ada)
    $content = str_replace(
        "/{$old}",
        "/{$new}",
        $content
    );
    
    // Update dengan quotes
    $content = str_replace(
        "'/{$old}'",
        "'/{$new}'",
        $content
    );
    
    $content = str_replace(
        "\"/{$old}\"",
        "\"/{$new}\"",
        $content
    );
}

// Update logout redirect
$content = str_replace(
    "window.location.href = 'login.html';",
    "window.location.href = '/login';",
    $content
);

// Update response parsing untuk format CI4
// Tambahkan helper function di awal script
$helperFunction = <<<'JS'
        // Helper function untuk parse CI4 API response
        function parseApiResponse(response) {
            if (response && response.status === 'success') {
                return response.data || response;
            } else if (response && response.status === 'error') {
                throw new Error(response.message || 'API Error');
            }
            return response;
        }

JS;

// Insert helper function setelah API_URL definition
$content = str_replace(
    "        const API_URL = '/api';\n        const WS_URL = 'ws://localhost:8082';",
    "        const API_URL = '/api';\n        const WS_URL = 'ws://localhost:8082';\n\n" . $helperFunction,
    $content
);

// Update response parsing di loadData function
$content = str_replace(
    "                programmers = await programmersRes.json();\n                qcPersonnel = await qcRes.json();\n                const tasksData = await tasksRes.json();\n                masterTasks = await masterTasksRes.json();",
    "                const programmersResult = await programmersRes.json();\n                const qcResult = await qcRes.json();\n                const tasksResult = await tasksRes.json();\n                const masterTasksResult = await masterTasksRes.json();\n                \n                programmers = parseApiResponse(programmersResult);\n                qcPersonnel = parseApiResponse(qcResult);\n                const tasksData = parseApiResponse(tasksResult);\n                masterTasks = parseApiResponse(masterTasksResult);",
    $content
);

// Create directory if not exists
$outputDir = dirname($outputFile);
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

// Write output
file_put_contents($outputFile, $content);

echo "File berhasil diupdate: $outputFile\n";
echo "Total size: " . filesize($outputFile) . " bytes\n";
echo "\nUpdate yang dilakukan:\n";
echo "1. API_URL diupdate ke '/api'\n";
echo "2. Semua endpoint .php diupdate ke format CI4\n";
echo "3. Logout redirect diupdate ke '/login'\n";
echo "4. Helper function parseApiResponse ditambahkan\n";
echo "5. Response parsing di loadData diupdate\n";

