<?php
include_once '../config/database.php';
include_once '../models/Programmer.php';

$database = new Database();
$db = $database->getConnection();
$programmer = new Programmer($db);

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $stmt = $programmer->read();
        $num = $stmt->rowCount();
        
        if($num > 0) {
            $programmers_arr = array();
            
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                extract($row);
                
                $programmer_item = array(
                    "id" => $id,
                    "name" => $name,
                    "email" => $email,
                    "has_revision" => $programmer->hasMustRevisedTask($id),
                    "created_at" => $created_at,
                    "updated_at" => $updated_at
                );
                
                array_push($programmers_arr, $programmer_item);
            }
            
            http_response_code(200);
            echo json_encode($programmers_arr);
        } else {
            http_response_code(200);
            echo json_encode(array());
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if(!empty($data->name) && !empty($data->email)) {
            $programmer->name = $data->name;
            $programmer->email = $data->email;
            
            if($programmer->create()) {
                http_response_code(201);
                echo json_encode(array("message" => "Programmer was created."));
            } else {
                http_response_code(503);
                echo json_encode(array("message" => "Unable to create programmer."));
            }
        } else {
            http_response_code(400);
            echo json_encode(array("message" => "Unable to create programmer. Data is incomplete."));
        }
        break;
}
?>