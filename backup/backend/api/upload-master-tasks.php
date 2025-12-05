<?php
// api/upload-master-tasks.php - Upload Excel untuk Master Tasks with proper autoloader
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Include Composer autoloader
require_once __DIR__ . '/../vendor/autoload.php';

include_once '../config/database.php';
include_once '../models/MasterTask.php';
include_once '../auth_middleware.php';

// Require admin authentication
Auth::requireAdmin();

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(array("message" => "Method not allowed."));
    exit();
}

// Check if file was uploaded
if (!isset($_FILES['excelFile']) || $_FILES['excelFile']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(array("message" => "No file uploaded or upload error."));
    exit();
}

$uploadedFile = $_FILES['excelFile'];
$fileExtension = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));

// Validate file type
if (!in_array($fileExtension, ['xlsx', 'xls'])) {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid file type. Only .xlsx and .xls files are allowed."));
    exit();
}

// Create uploads directory if it doesn't exist
$uploadDir = '../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Generate unique filename
$uniqueFilename = uniqid() . '_' . $uploadedFile['name'];
$uploadPath = $uploadDir . $uniqueFilename;

// Move uploaded file
if (!move_uploaded_file($uploadedFile['tmp_name'], $uploadPath)) {
    http_response_code(500);
    echo json_encode(array("message" => "Failed to move uploaded file."));
    exit();
}

try {
    // Process the Excel file
    $result = processExcelFile($uploadPath);
    
    // Clean up uploaded file
    unlink($uploadPath);
    
    http_response_code(200);
    echo json_encode($result);
    
} catch (Exception $e) {
    // Clean up uploaded file on error
    if (file_exists($uploadPath)) {
        unlink($uploadPath);
    }
    
    http_response_code(500);
    echo json_encode(array(
        "message" => "Error processing Excel file: " . $e->getMessage()
    ));
}

function processExcelFile($filePath) {
    global $database;
    
    // Check if PHPSpreadsheet is available
    if (!class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
        throw new Exception("PHPSpreadsheet library is required. Please run 'composer install' in the backend directory.");
    }
    
    $db = (new Database())->getConnection();
    $masterTask = new MasterTask($db);
    
    // Load the Excel file
    $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
    $worksheet = $spreadsheet->getActiveSheet();
    
    // Get all data as array
    $data = $worksheet->toArray(null, true, true, true);
    
    // Remove empty rows
    $data = array_filter($data, function($row) {
        return !empty(array_filter($row));
    });
    
    if (empty($data)) {
        throw new Exception("Excel file is empty or has no valid data.");
    }
    
    // Get headers (first row)
    $headers = array_shift($data);
    
    // Map Excel columns to database fields
    $columnMap = mapExcelColumns($headers);
    
    $processedTasks = [];
    $parentTasks = [];
    $errors = [];
    $successful = 0;
    $skipped = 0;
    
    // Start database transaction
    $db->beginTransaction();
    
    try {
        // First pass: Process parent tasks
        foreach ($data as $rowIndex => $row) {
            $rowNumber = $rowIndex + 2; // +2 because we removed header and array is 0-indexed
            
            try {
                $taskData = parseRowData($row, $columnMap, $rowNumber);
                
                if ($taskData['is_parent']) {
                    $result = createMasterTask($masterTask, $taskData, null);
                    if ($result['success']) {
                        $parentTasks[$taskData['task_code']] = $result['id'];
                        $successful++;
                    } else {
                        $errors[] = "Row {$rowNumber}: " . $result['message'];
                        $skipped++;
                    }
                } else {
                    // Store child tasks for second pass
                    $processedTasks[] = $taskData;
                }
                
            } catch (Exception $e) {
                $errors[] = "Row {$rowNumber}: " . $e->getMessage();
                $skipped++;
            }
        }
        
        // Second pass: Process child tasks
        foreach ($processedTasks as $taskData) {
            try {
                $parentCode = $taskData['parent_code'];
                $parentId = isset($parentTasks[$parentCode]) ? $parentTasks[$parentCode] : null;
                
                if (!$parentId) {
                    $errors[] = "Task {$taskData['task_code']}: Parent task '{$parentCode}' not found.";
                    $skipped++;
                    continue;
                }
                
                $result = createMasterTask($masterTask, $taskData, $parentId);
                if ($result['success']) {
                    $successful++;
                } else {
                    $errors[] = "Task {$taskData['task_code']}: " . $result['message'];
                    $skipped++;
                }
                
            } catch (Exception $e) {
                $errors[] = "Task {$taskData['task_code']}: " . $e->getMessage();
                $skipped++;
            }
        }
        
        // Commit transaction
        $db->commit();
        
        return array(
            "success" => true,
            "message" => "Excel file processed successfully.",
            "summary" => array(
                "total_rows" => count($data),
                "successful" => $successful,
                "skipped" => $skipped,
                "errors" => count($errors)
            ),
            "errors" => $errors
        );
        
    } catch (Exception $e) {
        $db->rollback();
        throw $e;
    }
}

