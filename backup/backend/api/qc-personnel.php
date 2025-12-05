<?php
include_once '../config/database.php';
include_once '../models/QCPersonnel.php';

$database = new Database();
$db = $database->getConnection();
$qc = new QCPersonnel($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $stmt = $qc->read();
        $num = $stmt->rowCount();
        
        if($num > 0) {
            $qc_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                
                $qc_item = array(
                    "id" => $id,
                    "name" => $name,
                    "email" => $email,
                    "created_at" => $created_at,
                    "updated_at" => $updated_at
                );
                
                array_push($qc_arr, $qc_item);
            }
            
            http_response_code(200);
            echo json_encode($qc_arr);
        } else {
            http_response_code(200);
            echo json_encode(array());
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->name) && !empty($data->email)) {
            $qc->name = $data->name;
            $qc->email = $data->email;
            
            if($qc->create()) {
                http_response_code(201);
                echo json_encode(array("message" => "QC Personnel was created."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to create QC Personnel."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to create QC Personnel. Data is incomplete."));
        }
        break;
}
?>