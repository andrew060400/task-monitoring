<?php
// models/Task.php - Updated with master task support
class Task {
    private $conn;
    private $table_name = "tasks";
    
    public $id;
    public $master_task_id;
    public $title;
    public $description;
    public $programmer_id;
    public $qc_id;
    public $manhour;
    public $status;
    public $start_date;
    public $end_date;
    public $revision_notes;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function read() {
        $query = "SELECT t.*, 
                  p.name as programmer_name, 
                  q.name as qc_name,
                  mt.title as master_task_title
                  FROM " . $this->table_name . " t
                  LEFT JOIN programmers p ON t.programmer_id = p.id
                  LEFT JOIN qc_personnel q ON t.qc_id = q.id
                  LEFT JOIN master_tasks mt ON t.master_task_id = mt.id
                  ORDER BY t.start_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    public function readForProgrammer($programmer_id) {
        $query = "SELECT t.*, 
                  p.name as programmer_name, 
                  q.name as qc_name,
                  mt.title as master_task_title
                  FROM " . $this->table_name . " t
                  LEFT JOIN programmers p ON t.programmer_id = p.id
                  LEFT JOIN qc_personnel q ON t.qc_id = q.id
                  LEFT JOIN master_tasks mt ON t.master_task_id = mt.id
                  WHERE t.programmer_id = :programmer_id
                  ORDER BY t.start_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":programmer_id", $programmer_id);
        $stmt->execute();
        return $stmt;
    }
    
