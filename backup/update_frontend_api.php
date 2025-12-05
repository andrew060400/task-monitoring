<?php
/**
 * Script untuk update API URLs di frontend/index.html
 * 
 * Usage: php update_frontend_api.php
 */

$inputFile = 'frontend/index.html';
$outputFile = 'backend-ci/app/Views/dashboard/index.php';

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
    // Update dengan .php
    $content = str_replace(
        "${API_URL}/${old}",
        "${API_URL}/${new}",
        $content
    );
    
    // Update tanpa API_URL prefix (jika ada)
    $content = str_replace(
        "/${old}",
        "/${new}",
        $content
    );
}

// Update logout redirect
$content = str_replace(
    "window.location.href = 'login.html';",
    "window.location.href = '/login';",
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
echo "Jangan lupa untuk:\n";
echo "1. Update response parsing untuk format CI4 (status: 'success', data: ...)\n";
echo "2. Test semua fungsi\n";
echo "3. Update WebSocket URL setelah WebSocket migration\n";

