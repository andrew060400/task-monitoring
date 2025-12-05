<?php
// api/download-template.php - Download Excel template with proper autoloader
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

include_once '../auth_middleware.php';

// Require admin authentication
Auth::requireAdmin();

// Only allow GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(array("message" => "Method not allowed."));
    exit();
}

// Check if PHPSpreadsheet is available
if (!class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
    http_response_code(500);
    echo json_encode(array("message" => "PHPSpreadsheet library is required. Please run 'composer install' in the backend directory."));
    exit();
}

try {
    // Create new spreadsheet
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Master Tasks Template');
    
    // Set headers
    $headers = [
        'A1' => 'Fitur (utama)',
        'B1' => 'Nama Halaman',
        'C1' => 'Kode LD',
        'D1' => 'Note [Parent - Tipe]',
        'E1' => 'Keterangan',
        'F1' => '[01] PIC UI',
        'G1' => '[02] PIC UX',
        'H1' => '[01] UI - HW Plan (AI)',
        'I1' => '[02] UX - HW Plan (AI)',
        'J1' => '[03] API - HW Plan (AI)',
        'K1' => '[06] Multibahasa - HW Plan (AI)'
    ];
    
    // Apply headers
    foreach ($headers as $cell => $value) {
        $sheet->setCellValue($cell, $value);
    }
    
    // Style the header row
    $headerStyle = [
        'font' => [
            'bold' => true,
            'size' => 12
        ],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => [
                'rgb' => 'E3F2FD'
            ]
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                'color' => ['rgb' => '000000']
            ]
        ]
    ];
    
    $sheet->getStyle('A1:K1')->applyFromArray($headerStyle);
    
    // Sample data
    $sampleData = [
        ['Homepage', 'Popup First Timer', 'LD-1', '- Parent', 'Popup untuk pengguna pertama kali', 'Apps : Dicky', 'Apps : Dicky', '30', '46', '60', '5'],
        ['Homepage', 'Homepage Muatrans', 'LD-1.1', 'LD-1 - Halaman Utama', 'Halaman utama form pesan jasa angkut', 'Apps : Dicky', 'Apps : Dicky', '60', '28', '30', '5'],
        ['Homepage', 'Homepage Notifikasi 99+', 'LD-1.2', 'LD-1.1 - Variasi State', 'Tampilan counter notifikasi maksimal', 'Apps : Dicky', 'Apps : Dicky', '0', '16', '30', '0'],
        ['Homepage', 'Homepage Waktu Muat Error', 'LD-1.3', 'LD-1.1 - Variasi Error', 'Alert waktu muat belum diisi', 'Apps : Dicky', 'Apps : Dicky', '0', '0', '0', '0'],
        ['Sidebar', 'Sidebar Menu', 'LD-2', '- Parent', 'Menu sidebar utama', 'Apps : Dicky', 'Apps : Dicky', '60', '16', '120', '5'],
        ['Sidebar', 'Sidebar Expand', 'LD-2.1', 'LD-2 - Variasi State', 'Sidebar dengan submenu expand', 'Apps : Dicky', 'Apps : Dicky', '0', '28', '0', '0'],
        ['Sidebar', 'Sidebar Notifikasi 1 Digit', 'LD-2.2', 'LD-2 - Variasi State', 'Counter pesanan aktif 1 digit', 'Apps : Dicky', 'Apps : Dicky', '0', '8', '0', '0'],
        ['Sidebar', 'Sidebar Notifikasi 99+', 'LD-2.3', 'LD-2 - Variasi State', 'Counter pesanan aktif maksimal', 'Apps : Dicky', 'Apps : Dicky', '0', '8', '0', '0']
    ];
    
    // Add sample data
    $row = 2;
    foreach ($sampleData as $data) {
        $col = 'A';
        foreach ($data as $value) {
            $sheet->setCellValue($col . $row, $value);
            $col++;
        }
        $row++;
    }
    
    // Auto-adjust column widths
    foreach (range('A', 'K') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
    
    // Add data validation instructions
    $instructionRow = $row + 2;
    $sheet->setCellValue('A' . $instructionRow, 'INSTRUCTIONS:');
    $sheet->getStyle('A' . $instructionRow)->getFont()->setBold(true);
    
    $instructions = [
        'Fitur (utama): Category or main feature name',
        'Nama Halaman: Task/page name (required)',
        'Kode LD: Task code like LD-1, LD-1.1, LD-2, etc. (required)',
        'Note [Parent - Tipe]: Use "- Parent" for main tasks, "LD-X - Description" for sub-tasks',
        'Keterangan: Task description',
        'PIC UI/UX: Person in charge (optional)',
        'HW Plan columns: Hours for UI, UX, API, and Multibahasa (use 0 for none)',
        '',
        'IMPORTANT NOTES:',
        '- Parent tasks: Use codes like LD-1, LD-2, LD-3',
        '- Sub-tasks: Use codes like LD-1.1, LD-1.2, LD-2.1, etc.',
        '- At least one HW Plan column must be > 0',
        '- Use 0 or empty for unused HW columns',
        '- Task code must be unique'
    ];
    
    foreach ($instructions as $index => $instruction) {
        $sheet->setCellValue('A' . ($instructionRow + $index + 1), $instruction);
        if (strpos($instruction, 'IMPORTANT') !== false) {
            $sheet->getStyle('A' . ($instructionRow + $index + 1))->getFont()->setBold(true);
        }
    }
    
    // Set content type and filename
    $filename = 'master_tasks_template_' . date('Y-m-d') . '.xlsx';
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    
    // Save to output
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    
    // Clean up
    $spreadsheet->disconnectWorksheets();
    unset($spreadsheet);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array(
        "message" => "Error creating template: " . $e->getMessage()
    ));
}
?>