    public function readForQC($qc_id) {
        $query = "SELECT t.*, 
                  p.name as programmer_name, 
                  q.name as qc_name,
                  mt.title as master_task_title
                  FROM " . $this->table_name . " t
                  LEFT JOIN programmers p ON t.programmer_id = p.id
                  LEFT JOIN qc_personnel q ON t.qc_id = q.id
                  LEFT JOIN master_tasks mt ON t.master_task_id = mt.id
                  WHERE t.qc_id = :qc_id
                  ORDER BY t.start_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":qc_id", $qc_id);
        $stmt->execute();
        return $stmt;
    }
    
    public function readOne() {
        $query = "SELECT t.*, 
                  p.name as programmer_name, 
                  q.name as qc_name,
                  mt.title as master_task_title
                  FROM " . $this->table_name . " t
                  LEFT JOIN programmers p ON t.programmer_id = p.id
                  LEFT JOIN qc_personnel q ON t.qc_id = q.id
                  LEFT JOIN master_tasks mt ON t.master_task_id = mt.id
                  WHERE t.id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        
        return false;
    }
    
    public function readByDateRange($start_date, $end_date) {
        $query = "SELECT t.*, 
                  p.name as programmer_name, 
                  q.name as qc_name,
                  mt.title as master_task_title
                  FROM " . $this->table_name . " t
                  LEFT JOIN programmers p ON t.programmer_id = p.id
                  LEFT JOIN qc_personnel q ON t.qc_id = q.id
                  LEFT JOIN master_tasks mt ON t.master_task_id = mt.id
                  WHERE t.start_date >= :start_date 
                  AND t.start_date <= :end_date
                  ORDER BY t.start_date";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":start_date", $start_date);
        $stmt->bindParam(":end_date", $end_date);
        $stmt->execute();
        return $stmt;
    }
    
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (master_task_id, title, description, programmer_id, qc_id, manhour, status, start_date, end_date) 
                  VALUES 
                  (:master_task_id, :title, :description, :programmer_id, :qc_id, :manhour, :status, :start_date, :end_date)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->status = htmlspecialchars(strip_tags($this->status));
        
        // Bind values
        $stmt->bindParam(":master_task_id", $this->master_task_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":programmer_id", $this->programmer_id);
        $stmt->bindParam(":qc_id", $this->qc_id);
        $stmt->bindParam(":manhour", $this->manhour);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":start_date", $this->start_date);
        $stmt->bindParam(":end_date", $this->end_date);
        
        if($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            
            // Update master task usage count if master_task_id is provided
            if ($this->master_task_id) {
                $this->updateMasterTaskUsage();
            }
            
            return true;
        }
        return false;
    }
    
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET master_task_id = :master_task_id,
                      title = :title,
                      description = :description,
                      programmer_id = :programmer_id,
                      qc_id = :qc_id,
                      manhour = :manhour,
                      status = :status,
                      start_date = :start_date,
                      end_date = :end_date,
                      revision_notes = :revision_notes
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->revision_notes = htmlspecialchars(strip_tags($this->revision_notes));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind values
        $stmt->bindParam(":master_task_id", $this->master_task_id);
        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":programmer_id", $this->programmer_id);
        $stmt->bindParam(":qc_id", $this->qc_id);
        $stmt->bindParam(":manhour", $this->manhour);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":start_date", $this->start_date);
        $stmt->bindParam(":end_date", $this->end_date);
        $stmt->bindParam(":revision_notes", $this->revision_notes);
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    public function updateStatus() {
        $query = "UPDATE " . $this->table_name . "
                  SET status = :status,
                      revision_notes = :revision_notes
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->revision_notes = htmlspecialchars(strip_tags($this->revision_notes));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind parameters
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":revision_notes", $this->revision_notes);
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    
    private function updateMasterTaskUsage() {
        $query = "UPDATE master_tasks 
                  SET usage_count = usage_count + 1 
                  WHERE id = :master_task_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":master_task_id", $this->master_task_id);
        $stmt->execute();
    }
    
    public function getStatistics() {
        $query = "SELECT 
                  COUNT(*) as total,
                  SUM(CASE WHEN status = 'BELUM_DIKERJAKAN' THEN 1 ELSE 0 END) as belum_dikerjakan,
                  SUM(CASE WHEN status = 'DONE_PROGRAMMER' THEN 1 ELSE 0 END) as done_programmer,
                  SUM(CASE WHEN status = 'MUST_REVISED' THEN 1 ELSE 0 END) as must_revised,
                  SUM(CASE WHEN status = 'PENDING' THEN 1 ELSE 0 END) as pending,
                  SUM(CASE WHEN status = 'DONE_QC' THEN 1 ELSE 0 END) as done_qc,
                  SUM(manhour) as total_manhours
                  FROM " . $this->table_name;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getStatisticsForProgrammer($programmer_id) {
        $query = "SELECT 
                  COUNT(*) as total,
                  SUM(CASE WHEN status = 'BELUM_DIKERJAKAN' THEN 1 ELSE 0 END) as belum_dikerjakan,
                  SUM(CASE WHEN status = 'DONE_PROGRAMMER' THEN 1 ELSE 0 END) as done_programmer,
                  SUM(CASE WHEN status = 'MUST_REVISED' THEN 1 ELSE 0 END) as must_revised,
                  SUM(CASE WHEN status = 'PENDING' THEN 1 ELSE 0 END) as pending,
                  SUM(CASE WHEN status = 'DONE_QC' THEN 1 ELSE 0 END) as done_qc,
                  SUM(manhour) as total_manhours
                  FROM " . $this->table_name . "
                  WHERE programmer_id = :programmer_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":programmer_id", $programmer_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getStatisticsForQC($qc_id) {
        $query = "SELECT 
                  COUNT(*) as total,
                  SUM(CASE WHEN status = 'BELUM_DIKERJAKAN' THEN 1 ELSE 0 END) as belum_dikerjakan,
                  SUM(CASE WHEN status = 'DONE_PROGRAMMER' THEN 1 ELSE 0 END) as done_programmer,
                  SUM(CASE WHEN status = 'MUST_REVISED' THEN 1 ELSE 0 END) as must_revised,
                  SUM(CASE WHEN status = 'PENDING' THEN 1 ELSE 0 END) as pending,
                  SUM(CASE WHEN status = 'DONE_QC' THEN 1 ELSE 0 END) as done_qc,
                  SUM(manhour) as total_manhours
                  FROM " . $this->table_name . "
                  WHERE qc_id = :qc_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":qc_id", $qc_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getTasksByMasterTask($master_task_id) {
        $query = "SELECT t.*, 
                  p.name as programmer_name, 
                  q.name as qc_name
                  FROM " . $this->table_name . " t
                  LEFT JOIN programmers p ON t.programmer_id = p.id
                  LEFT JOIN qc_personnel q ON t.qc_id = q.id
                  WHERE t.master_task_id = :master_task_id
                  ORDER BY t.start_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":master_task_id", $master_task_id);
        $stmt->execute();
        return $stmt;
    }
}
?>