function mapExcelColumns($headers) {
    $columnMap = [];
    
    foreach ($headers as $index => $header) {
        $header = trim($header);
        
        switch ($header) {
            case 'Fitur (utama)':
                $columnMap['feature'] = $index;
                break;
            case 'Nama Halaman':
                $columnMap['title'] = $index;
                break;
            case 'Kode LD':
                $columnMap['task_code'] = $index;
                break;
            case 'Note [Parent - Tipe]':
                $columnMap['note'] = $index;
                break;
            case 'Keterangan':
                $columnMap['description'] = $index;
                break;
            case '[01] UI - HW Plan (AI)':
                $columnMap['hw_ui'] = $index;
                break;
            case '[02] UX - HW Plan (AI)':
                $columnMap['hw_ux'] = $index;
                break;
            case '[03] API - HW Plan (AI)':
                $columnMap['hw_api'] = $index;
                break;
            case '[06] Multibahasa - HW Plan (AI)':
                $columnMap['hw_multibahasa'] = $index;
                break;
            case '[01] PIC UI':
                $columnMap['pic_ui'] = $index;
                break;
            case '[02] PIC UX':
                $columnMap['pic_ux'] = $index;
                break;
        }
    }
    
    return $columnMap;
}

function parseRowData($row, $columnMap, $rowNumber) {
    // Get basic data
    $taskCode = isset($columnMap['task_code']) ? trim($row[$columnMap['task_code']]) : '';
    $title = isset($columnMap['title']) ? trim($row[$columnMap['title']]) : '';
    $description = isset($columnMap['description']) ? trim($row[$columnMap['description']]) : '';
    $note = isset($columnMap['note']) ? trim($row[$columnMap['note']]) : '';
    $feature = isset($columnMap['feature']) ? trim($row[$columnMap['feature']]) : '';
    
    // Validate required fields
    if (empty($taskCode)) {
        throw new Exception("Task code is required.");
    }
    
    if (empty($title)) {
        throw new Exception("Title is required.");
    }
    
    // Parse HW values
    $hwUI = parseHWValue($row, $columnMap, 'hw_ui');
    $hwUX = parseHWValue($row, $columnMap, 'hw_ux');
    $hwAPI = parseHWValue($row, $columnMap, 'hw_api');
    $hwMultibahasa = parseHWValue($row, $columnMap, 'hw_multibahasa');
    
    // Calculate total manhour
    $totalManhour = $hwUI + $hwUX + $hwAPI + $hwMultibahasa;
    
    if ($totalManhour <= 0) {
        throw new Exception("Total manhour must be greater than 0.");
    }
    
    // Determine if this is a parent task
    $isParent = (strpos($note, '- Parent') !== false) || (strpos($taskCode, '.') === false);
    
    // Get parent code for child tasks
    $parentCode = null;
    if (!$isParent) {
        // Extract parent code from child code (e.g., LD-1.1 -> LD-1)
        $parts = explode('.', $taskCode);
        if (count($parts) > 1) {
            $parentCode = $parts[0];
        }
    }
    
    // Add feature to description if provided
    if (!empty($feature) && $feature !== $title) {
        $description = "[{$feature}] " . $description;
    }
    
    return array(
        'task_code' => $taskCode,
        'title' => $title,
        'description' => $description,
        'hw_ui' => $hwUI,
        'hw_ux' => $hwUX,
        'hw_api' => $hwAPI,
        'hw_multibahasa' => $hwMultibahasa,
        'default_manhour' => $totalManhour,
        'is_parent' => $isParent,
        'parent_code' => $parentCode,
        'note' => $note,
        'feature' => $feature
    );
}

function parseHWValue($row, $columnMap, $column) {
    if (!isset($columnMap[$column])) {
        return 0;
    }
    
    $value = trim($row[$columnMap[$column]]);
    
    // Handle empty values or dashes
    if (empty($value) || $value === '-' || $value === '0') {
        return 0;
    }
    
    // Parse numeric value
    $numericValue = floatval($value);
    
    return $numericValue >= 0 ? $numericValue : 0;
}

function createMasterTask($masterTask, $taskData, $parentId) {
    // Use the new createWithValidation method from MasterTask class
    $data = array(
        'task_code' => $taskData['task_code'],
        'title' => $taskData['title'],
        'description' => $taskData['description'],
        'hw_ui' => $taskData['hw_ui'],
        'hw_ux' => $taskData['hw_ux'],
        'hw_api' => $taskData['hw_api'],
        'hw_multibahasa' => $taskData['hw_multibahasa'],
        'default_manhour' => $taskData['default_manhour'],
        'parent_id' => $parentId,
        'sort_order' => 0,
        'is_active' => true
    );
    
    return $masterTask->createWithValidation($data);
}
?>