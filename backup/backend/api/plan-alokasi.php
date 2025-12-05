<?php
// api/plan-alokasi.php - Plan Alokasi Programmer API
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../config/database.php';
include_once '../auth_middleware.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Require authentication
        Auth::requireAuth();
        
        $programmer_id = isset($_GET['programmer_id']) ? intval($_GET['programmer_id']) : null;
        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;
        
        // If programmer role, force their own ID
        if (Auth::isProgrammer()) {
            $programmer_id = Auth::getUserRefId();
        }
        
        // If no programmer_id specified and user is admin, get all
        if (!$programmer_id && Auth::isAdmin()) {
            $programmer_id = null; // Will get all programmers
        } elseif (!$programmer_id) {
            // QC or other roles shouldn't access this
            http_response_code(403);
            echo json_encode(array("message" => "Access denied."));
            exit();
        }
        
        try {
            $data = getPlanAlokasiData($db, $programmer_id, $start_date, $end_date);
            
            http_response_code(200);
            echo json_encode($data);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(array("message" => "Error: " . $e->getMessage()));
        }
        break;
        
    case 'POST':
    case 'PUT':
        // Only programmers and admins can create/update plan alokasi
        if (!Auth::isProgrammer() && !Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(array("message" => "Only programmers and admins can manage plan alokasi."));
            exit();
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!$data || !isset($data['programmer_id']) || !isset($data['plan_date']) || !isset($data['plan_hours'])) {
            http_response_code(400);
            echo json_encode(array("message" => "Missing required fields: programmer_id, plan_date, plan_hours"));
            exit();
        }
        
        $programmer_id = intval($data['programmer_id']);
        $plan_date = $data['plan_date'];
        $plan_hours = floatval($data['plan_hours']);
        
        // If programmer role, force their own ID
        if (Auth::isProgrammer() && $programmer_id != Auth::getUserRefId()) {
            http_response_code(403);
            echo json_encode(array("message" => "You can only manage your own plan alokasi."));
            exit();
        }
        
        // Validate plan_hours
        if ($plan_hours < 0 || $plan_hours > 24) {
            http_response_code(400);
            echo json_encode(array("message" => "Plan hours must be between 0 and 24."));
            exit();
        }
        
        // Validate date format
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $plan_date)) {
            http_response_code(400);
            echo json_encode(array("message" => "Invalid date format. Use YYYY-MM-DD."));
            exit();
        }
        
        try {
            // Check if record exists
            $checkQuery = "SELECT id FROM programmer_plan_alokasi WHERE programmer_id = :programmer_id AND plan_date = :plan_date";
            $checkStmt = $db->prepare($checkQuery);
            $checkStmt->bindParam(':programmer_id', $programmer_id);
            $checkStmt->bindParam(':plan_date', $plan_date);
            $checkStmt->execute();
            
            if ($checkStmt->rowCount() > 0) {
                // Update existing record
                $updateQuery = "UPDATE programmer_plan_alokasi 
                               SET plan_hours = :plan_hours, updated_at = CURRENT_TIMESTAMP 
                               WHERE programmer_id = :programmer_id AND plan_date = :plan_date";
                $updateStmt = $db->prepare($updateQuery);
                $updateStmt->bindParam(':plan_hours', $plan_hours);
                $updateStmt->bindParam(':programmer_id', $programmer_id);
                $updateStmt->bindParam(':plan_date', $plan_date);
                
                if ($updateStmt->execute()) {
                    http_response_code(200);
                    echo json_encode(array("message" => "Plan alokasi updated successfully."));
                } else {
                    throw new Exception("Failed to update plan alokasi.");
                }
            } else {
                // Insert new record
                $insertQuery = "INSERT INTO programmer_plan_alokasi (programmer_id, plan_date, plan_hours) 
                               VALUES (:programmer_id, :plan_date, :plan_hours)";
                $insertStmt = $db->prepare($insertQuery);
                $insertStmt->bindParam(':programmer_id', $programmer_id);
                $insertStmt->bindParam(':plan_date', $plan_date);
                $insertStmt->bindParam(':plan_hours', $plan_hours);
                
                if ($insertStmt->execute()) {
                    http_response_code(201);
                    echo json_encode(array("message" => "Plan alokasi created successfully."));
                } else {
                    throw new Exception("Failed to create plan alokasi.");
                }
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(array("message" => "Error: " . $e->getMessage()));
        }
        break;
        
    case 'DELETE':
        // Only programmers and admins can delete plan alokasi
        if (!Auth::isProgrammer() && !Auth::isAdmin()) {
            http_response_code(403);
            echo json_encode(array("message" => "Only programmers and admins can delete plan alokasi."));
            exit();
        }
        
        $data = json_decode(file_get_contents("php://input"), true);
        
        if (!$data || !isset($data['programmer_id']) || !isset($data['plan_date'])) {
            http_response_code(400);
            echo json_encode(array("message" => "Missing required fields: programmer_id, plan_date"));
            exit();
        }
        
        $programmer_id = intval($data['programmer_id']);
        $plan_date = $data['plan_date'];
        
        // If programmer role, force their own ID
        if (Auth::isProgrammer() && $programmer_id != Auth::getUserRefId()) {
            http_response_code(403);
            echo json_encode(array("message" => "You can only delete your own plan alokasi."));
            exit();
        }
        
        try {
            $deleteQuery = "DELETE FROM programmer_plan_alokasi WHERE programmer_id = :programmer_id AND plan_date = :plan_date";
            $deleteStmt = $db->prepare($deleteQuery);
            $deleteStmt->bindParam(':programmer_id', $programmer_id);
            $deleteStmt->bindParam(':plan_date', $plan_date);
            
            if ($deleteStmt->execute()) {
                http_response_code(200);
                echo json_encode(array("message" => "Plan alokasi deleted successfully."));
            } else {
                throw new Exception("Failed to delete plan alokasi.");
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(array("message" => "Error: " . $e->getMessage()));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}

function getPlanAlokasiData($db, $programmer_id = null, $start_date = null, $end_date = null) {
    // Set default date range if not provided (current week)
    if (!$start_date || !$end_date) {
        $today = new DateTime();
        $start_of_week = clone $today;
        $start_of_week->modify('monday this week');
        $end_of_week = clone $start_of_week;
        $end_of_week->modify('+6 days');
        
        $start_date = $start_of_week->format('Y-m-d');
        $end_date = $end_of_week->format('Y-m-d');
    }
    
    // Get date range array
    $dates = [];
    $current = new DateTime($start_date);
    $end = new DateTime($end_date);
    
    while ($current <= $end) {
        $dates[] = $current->format('Y-m-d');
        $current->modify('+1 day');
    }
    
    // Base query conditions
    $whereConditions = ["DATE(tasks.start_date) BETWEEN :start_date AND :end_date"];
    $params = [
        ':start_date' => $start_date,
        ':end_date' => $end_date
    ];
    
    if ($programmer_id) {
        $whereConditions[] = "tasks.programmer_id = :programmer_id";
        $params[':programmer_id'] = $programmer_id;
    }
    
    $whereClause = implode(' AND ', $whereConditions);
    
    // Get plan alokasi data
    $planQuery = "SELECT ppa.programmer_id, p.name as programmer_name, ppa.plan_date, ppa.plan_hours
                  FROM programmer_plan_alokasi ppa
                  JOIN programmers p ON ppa.programmer_id = p.id
                  WHERE ppa.plan_date BETWEEN :start_date AND :end_date";
    
    if ($programmer_id) {
        $planQuery .= " AND ppa.programmer_id = :programmer_id";
    }
    
    $planQuery .= " ORDER BY ppa.programmer_id, ppa.plan_date";
    
    $planStmt = $db->prepare($planQuery);
    foreach ($params as $key => $value) {
        $planStmt->bindValue($key, $value);
    }
    $planStmt->execute();
    $planData = $planStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get tasks data (planned tasks)
    $tasksQuery = "SELECT tasks.programmer_id, 
                          p.name as programmer_name,
                          DATE(tasks.start_date) as task_date,
                          SUM(tasks.manhour) as total_planned_hours
                   FROM tasks 
                   JOIN programmers p ON tasks.programmer_id = p.id
                   WHERE $whereClause
                   GROUP BY tasks.programmer_id, DATE(tasks.start_date)
                   ORDER BY tasks.programmer_id, task_date";
    
    $tasksStmt = $db->prepare($tasksQuery);
    foreach ($params as $key => $value) {
        $tasksStmt->bindValue($key, $value);
    }
    $tasksStmt->execute();
    $tasksData = $tasksStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get reality data (completed tasks)
    $realityQuery = "SELECT tasks.programmer_id, 
                            p.name as programmer_name,
                            DATE(tasks.start_date) as task_date,
                            SUM(tasks.manhour) as total_completed_hours
                     FROM tasks 
                     JOIN programmers p ON tasks.programmer_id = p.id
                     WHERE $whereClause AND tasks.status IN ('DONE_PROGRAMMER', 'PENDING', 'DONE_QC')
                     GROUP BY tasks.programmer_id, DATE(tasks.start_date)
                     ORDER BY tasks.programmer_id, task_date";
    
    $realityStmt = $db->prepare($realityQuery);
    foreach ($params as $key => $value) {
        $realityStmt->bindValue($key, $value);
    }
    $realityStmt->execute();
    $realityData = $realityStmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get all programmers in the data
    $programmers = [];
    foreach (array_merge($planData, $tasksData, $realityData) as $row) {
        $programmers[$row['programmer_id']] = $row['programmer_name'];
    }
    
    // If specific programmer and no data, get programmer info
    if ($programmer_id && empty($programmers)) {
        $progQuery = "SELECT id, name FROM programmers WHERE id = :programmer_id";
        $progStmt = $db->prepare($progQuery);
        $progStmt->bindParam(':programmer_id', $programmer_id);
        $progStmt->execute();
        $progInfo = $progStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($progInfo) {
            $programmers[$progInfo['id']] = $progInfo['name'];
        }
    }
    
    // Organize data by programmer and date
    $result = [];
    
    foreach ($programmers as $prog_id => $prog_name) {
        $programmerData = [
            'programmer_id' => $prog_id,
            'programmer_name' => $prog_name,
            'dates' => $dates,
            'plan_alokasi' => [],
            'task_yang_akan_dikerjakan' => [],
            'realita' => []
        ];
        
        // Initialize all dates with 0
        foreach ($dates as $date) {
            $programmerData['plan_alokasi'][$date] = 0;
            $programmerData['task_yang_akan_dikerjakan'][$date] = 0;
            $programmerData['realita'][$date] = 0;
        }
        
        // Fill plan alokasi data
        foreach ($planData as $plan) {
            if ($plan['programmer_id'] == $prog_id) {
                $programmerData['plan_alokasi'][$plan['plan_date']] = floatval($plan['plan_hours']);
            }
        }
        
        // Fill tasks data
        foreach ($tasksData as $task) {
            if ($task['programmer_id'] == $prog_id) {
                $programmerData['task_yang_akan_dikerjakan'][$task['task_date']] = floatval($task['total_planned_hours']);
            }
        }
        
        // Fill reality data
        foreach ($realityData as $reality) {
            if ($reality['programmer_id'] == $prog_id) {
                $programmerData['realita'][$reality['task_date']] = floatval($reality['total_completed_hours']);
            }
        }
        
        $result[] = $programmerData;
    }
    
    return [
        'start_date' => $start_date,
        'end_date' => $end_date,
        'dates' => $dates,
        'programmers' => $result
    ];
}
?>