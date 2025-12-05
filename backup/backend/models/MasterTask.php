<?php
// models/MasterTask.php - Updated with public methods for upload functionality
class MasterTask {
    private $conn;
    private $table_name = "master_tasks";
    
    public $id;
    public $task_code;
    public $title;
    public $description;
    public $default_manhour;
    public $hw_ui;
    public $hw_ux;
    public $hw_api;
    public $hw_multibahasa;
    public $parent_id;
    public $task_level;
    public $sort_order;
    public $is_active;
    public $usage_count;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Add public method to get database connection
    public function getConnection() {
        return $this->conn;
    }
    
    // Add method to check if task code exists
    public function taskCodeExists($task_code) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE task_code = :task_code";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':task_code', $task_code);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
    
    // Add method to create master task with validation
    public function createWithValidation($data) {
        try {
            // Check if task code already exists
            if ($this->taskCodeExists($data['task_code'])) {
                return array(
                    'success' => false,
                    'message' => "Task code '{$data['task_code']}' already exists."
                );
            }
            
            // Set properties
            $this->task_code = $data['task_code'];
            $this->title = $data['title'];
            $this->description = $data['description'];
            $this->hw_ui = $data['hw_ui'];
            $this->hw_ux = $data['hw_ux'];
            $this->hw_api = $data['hw_api'];
            $this->hw_multibahasa = $data['hw_multibahasa'];
            $this->default_manhour = $data['default_manhour'];
            $this->parent_id = $data['parent_id'];
            $this->task_level = $data['parent_id'] ? 2 : 1;
            $this->sort_order = $data['sort_order'] ?? 0;
            $this->is_active = $data['is_active'] ?? true;
            
            // Create the task
            if ($this->create()) {
                return array(
                    'success' => true,
                    'id' => $this->id,
                    'message' => "Task '{$data['task_code']}' created successfully."
                );
            } else {
                return array(
                    'success' => false,
                    'message' => "Failed to create task '{$data['task_code']}'."
                );
            }
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'message' => "Error creating task: " . $e->getMessage()
            );
        }
    }
    
    public function read() {
        $query = "SELECT mt.*, 
                  parent.task_code as parent_code,
                  parent.title as parent_title
                  FROM " . $this->table_name . " mt
                  LEFT JOIN " . $this->table_name . " parent ON mt.parent_id = parent.id
                  ORDER BY mt.task_level, mt.sort_order, mt.title ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    public function readActive() {
        $query = "SELECT mt.*, 
                  parent.task_code as parent_code,
                  parent.title as parent_title
                  FROM " . $this->table_name . " mt
                  LEFT JOIN " . $this->table_name . " parent ON mt.parent_id = parent.id
                  WHERE mt.is_active = 1 
                  ORDER BY mt.task_level, mt.sort_order, mt.title ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    public function readParentTasks() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE is_active = 1 AND task_level = 1 
                  ORDER BY sort_order, title ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    public function readHierarchical() {
        $query = "SELECT mt.*, 
                  parent.task_code as parent_code,
                  parent.title as parent_title,
                  CASE 
                      WHEN mt.task_level = 1 THEN mt.task_code
                      WHEN mt.task_level = 2 THEN CONCAT(parent.task_code, ' → ', mt.task_code)
                      ELSE mt.task_code
                  END as display_hierarchy
                  FROM " . $this->table_name . " mt
                  LEFT JOIN " . $this->table_name . " parent ON mt.parent_id = parent.id
                  WHERE mt.is_active = 1
                  ORDER BY 
                      COALESCE(parent.sort_order, mt.sort_order),
                      mt.parent_id IS NULL DESC,
                      mt.sort_order, mt.title";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    public function readOne() {
        $query = "SELECT mt.*, 
                  parent.task_code as parent_code,
                  parent.title as parent_title
                  FROM " . $this->table_name . " mt
                  LEFT JOIN " . $this->table_name . " parent ON mt.parent_id = parent.id
                  WHERE mt.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $this->task_code = $row['task_code'];
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->default_manhour = $row['default_manhour'];
            $this->hw_ui = $row['hw_ui'];
            $this->hw_ux = $row['hw_ux'];
            $this->hw_api = $row['hw_api'];
            $this->hw_multibahasa = $row['hw_multibahasa'];
            $this->parent_id = $row['parent_id'];
            $this->task_level = $row['task_level'];
            $this->sort_order = $row['sort_order'];
            $this->is_active = $row['is_active'];
            $this->usage_count = $row['usage_count'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            
            return true;
        }
        
        return false;
    }
    
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (task_code, title, description, hw_ui, hw_ux, hw_api, hw_multibahasa, 
                   parent_id, task_level, sort_order, is_active) 
                  VALUES 
                  (:task_code, :title, :description, :hw_ui, :hw_ux, :hw_api, :hw_multibahasa,
                   :parent_id, :task_level, :sort_order, :is_active)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->task_code = htmlspecialchars(strip_tags($this->task_code));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->hw_ui = floatval($this->hw_ui);
        $this->hw_ux = floatval($this->hw_ux);
        $this->hw_api = floatval($this->hw_api);
        $this->hw_multibahasa = floatval($this->hw_multibahasa);
        $this->is_active = $this->is_active ? 1 : 0;
        
        // Bind values
        $stmt->bindParam(":task_code", $this->task_code);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":hw_ui", $this->hw_ui);
        $stmt->bindParam(":hw_ux", $this->hw_ux);
        $stmt->bindParam(":hw_api", $this->hw_api);
        $stmt->bindParam(":hw_multibahasa", $this->hw_multibahasa);
        $stmt->bindParam(":parent_id", $this->parent_id);
        $stmt->bindParam(":task_level", $this->task_level);
        $stmt->bindParam(":sort_order", $this->sort_order);
        $stmt->bindParam(":is_active", $this->is_active);
        
        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        return false;
    }
    
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET task_code = :task_code,
                      title = :title,
                      description = :description,
                      hw_ui = :hw_ui,
                      hw_ux = :hw_ux,
                      hw_api = :hw_api,
                      hw_multibahasa = :hw_multibahasa,
                      parent_id = :parent_id,
                      task_level = :task_level,
                      sort_order = :sort_order,
                      is_active = :is_active
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->task_code = htmlspecialchars(strip_tags($this->task_code));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->hw_ui = floatval($this->hw_ui);
        $this->hw_ux = floatval($this->hw_ux);
        $this->hw_api = floatval($this->hw_api);
        $this->hw_multibahasa = floatval($this->hw_multibahasa);
        $this->is_active = $this->is_active ? 1 : 0;
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind values
        $stmt->bindParam(":task_code", $this->task_code);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":hw_ui", $this->hw_ui);
        $stmt->bindParam(":hw_ux", $this->hw_ux);
        $stmt->bindParam(":hw_api", $this->hw_api);
        $stmt->bindParam(":hw_multibahasa", $this->hw_multibahasa);
        $stmt->bindParam(":parent_id", $this->parent_id);
        $stmt->bindParam(":task_level", $this->task_level);
        $stmt->bindParam(":sort_order", $this->sort_order);
        $stmt->bindParam(":is_active", $this->is_active);
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    public function delete() {
        // Check if master task is being used
        $checkQuery = "SELECT COUNT(*) as count FROM tasks WHERE master_task_id = :id";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(":id", $this->id);
        $checkStmt->execute();
        
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            // Don't delete, just deactivate
            return $this->deactivate();
        }
        
        // Safe to delete
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    public function deactivate() {
        $query = "UPDATE " . $this->table_name . "
                  SET is_active = 0
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    public function activate() {
        $query = "UPDATE " . $this->table_name . "
                  SET is_active = 1
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    public function getStatistics() {
        $query = "SELECT 
                  mt.*,
                  COUNT(t.id) as actual_usage,
                  AVG(t.manhour) as avg_manhour,
                  SUM(CASE WHEN t.status = 'DONE_QC' THEN 1 ELSE 0 END) as completed_tasks,
                  SUM(CASE WHEN t.status = 'MUST_REVISED' THEN 1 ELSE 0 END) as revised_tasks
                  FROM " . $this->table_name . " mt
                  LEFT JOIN tasks t ON mt.id = t.master_task_id
                  WHERE mt.id = :id
                  GROUP BY mt.id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getAllStatistics() {
        $query = "SELECT 
                  mt.*,
                  parent.task_code as parent_code,
                  parent.title as parent_title,
                  COUNT(t.id) as actual_usage,
                  COALESCE(AVG(t.manhour), 0) as avg_manhour,
                  SUM(CASE WHEN t.status = 'DONE_QC' THEN 1 ELSE 0 END) as completed_tasks,
                  SUM(CASE WHEN t.status = 'MUST_REVISED' THEN 1 ELSE 0 END) as revised_tasks,
                  CASE 
                      WHEN mt.task_level = 1 THEN mt.task_code
                      WHEN mt.task_level = 2 THEN CONCAT(parent.task_code, ' → ', mt.task_code)
                      ELSE mt.task_code
                  END as display_hierarchy,
                  -- Calculate HW percentages
                  CASE 
                      WHEN mt.default_manhour > 0 THEN ROUND((mt.hw_ui / mt.default_manhour) * 100, 1)
                      ELSE 0 
                  END as ui_percentage,
                  CASE 
                      WHEN mt.default_manhour > 0 THEN ROUND((mt.hw_ux / mt.default_manhour) * 100, 1)
                      ELSE 0 
                  END as ux_percentage,
                  CASE 
                      WHEN mt.default_manhour > 0 THEN ROUND((mt.hw_api / mt.default_manhour) * 100, 1)
                      ELSE 0 
                  END as api_percentage,
                  CASE 
                      WHEN mt.default_manhour > 0 THEN ROUND((mt.hw_multibahasa / mt.default_manhour) * 100, 1)
                      ELSE 0 
                  END as multibahasa_percentage
                  FROM " . $this->table_name . " mt
                  LEFT JOIN " . $this->table_name . " parent ON mt.parent_id = parent.id
                  LEFT JOIN tasks t ON mt.id = t.master_task_id
                  GROUP BY mt.id
                  ORDER BY mt.task_level, mt.sort_order, mt.title";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    
    public function generateTaskCode($parent_id = null) {
        if ($parent_id) {
            // Get parent task code
            $query = "SELECT task_code FROM " . $this->table_name . " WHERE id = :parent_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":parent_id", $parent_id);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $parent = $stmt->fetch(PDO::FETCH_ASSOC);
                $parent_code = $parent['task_code'];
                
                // Get next sub-task number
                $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " 
                          WHERE parent_id = :parent_id";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(":parent_id", $parent_id);
                $stmt->execute();
                
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $next_number = $result['count'] + 1;
                
                return $parent_code . '-' . $next_number;
            }
        }
        
        // Generate parent task code
        $query = "SELECT COUNT(*) as count FROM " . $this->table_name . " 
                  WHERE task_level = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $next_number = $result['count'] + 1;
        
        return 'LD-' . $next_number;
    }
    
    public function getSubTasks($parent_id) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE parent_id = :parent_id AND is_active = 1
                  ORDER BY sort_order, title";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":parent_id", $parent_id);
        $stmt->execute();
        
        return $stmt;
    }
    
    public function getTasksByParent() {
        $query = "SELECT 
                  p.id as parent_id,
                  p.task_code as parent_code,
                  p.title as parent_title,
                  s.id as sub_id,
                  s.task_code as sub_code,
                  s.title as sub_title,
                  s.default_manhour,
                  s.hw_ui,
                  s.hw_ux,
                  s.hw_api,
                  s.hw_multibahasa,
                  s.usage_count
                  FROM " . $this->table_name . " p
                  LEFT JOIN " . $this->table_name . " s ON p.id = s.parent_id
                  WHERE p.task_level = 1 AND p.is_active = 1
                  ORDER BY p.sort_order, s.sort_order";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    
    public function incrementUsage() {
        $query = "UPDATE " . $this->table_name . "
                  SET usage_count = usage_count + 1
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }
    
    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE (title LIKE :keyword OR description LIKE :keyword)
                  AND is_active = 1
                  ORDER BY title ASC";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->execute();
        
        return $stmt;
    }
    
    // New method to get HW breakdown for reporting
    public function getHWBreakdown() {
        $query = "SELECT 
                  mt.*,
                  parent.task_code as parent_code,
                  parent.title as parent_title,
                  CASE 
                      WHEN mt.default_manhour > 0 THEN ROUND((mt.hw_ui / mt.default_manhour) * 100, 1)
                      ELSE 0 
                  END as ui_percentage,
                  CASE 
                      WHEN mt.default_manhour > 0 THEN ROUND((mt.hw_ux / mt.default_manhour) * 100, 1)
                      ELSE 0 
                  END as ux_percentage,
                  CASE 
                      WHEN mt.default_manhour > 0 THEN ROUND((mt.hw_api / mt.default_manhour) * 100, 1)
                      ELSE 0 
                  END as api_percentage,
                  CASE 
                      WHEN mt.default_manhour > 0 THEN ROUND((mt.hw_multibahasa / mt.default_manhour) * 100, 1)
                      ELSE 0 
                  END as multibahasa_percentage
                  FROM " . $this->table_name . " mt
                  LEFT JOIN " . $this->table_name . " parent ON mt.parent_id = parent.id
                  WHERE mt.is_active = 1
                  ORDER BY mt.task_level, mt.sort_order, mt.title";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }
    
    // Method to get total HW by type across all active tasks
    public function getTotalHWByType() {
        $query = "SELECT 
                  SUM(hw_ui) as total_hw_ui,
                  SUM(hw_ux) as total_hw_ux,
                  SUM(hw_api) as total_hw_api,
                  SUM(hw_multibahasa) as total_hw_multibahasa,
                  SUM(default_manhour) as total_manhour,
                  COUNT(*) as total_tasks
                  FROM " . $this->table_name . "
                  WHERE is_active = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>