<?php
// api/master-tasks.php - Updated with HW support
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once '../config/database.php';
include_once '../models/MasterTask.php';
include_once '../auth_middleware.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$database = new Database();
$db = $database->getConnection();
$masterTask = new MasterTask($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        Auth::requireAuth();
        
        $activeOnly = isset($_GET['active_only']) && $_GET['active_only'] === 'true';
        $hierarchical = isset($_GET['hierarchical']) && $_GET['hierarchical'] === 'true';
        $parentOnly = isset($_GET['parent_only']) && $_GET['parent_only'] === 'true';
        $hwBreakdown = isset($_GET['hw_breakdown']) && $_GET['hw_breakdown'] === 'true';
        
        if ($hwBreakdown) {
            // Get HW breakdown for reporting
            $stmt = $masterTask->getHWBreakdown();
        } else if ($activeOnly && $hierarchical) {
            // Get hierarchical structure for dropdown
            $stmt = $masterTask->readHierarchical();
        } else if ($activeOnly && $parentOnly) {
            // Get only parent tasks for main dropdown
            $stmt = $masterTask->readParentTasks();
        } else if ($activeOnly) {
            // Get flat active tasks
            $stmt = $masterTask->readActive();
        } else {
            // Admin view with full statistics
            Auth::requireAdmin();
            $stmt = $masterTask->getAllStatistics();
        }
        
        $num = $stmt->rowCount();
        
        if($num > 0) {
            $master_tasks_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($activeOnly && !$hierarchical && !$parentOnly && !$hwBreakdown) {
                    // Simple format for basic dropdown
                    $master_task_item = array(
                        "id" => $row['id'],
                        "task_code" => $row['task_code'],
                        "title" => $row['title'],
                        "description" => $row['description'],
                        "default_manhour" => $row['default_manhour'],
                        "hw_ui" => $row['hw_ui'],
                        "hw_ux" => $row['hw_ux'],
                        "hw_api" => $row['hw_api'],
                        "hw_multibahasa" => $row['hw_multibahasa'],
                        "parent_id" => $row['parent_id'],
                        "task_level" => $row['task_level']
                    );
                } else if ($hierarchical) {
                    // Hierarchical format with display text
                    $master_task_item = array(
                        "id" => $row['id'],
                        "task_code" => $row['task_code'],
                        "title" => $row['title'],
                        "description" => $row['description'],
                        "default_manhour" => $row['default_manhour'],
                        "hw_ui" => $row['hw_ui'],
                        "hw_ux" => $row['hw_ux'],
                        "hw_api" => $row['hw_api'],
                        "hw_multibahasa" => $row['hw_multibahasa'],
                        "parent_id" => $row['parent_id'],
                        "parent_code" => $row['parent_code'],
                        "parent_title" => $row['parent_title'],
                        "task_level" => $row['task_level'],
                        "sort_order" => $row['sort_order'],
                        "display_hierarchy" => $row['display_hierarchy'],
                        "display_text" => $row['task_level'] == 1 ? 
                            $row['task_code'] . ' - ' . $row['title'] :
                            '  └─ ' . $row['task_code'] . ' - ' . $row['title']
                    );
                } else if ($hwBreakdown) {
                    // HW breakdown format for reporting
                    $master_task_item = array(
                        "id" => $row['id'],
                        "task_code" => $row['task_code'],
                        "title" => $row['title'],
                        "description" => $row['description'],
                        "default_manhour" => $row['default_manhour'],
                        "hw_ui" => $row['hw_ui'],
                        "hw_ux" => $row['hw_ux'],
                        "hw_api" => $row['hw_api'],
                        "hw_multibahasa" => $row['hw_multibahasa'],
                        "parent_id" => $row['parent_id'],
                        "parent_code" => $row['parent_code'],
                        "parent_title" => $row['parent_title'],
                        "task_level" => $row['task_level'],
                        "sort_order" => $row['sort_order'],
                        "is_active" => $row['is_active'],
                        "ui_percentage" => $row['ui_percentage'],
                        "ux_percentage" => $row['ux_percentage'],
                        "api_percentage" => $row['api_percentage'],
                        "multibahasa_percentage" => $row['multibahasa_percentage'],
                        "created_at" => $row['created_at'],
                        "updated_at" => $row['updated_at']
                    );
                } else {
                    // Full format with statistics for admin
                    $master_task_item = array(
                        "id" => $row['id'],
                        "task_code" => $row['task_code'],
                        "title" => $row['title'],
                        "description" => $row['description'],
                        "default_manhour" => $row['default_manhour'],
                        "hw_ui" => $row['hw_ui'],
                        "hw_ux" => $row['hw_ux'],
                        "hw_api" => $row['hw_api'],
                        "hw_multibahasa" => $row['hw_multibahasa'],
                        "parent_id" => $row['parent_id'],
                        "parent_code" => $row['parent_code'] ?? null,
                        "parent_title" => $row['parent_title'] ?? null,
                        "task_level" => $row['task_level'],
                        "sort_order" => $row['sort_order'],
                        "is_active" => $row['is_active'],
                        "usage_count" => $row['usage_count'],
                        "actual_usage" => $row['actual_usage'] ?? 0,
                        "avg_manhour" => round($row['avg_manhour'] ?? 0, 2),
                        "completed_tasks" => $row['completed_tasks'] ?? 0,
                        "revised_tasks" => $row['revised_tasks'] ?? 0,
                        "ui_percentage" => $row['ui_percentage'] ?? 0,
                        "ux_percentage" => $row['ux_percentage'] ?? 0,
                        "api_percentage" => $row['api_percentage'] ?? 0,
                        "multibahasa_percentage" => $row['multibahasa_percentage'] ?? 0,
                        "created_at" => $row['created_at'],
                        "updated_at" => $row['updated_at'],
                        "display_hierarchy" => $row['display_hierarchy'] ?? $row['task_code']
                    );
                }
                
                array_push($master_tasks_arr, $master_task_item);
            }
            
            // Add summary data if requested
            if (isset($_GET['include_summary']) && $_GET['include_summary'] === 'true') {
                $totalHW = $masterTask->getTotalHWByType();
                
                http_response_code(200);
                echo json_encode(array(
                    "data" => $master_tasks_arr,
                    "summary" => $totalHW
                ));
            } else {
                http_response_code(200);
                echo json_encode($master_tasks_arr);
            }
        } else {
            http_response_code(200);
            echo json_encode(array());
        }
        break;
        
    // Update the POST case in master-tasks.php
    case 'POST':
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->title)) {
            // Start transaction
            $db->beginTransaction();
            
            try {
                // Generate task_code if not provided
                if (empty($data->task_code)) {
                    $data->task_code = $masterTask->generateTaskCode($data->parent_id);
                }
                
                $masterTask->task_code = $data->task_code;
                $masterTask->title = $data->title;
                $masterTask->description = $data->description ?? '';
                
                // Handle HW values
                $masterTask->hw_ui = floatval($data->hw_ui ?? 0);
                $masterTask->hw_ux = floatval($data->hw_ux ?? 0);
                $masterTask->hw_api = floatval($data->hw_api ?? 0);
                $masterTask->hw_multibahasa = floatval($data->hw_multibahasa ?? 0);
                
                // Calculate default_manhour as sum of all HW values
                $masterTask->default_manhour = $masterTask->hw_ui + $masterTask->hw_ux + 
                                            $masterTask->hw_api + $masterTask->hw_multibahasa;
                
                $masterTask->parent_id = $data->parent_id ?? null;
                $masterTask->task_level = $data->parent_id ? 2 : 1;
                $masterTask->sort_order = $data->sort_order ?? 0;
                $masterTask->is_active = $data->is_active ?? true;
                
                if($masterTask->create()) {
                    $master_task_id = $masterTask->id;
                    
                    // Handle assignments if provided
                    if (!empty($data->assignments) && is_array($data->assignments)) {
                        foreach ($data->assignments as $assignment) {
                            if (!empty($assignment->programmer_id) && !empty($assignment->qc_id)) {
                                $insertQuery = "INSERT INTO master_task_assignments 
                                            (master_task_id, programmer_id, qc_id) 
                                            VALUES (:master_task_id, :programmer_id, :qc_id)";
                                
                                $stmt = $db->prepare($insertQuery);
                                $stmt->bindParam(':master_task_id', $master_task_id);
                                $stmt->bindParam(':programmer_id', $assignment->programmer_id);
                                $stmt->bindParam(':qc_id', $assignment->qc_id);
                                
                                if (!$stmt->execute()) {
                                    throw new Exception("Failed to create assignment");
                                }
                            }
                        }
                    }
                    
                    $db->commit();
                    
                    http_response_code(201);
                    echo json_encode(array(
                        "message" => "Master task was created with assignments.",
                        "id" => $master_task_id,
                        "task_code" => $masterTask->task_code,
                        "total_manhour" => $masterTask->default_manhour,
                        "hw_breakdown" => array(
                            "hw_ui" => $masterTask->hw_ui,
                            "hw_ux" => $masterTask->hw_ux,
                            "hw_api" => $masterTask->hw_api,
                            "hw_multibahasa" => $masterTask->hw_multibahasa
                        )
                    ));
                } else {
                    throw new Exception("Failed to create master task");
                }
            } catch (Exception $e) {
                $db->rollback();
                http_response_code(503);
                echo json_encode(array("message" => $e->getMessage()));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to create master task. Title is required."));
        }
        break;
        
    // Update the PUT case in master-tasks.php
    case 'PUT':
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->id)) {
            $masterTask->id = $data->id;
            
            if ($masterTask->readOne()) {
                $db->beginTransaction();
                
                try {
                    $masterTask->task_code = $data->task_code ?? $masterTask->task_code;
                    $masterTask->title = $data->title ?? $masterTask->title;
                    $masterTask->description = $data->description ?? $masterTask->description;
                    
                    // Handle HW values
                    $masterTask->hw_ui = isset($data->hw_ui) ? floatval($data->hw_ui) : $masterTask->hw_ui;
                    $masterTask->hw_ux = isset($data->hw_ux) ? floatval($data->hw_ux) : $masterTask->hw_ux;
                    $masterTask->hw_api = isset($data->hw_api) ? floatval($data->hw_api) : $masterTask->hw_api;
                    $masterTask->hw_multibahasa = isset($data->hw_multibahasa) ? floatval($data->hw_multibahasa) : $masterTask->hw_multibahasa;
                    
                    // Recalculate default_manhour if HW values changed
                    if (isset($data->hw_ui) || isset($data->hw_ux) || isset($data->hw_api) || isset($data->hw_multibahasa)) {
                        $masterTask->default_manhour = $masterTask->hw_ui + $masterTask->hw_ux + 
                                                    $masterTask->hw_api + $masterTask->hw_multibahasa;
                    } else {
                        $masterTask->default_manhour = $data->default_manhour ?? $masterTask->default_manhour;
                    }
                    
                    $masterTask->parent_id = $data->parent_id ?? $masterTask->parent_id;
                    $masterTask->task_level = $data->parent_id ? 2 : 1;
                    $masterTask->sort_order = $data->sort_order ?? $masterTask->sort_order;
                    $masterTask->is_active = isset($data->is_active) ? $data->is_active : $masterTask->is_active;
                    
                    if($masterTask->update()) {
                        // Handle assignments update
                        if (isset($data->assignments)) {
                            // Delete existing assignments
                            $deleteQuery = "DELETE FROM master_task_assignments WHERE master_task_id = :master_task_id";
                            $deleteStmt = $db->prepare($deleteQuery);
                            $deleteStmt->bindParam(':master_task_id', $masterTask->id);
                            $deleteStmt->execute();
                            
                            // Insert new assignments
                            if (is_array($data->assignments)) {
                                foreach ($data->assignments as $assignment) {
                                    if (!empty($assignment->programmer_id) && !empty($assignment->qc_id)) {
                                        $insertQuery = "INSERT INTO master_task_assignments 
                                                    (master_task_id, programmer_id, qc_id) 
                                                    VALUES (:master_task_id, :programmer_id, :qc_id)";
                                        
                                        $stmt = $db->prepare($insertQuery);
                                        $stmt->bindParam(':master_task_id', $masterTask->id);
                                        $stmt->bindParam(':programmer_id', $assignment->programmer_id);
                                        $stmt->bindParam(':qc_id', $assignment->qc_id);
                                        
                                        if (!$stmt->execute()) {
                                            throw new Exception("Failed to create assignment");
                                        }
                                    }
                                }
                            }
                        }
                        
                        $db->commit();
                        
                        http_response_code(200);
                        echo json_encode(array(
                            "message" => "Master task was updated with assignments.",
                            "total_manhour" => $masterTask->default_manhour,
                            "hw_breakdown" => array(
                                "hw_ui" => $masterTask->hw_ui,
                                "hw_ux" => $masterTask->hw_ux,
                                "hw_api" => $masterTask->hw_api,
                                "hw_multibahasa" => $masterTask->hw_multibahasa
                            )
                        ));
                    } else {
                        throw new Exception("Failed to update master task");
                    }
                } catch (Exception $e) {
                    $db->rollback();
                    http_response_code(503);
                    echo json_encode(array("message" => $e->getMessage()));
                }
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "Master task not found."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to update master task. ID is missing."));
        }
        break;
        
    case 'DELETE':
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->id)) {
            $masterTask->id = $data->id;
            
            if($masterTask->delete()) {
                http_response_code(200);
                echo json_encode(array("message" => "Master task was deleted or deactivated."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to delete master task."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to delete master task. ID is missing."));
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(array("message" => "Method not allowed."));
        break;
}
?>