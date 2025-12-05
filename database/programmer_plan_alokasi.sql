-- =====================================================
-- PLAN ALOKASI PROGRAMMER SCHEMA
-- =====================================================

-- Create table for programmer daily planning
CREATE TABLE programmer_plan_alokasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    programmer_id INT NOT NULL,
    plan_date DATE NOT NULL,
    plan_hours DECIMAL(4,2) DEFAULT 8.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign key constraint
    FOREIGN KEY (programmer_id) REFERENCES programmers(id) ON DELETE CASCADE,
    
    -- Unique constraint to prevent duplicate entries for same programmer and date
    UNIQUE KEY unique_programmer_date (programmer_id, plan_date),
    
    -- Indexes for performance
    INDEX idx_programmer_id (programmer_id),
    INDEX idx_plan_date (plan_date),
    INDEX idx_programmer_date (programmer_id, plan_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert some sample data for testing
INSERT INTO programmer_plan_alokasi (programmer_id, plan_date, plan_hours) VALUES 
(1, '2025-07-10', 8.00),
(1, '2025-07-11', 8.00),
(1, '2025-07-12', 6.00),
(1, '2025-07-13', 8.00),
(1, '2025-07-14', 8.00),
(1, '2025-07-15', 8.00),
(1, '2025-07-16', 8.00),
(2, '2025-07-10', 8.00),
(2, '2025-07-11', 7.50),
(2, '2025-07-12', 8.00),
(2, '2025-07-13', 8.00),
(3, '2025-07-10', 8.00),
(3, '2025-07-11', 8.00),
(3, '2025-07-12', 8.00);

-- Create view for easy querying with programmer details
CREATE VIEW programmer_plan_alokasi_view AS
SELECT 
    ppa.id,
    ppa.programmer_id,
    p.name as programmer_name,
    p.email as programmer_email,
    ppa.plan_date,
    ppa.plan_hours,
    ppa.created_at,
    ppa.updated_at
FROM programmer_plan_alokasi ppa
JOIN programmers p ON ppa.programmer_id = p.id
ORDER BY ppa.programmer_id, ppa.plan_date;