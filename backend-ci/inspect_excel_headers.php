<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

try {
    $spreadsheet = IOFactory::load('c:/xampp/htdocs/task-monitoring/file_upload.xlsx');
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray();
    
    // Get headers (first row)
    $headers = $rows[0];
    echo "Headers:\n";
    print_r($headers);
    
    // Get first data row
    if (count($rows) > 1) {
        echo "\nFirst Row Data:\n";
        print_r($rows[1]);
    }
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage();
}
