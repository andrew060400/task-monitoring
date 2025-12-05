<?php
// api/master-task-assignments.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../config/database.php';
include_once '../auth_middleware.php';

// Require authentication but not admin-only
Auth::requireAuth();

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Get assignments for a master task
        $master_task_id = isset($_GET['master_task_id']) ? intval($_GET['master_task_id']) : null;
        
        if (!$master_task_id) {
            http_response_code(400);
            echo json_encode(array("message" => "Master task ID required"));
            exit();
        }
        
        // Build query based on user role
        if (Auth::isAdmin()) {
            // Admin can see all assignments
            $query = "SELECT mta.*, 
                      p.name as programmer_name, 
                      qc.name as qc_name,
                      (SELECT COUNT(*) FROM tasks t 
                       WHERE t.qc_id = mta.qc_id 
                       AND t.status NOT IN ('DONE_QC', 'PENDING')) as current_workload
                  FROM master_task_assignments mta
                  JOIN programmers p ON mta.programmer_id = p.id
                  JOIN qc_personnel qc ON mta.qc_id = qc.id
                  WHERE mta.master_task_id = :master_task_id
                  ORDER BY mta.programmer_id, mta.qc_id";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(":master_task_id", $master_task_id);
            
        } else if (Auth::isProgrammer()) {
            // Programmer can only see their own assignments
            $programmer_id = Auth::getUserRefId();
            
            $query = "SELECT mta.*, 
                      p.name as programmer_name, 
                      qc.name as qc_name,
                      (SELECT COUNT(*) FROM tasks t 
                       WHERE t.qc_id = mta.qc_id 
                       AND t.status NOT IN ('DONE_QC', 'PENDING')) as current_workload
                  FROM master_task_assignments mta
                  JOIN programmers p ON mta.programmer_id = p.id
                  JOIN qc_personnel qc ON mta.qc_id = qc.id
                  WHERE mta.master_task_id = :master_task_id
                  AND mta.programmer_id = :programmer_id
                  ORDER BY mta.qc_id";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(":master_task_id", $master_task_id);
            $stmt->bindParam(":programmer_id", $programmer_id);
            
        } else {
            // QC users cannot access this endpoint
            http_response_code(403);
            echo json_encode(array("message" => "Access denied"));
            exit();
        }
        
        $stmt->execute();
        
        $assignments = array();
        while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $assignments[] = $row;
        }
        
        http_response_code(200);
        echo json_encode($assignments);
        break;
        
    case 'POST':
        // Only admin can create assignments
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents("php://input"));
        
        if (empty($data->master_task_id) || empty($data->programmer_id) || empty($data->qc_id)) {
            http_response_code(400);
            echo json_encode(array("message" => "Missing required fields"));
            exit();
        }
        
        // Check if assignment already exists
        $check_query = "SELECT id FROM master_task_assignments 
                       WHERE master_task_id = :master_task_id 
                       AND programmer_id = :programmer_id 
                       AND qc_id = :qc_id";
        
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(":master_task_id", $data->master_task_id);
        $check_stmt->bindParam(":programmer_id", $data->programmer_id);
        $check_stmt->bindParam(":qc_id", $data->qc_id);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() > 0) {
            http_response_code(409);
            echo json_encode(array("message" => "Assignment already exists"));
            exit();
        }
        
        // Create new assignment
        $insert_query = "INSERT INTO master_task_assignments 
                        (master_task_id, programmer_id, qc_id) 
                        VALUES (:master_task_id, :programmer_id, :qc_id)";
        
        $insert_stmt = $db->prepare($insert_query);
        $insert_stmt->bindParam(":master_task_id", $data->master_task_id);
        $insert_stmt->bindParam(":programmer_id", $data->programmer_id);
        $insert_stmt->bindParam(":qc_id", $data->qc_id);
        
        if ($insert_stmt->execute()) {
            http_response_code(201);
            echo json_encode(array(
                "message" => "Assignment created successfully",
                "id" => $db->lastInsertId()
            ));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to create assignment"));
        }
        break;
        
    case 'DELETE':
        // Only admin can delete assignments
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents("php://input"));
        
        if (empty($data->id)) {
            http_response_code(400);
            echo json_encode(array("message" => "Assignment ID required"));
            exit();
        }
        
        $delete_query = "DELETE FROM master_task_assignments WHERE id = :id";
        $delete_stmt = $db->prepare($delete_query);
        $delete_stmt->bindParam(":id", $data->id);
        
        if ($delete_stmt->execute()) {
            http_response_code(200);
            echo json_encode(array("message" => "Assignment deleted successfully"));
        } else {
            http_response_code(503);
            echo json_encode(array("message" => "Unable to delete assignment"));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        break;
}
?>