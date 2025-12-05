-- File: database/schema.sql
-- Schema Database Dasar untuk Task Monitoring System

-- Buat database
CREATE DATABASE IF NOT EXISTS task_monitoring;
USE task_monitoring;

-- Tabel programmers
CREATE TABLE programmers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel QC personnel
CREATE TABLE qc_personnel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel tasks
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    programmer_id INT NOT NULL,
    qc_id INT NOT NULL,
    manhour DECIMAL(5,2) NOT NULL CHECK (manhour > 0),
    status ENUM('BELUM_DIKERJAKAN', 'DONE_PROGRAMMER', 'MUST_REVISED', 'PENDING', 'DONE_QC') DEFAULT 'BELUM_DIKERJAKAN',
    start_date DATETIME NOT NULL,
    end_date DATETIME,
    revision_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (programmer_id) REFERENCES programmers(id) ON DELETE RESTRICT,
    FOREIGN KEY (qc_id) REFERENCES qc_personnel(id) ON DELETE RESTRICT,
    INDEX idx_programmer_id (programmer_id),
    INDEX idx_qc_id (qc_id),
    INDEX idx_status (status),
    INDEX idx_start_date (start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel task history
CREATE TABLE task_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    changed_by VARCHAR(100),
    old_status ENUM('BELUM_DIKERJAKAN', 'DONE_PROGRAMMER', 'MUST_REVISED', 'PENDING', 'DONE_QC'),
    new_status ENUM('BELUM_DIKERJAKAN', 'DONE_PROGRAMMER', 'MUST_REVISED', 'PENDING', 'DONE_QC'),
    notes TEXT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    INDEX idx_task_id (task_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Trigger untuk log perubahan status task
DELIMITER $$
CREATE TRIGGER log_task_status_changes
AFTER UPDATE ON tasks
FOR EACH ROW
BEGIN
    IF OLD.status != NEW.status THEN
        INSERT INTO task_history (task_id, old_status, new_status, notes)
        VALUES (NEW.id, OLD.status, NEW.status, NEW.revision_notes);
    END IF;
END$$
DELIMITER ;

-- Insert data sample
INSERT INTO programmers (name, email) VALUES 
    ('John Doe', 'john.doe@example.com'),
    ('Jane Smith', 'jane.smith@example.com'),
    ('Bob Johnson', 'bob.johnson@example.com');

INSERT INTO qc_personnel (name, email) VALUES 
    ('Mike Wilson', 'mike.wilson@example.com'),
    ('Sarah Brown', 'sarah.brown@example.com'),
    ('Tom Davis', 'tom.davis@example.com');

INSERT INTO tasks (title, description, programmer_id, qc_id, manhour, status, start_date, end_date) VALUES 
    ('Implement Login Feature', 'Create JWT authentication system', 1, 1, 8, 'BELUM_DIKERJAKAN', '2025-01-07 09:00:00', '2025-01-07 17:00:00'),
    ('API Integration', 'Connect to backend services', 2, 2, 16, 'DONE_PROGRAMMER', '2025-01-08 09:00:00', '2025-01-09 17:00:00'),
    ('Database Optimization', 'Optimize query performance', 3, 3, 12, 'MUST_REVISED', '2025-01-10 09:00:00', '2025-01-10 21:00:00');