<?php
namespace App\Controllers;
use App\Models\MasterTaskAssignmentModel;
use CodeIgniter\Controller;

class TestModel extends Controller {
    public function index() {
        $model = new MasterTaskAssignmentModel();
        try {
            $result = $model->first();
            echo "Result: " . json_encode($result) . "\n";
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage() . "\n";
        }
    }
}
