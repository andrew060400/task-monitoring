-- Create master_task_assignments table
CREATE TABLE IF NOT EXISTS master_task_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    master_task_id INT NOT NULL,
    programmer_id INT NOT NULL,
    qc_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (master_task_id) REFERENCES master_tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (programmer_id) REFERENCES programmers(id) ON DELETE CASCADE,
    FOREIGN KEY (qc_id) REFERENCES qc_personnel(id) ON DELETE CASCADE,
    
    -- Ensure unique combinations per master task
    UNIQUE KEY unique_master_assignment (master_task_id, programmer_id, qc_id),
    
    INDEX idx_master_task (master_task_id),
    INDEX idx_programmer (programmer_id),
    INDEX idx_qc (qc_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;