<?php
// api/programmer-qc-assignments.php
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

Auth::requireAuth();

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Get assignments
        $programmer_id = isset($_GET['programmer_id']) ? intval($_GET['programmer_id']) : null;
        $include_inactive = isset($_GET['include_inactive']) && $_GET['include_inactive'] === 'true';
        
        // Build query
        $query = "SELECT pqa.*, 
                  p.name as programmer_name, p.email as programmer_email,
                  qc.name as qc_name, qc.email as qc_email,
                  u.name as assigned_by_name,
                  (SELECT COUNT(*) FROM tasks WHERE qc_id = pqa.qc_id AND status != 'DONE_QC') as current_workload
                  FROM programmer_qc_assignments pqa
                  JOIN programmers p ON pqa.programmer_id = p.id
                  JOIN qc_personnel qc ON pqa.qc_id = qc.id
                  JOIN users u ON pqa.assigned_by = u.id
                  WHERE 1=1";
        
        $params = [];
        
        if ($programmer_id) {
            $query .= " AND pqa.programmer_id = :programmer_id";
            $params[':programmer_id'] = $programmer_id;
        }
        
        if (!$include_inactive) {
            $query .= " AND pqa.is_active = 1";
        }
        
        $query .= " ORDER BY p.name, qc.name";
        
        $stmt = $db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        $assignments = array();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $assignments[] = $row;
        }
        
        http_response_code(200);
        echo json_encode($assignments);
        break;
        
    case 'POST':
        // Create assignment (Admin only)
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->programmer_id) && !empty($data->qc_id)) {
            try {
                // Check if assignment already exists
                $checkQuery = "SELECT id, is_active FROM programmer_qc_assignments 
                              WHERE programmer_id = :programmer_id AND qc_id = :qc_id";
                $checkStmt = $db->prepare($checkQuery);
                $checkStmt->bindParam(':programmer_id', $data->programmer_id);
                $checkStmt->bindParam(':qc_id', $data->qc_id);
                $checkStmt->execute();
                
                if ($checkStmt->rowCount() > 0) {
                    $existing = $checkStmt->fetch(PDO::FETCH_ASSOC);
                    if ($existing['is_active']) {
                        http_response_code(409);
                        echo json_encode(array("message" => "Assignment already exists"));
                    } else {
                        // Reactivate existing assignment
                        $updateQuery = "UPDATE programmer_qc_assignments 
                                       SET is_active = 1, assigned_by = :assigned_by, updated_at = CURRENT_TIMESTAMP 
                                       WHERE id = :id";
                        $updateStmt = $db->prepare($updateQuery);
                        $updateStmt->bindParam(':assigned_by', Auth::getUserId());
                        $updateStmt->bindParam(':id', $existing['id']);
                        
                        if ($updateStmt->execute()) {
                            http_response_code(200);
                            echo json_encode(array("message" => "Assignment reactivated"));
                        }
                    }
                } else {
                    // Create new assignment
                    $insertQuery = "INSERT INTO programmer_qc_assignments 
                                   (programmer_id, qc_id, assigned_by, notes) 
                                   VALUES (:programmer_id, :qc_id, :assigned_by, :notes)";
                    
                    $stmt = $db->prepare($insertQuery);
                    $stmt->bindParam(':programmer_id', $data->programmer_id);
                    $stmt->bindParam(':qc_id', $data->qc_id);
                    $stmt->bindParam(':assigned_by', Auth::getUserId());
                    $stmt->bindParam(':notes', $data->notes);
                    
                    if ($stmt->execute()) {
                        http_response_code(201);
                        echo json_encode(array(
                            "message" => "Assignment created",
                            "id" => $db->lastInsertId()
                        ));
                    }
                }
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode(array("message" => "Error: " . $e->getMessage()));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Missing required fields"));
        }
        break;
        
    case 'DELETE':
        // Deactivate assignment (Admin only)
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents("php://input"));
        
        if (!empty($data->id)) {
            $query = "UPDATE programmer_qc_assignments 
                     SET is_active = 0, updated_at = CURRENT_TIMESTAMP 
                     WHERE id = :id";
            
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $data->id);
            
            if ($stmt->execute()) {
                http_response_code(200);
                echo json_encode(array("message" => "Assignment deactivated"));
            } else {
                http_response_code(500);
                echo json_encode(array("message" => "Failed to deactivate assignment"));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Assignment ID required"));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed"));
        break;
}
?>