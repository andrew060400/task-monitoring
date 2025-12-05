<?php

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;

class ChunkReadFilter implements IReadFilter
{
    private $startRow = 0;
    private $endRow   = 0;

    public function __construct($startRow, $endRow) {
        $this->startRow = $startRow;
        $this->endRow   = $endRow;
    }

    public function readCell($column, $row, $worksheetName = '') {
        if ($row >= $this->startRow && $row <= $this->endRow) {
            return true;
        }
        return false;
    }
}

$filePath = 'c:\xampp\htdocs\task-monitoring\file_upload.xlsx';

echo "Reading file: $filePath\n";

$reader = IOFactory::createReaderForFile($filePath);
$reader->setReadDataOnly(true);
$reader->setReadFilter(new ChunkReadFilter(1, 20)); // Read only first 20 rows

$spreadsheet = $reader->load($filePath);
$worksheet = $spreadsheet->getActiveSheet();
$data = $worksheet->toArray(null, true, true, true);

$headers = array_shift($data);
$map = [];

foreach ($headers as $col => $header) {
    $header = trim(strtolower($header));
    $header = preg_replace('/\s+/', ' ', $header);
    
    if (strpos($header, 'pic step 1') !== false && strpos($header, 'ui') !== false && strpos($header, 'op ai') !== false) {
        $map['pic_step1_ui_opai'] = $col;
    } elseif (strpos($header, 'pic step 1') !== false && strpos($header, 'ui') !== false && strpos($header, 'prog') !== false) {
        $map['pic_step1_ui_prog'] = $col;
    }
}

echo "Column Map:\n";
print_r($map);

echo "\nFirst 10 rows:\n";
$count = 0;
foreach ($data as $row) {
    $opai = isset($map['pic_step1_ui_opai']) ? $row[$map['pic_step1_ui_opai']] : '-';
    $prog = isset($map['pic_step1_ui_prog']) ? $row[$map['pic_step1_ui_prog']] : '-';
    
    echo "OpAI: $opai | Prog: $prog\n";
    
    $count++;
    if ($count >= 10) break;
}
