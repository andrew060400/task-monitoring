-- =====================================================
-- FIXED MASTER TASKS SCHEMA FOR MARIADB/MYSQL
-- Handles foreign key constraints properly
-- =====================================================

-- Set SQL mode and character set
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- =====================================================
-- 1. CREATE MASTER TASKS TABLE
-- =====================================================

CREATE TABLE IF NOT EXISTS master_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_code VARCHAR(20) UNIQUE,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    default_manhour DECIMAL(5,2) DEFAULT 1.00 CHECK (default_manhour > 0),
    parent_id INT DEFAULT NULL,
    task_level TINYINT DEFAULT 1,
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    usage_count INT DEFAULT 0,
    created_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes for performance
    INDEX idx_task_code (task_code),
    INDEX idx_title (title),
    INDEX idx_parent_id (parent_id),
    INDEX idx_task_level (task_level),
    INDEX idx_is_active (is_active),
    INDEX idx_usage_count (usage_count),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. ADD COLUMNS TO EXISTING MASTER_TASKS (IF NEEDED)
-- =====================================================

-- Check and add missing columns to existing table
SET @column_exists = 0;
SELECT COUNT(*) INTO @column_exists
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'master_tasks' 
AND COLUMN_NAME = 'task_code';

SET @sql = IF(@column_exists = 0, 
    'ALTER TABLE master_tasks ADD COLUMN task_code VARCHAR(20) UNIQUE AFTER id', 
    'SELECT "Column task_code already exists" as message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add parent_id column
SET @column_exists = 0;
SELECT COUNT(*) INTO @column_exists
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'master_tasks' 
AND COLUMN_NAME = 'parent_id';

SET @sql = IF(@column_exists = 0, 
    'ALTER TABLE master_tasks ADD COLUMN parent_id INT DEFAULT NULL AFTER task_code', 
    'SELECT "Column parent_id already exists" as message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add task_level column
SET @column_exists = 0;
SELECT COUNT(*) INTO @column_exists
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'master_tasks' 
AND COLUMN_NAME = 'task_level';

SET @sql = IF(@column_exists = 0, 
    'ALTER TABLE master_tasks ADD COLUMN task_level TINYINT DEFAULT 1 AFTER parent_id', 
    'SELECT "Column task_level already exists" as message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add sort_order column
SET @column_exists = 0;
SELECT COUNT(*) INTO @column_exists
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'master_tasks' 
AND COLUMN_NAME = 'sort_order';

SET @sql = IF(@column_exists = 0, 
    'ALTER TABLE master_tasks ADD COLUMN sort_order INT DEFAULT 0 AFTER task_level', 
    'SELECT "Column sort_order already exists" as message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =====================================================
-- 3. ADD FOREIGN KEY CONSTRAINT (MARIADB COMPATIBLE)
-- =====================================================

-- Check if foreign key constraint exists
SET @fk_exists = 0;
SELECT COUNT(*) INTO @fk_exists
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'master_tasks' 
AND CONSTRAINT_NAME = 'fk_master_tasks_parent';

-- Add foreign key only if it doesn't exist
SET @sql = IF(@fk_exists = 0, 
    'ALTER TABLE master_tasks ADD CONSTRAINT fk_master_tasks_parent FOREIGN KEY (parent_id) REFERENCES master_tasks(id) ON DELETE CASCADE', 
    'SELECT "Foreign key fk_master_tasks_parent already exists" as message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =====================================================
-- 4. ADD INDEXES (SAFE METHOD)
-- =====================================================

-- Add indexes only if they don't exist
SET @index_exists = 0;
SELECT COUNT(*) INTO @index_exists
FROM INFORMATION_SCHEMA.STATISTICS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'master_tasks' 
AND INDEX_NAME = 'idx_task_code';

SET @sql = IF(@index_exists = 0, 
    'ALTER TABLE master_tasks ADD INDEX idx_task_code (task_code)', 
    'SELECT "Index idx_task_code already exists" as message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Check and add other indexes
SET @index_exists = 0;
SELECT COUNT(*) INTO @index_exists
FROM INFORMATION_SCHEMA.STATISTICS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'master_tasks' 
AND INDEX_NAME = 'idx_parent_id';

SET @sql = IF(@index_exists = 0, 
    'ALTER TABLE master_tasks ADD INDEX idx_parent_id (parent_id)', 
    'SELECT "Index idx_parent_id already exists" as message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =====================================================
-- 5. CREATE USERS TABLE (IF NOT EXISTS)
-- =====================================================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'programmer', 'qc') NOT NULL DEFAULT 'programmer',
    ref_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_role (role),
    INDEX idx_ref_id (ref_id),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. UPDATE TASKS TABLE (ADD MASTER_TASK_ID)
-- =====================================================

-- Check if master_task_id column exists in tasks table
SET @column_exists = 0;
SELECT COUNT(*) INTO @column_exists
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'tasks' 
AND COLUMN_NAME = 'master_task_id';

SET @sql = IF(@column_exists = 0, 
    'ALTER TABLE tasks ADD COLUMN master_task_id INT DEFAULT NULL AFTER id', 
    'SELECT "Column master_task_id already exists in tasks table" as message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add foreign key constraint for tasks.master_task_id
SET @fk_exists = 0;
SELECT COUNT(*) INTO @fk_exists
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'tasks' 
AND CONSTRAINT_NAME = 'fk_tasks_master_task';

SET @sql = IF(@fk_exists = 0, 
    'ALTER TABLE tasks ADD CONSTRAINT fk_tasks_master_task FOREIGN KEY (master_task_id) REFERENCES master_tasks(id) ON DELETE SET NULL', 
    'SELECT "Foreign key fk_tasks_master_task already exists" as message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add index for master_task_id in tasks
SET @index_exists = 0;
SELECT COUNT(*) INTO @index_exists
FROM INFORMATION_SCHEMA.STATISTICS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'tasks' 
AND INDEX_NAME = 'idx_master_task_id';

SET @sql = IF(@index_exists = 0, 
    'ALTER TABLE tasks ADD INDEX idx_master_task_id (master_task_id)', 
    'SELECT "Index idx_master_task_id already exists" as message'
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =====================================================
-- 7. CLEAR EXISTING MASTER TASKS (OPTIONAL)
-- =====================================================

-- Uncomment the next line if you want to start fresh
-- DELETE FROM master_tasks WHERE id > 0;

-- =====================================================
-- 8. INSERT DEVELOPMENT MASTER TASKS
-- =====================================================

-- FRONTEND DEVELOPMENT TASKS
INSERT IGNORE INTO master_tasks (id, task_code, title, description, default_manhour, parent_id, task_level, sort_order, is_active) VALUES 

-- =====================================================
-- UPDATE MASTER TASKS TABLE - ADD HW COLUMNS
-- =====================================================

-- Add 4 new HW columns to master_tasks table
ALTER TABLE master_tasks 
ADD COLUMN hw_ui DECIMAL(5,2) DEFAULT 0.00 AFTER default_manhour,
ADD COLUMN hw_ux DECIMAL(5,2) DEFAULT 0.00 AFTER hw_ui,
ADD COLUMN hw_api DECIMAL(5,2) DEFAULT 0.00 AFTER hw_ux,
ADD COLUMN hw_multibahasa DECIMAL(5,2) DEFAULT 0.00 AFTER hw_api;

-- Add indexes for the new columns
ALTER TABLE master_tasks 
ADD INDEX idx_hw_ui (hw_ui),
ADD INDEX idx_hw_ux (hw_ux),
ADD INDEX idx_hw_api (hw_api),
ADD INDEX idx_hw_multibahasa (hw_multibahasa);

-- Add check constraints to ensure non-negative values
ALTER TABLE master_tasks 
ADD CONSTRAINT chk_hw_ui CHECK (hw_ui >= 0),
ADD CONSTRAINT chk_hw_ux CHECK (hw_ux >= 0),
ADD CONSTRAINT chk_hw_api CHECK (hw_api >= 0),
ADD CONSTRAINT chk_hw_multibahasa CHECK (hw_multibahasa >= 0);

-- Update existing records to have default_manhour distributed
-- This is optional - you can keep all HW values as 0 for existing records
-- or distribute the default_manhour equally among the 4 HW types

-- Example: Distribute default_manhour equally among 4 HW types for existing records
-- UPDATE master_tasks 
-- SET 
--     hw_ui = default_manhour / 4,
--     hw_ux = default_manhour / 4,
--     hw_api = default_manhour / 4,
--     hw_multibahasa = default_manhour / 4
-- WHERE hw_ui = 0 AND hw_ux = 0 AND hw_api = 0 AND hw_multibahasa = 0;

-- Add trigger to auto-calculate total manhour when HW values change
DELIMITER $$
CREATE TRIGGER update_default_manhour_on_hw_change
BEFORE UPDATE ON master_tasks
FOR EACH ROW
BEGIN
    -- Auto-calculate default_manhour as sum of all HW values
    SET NEW.default_manhour = NEW.hw_ui + NEW.hw_ux + NEW.hw_api + NEW.hw_multibahasa;
END$$
DELIMITER ;

-- Add trigger for INSERT as well
DELIMITER $$
CREATE TRIGGER calculate_default_manhour_on_insert
BEFORE INSERT ON master_tasks
FOR EACH ROW
BEGIN
    -- Auto-calculate default_manhour as sum of all HW values
    SET NEW.default_manhour = NEW.hw_ui + NEW.hw_ux + NEW.hw_api + NEW.hw_multibahasa;
END$$
DELIMITER ;

-- Create view for easy reporting with HW breakdown
CREATE OR REPLACE VIEW master_task_hw_breakdown AS
SELECT 
    mt.id,
    mt.task_code,
    mt.title,
    mt.description,
    mt.default_manhour,
    mt.hw_ui,
    mt.hw_ux,
    mt.hw_api,
    mt.hw_multibahasa,
    mt.parent_id,
    parent.task_code as parent_code,
    parent.title as parent_title,
    mt.task_level,
    mt.sort_order,
    mt.is_active,
    mt.usage_count,
    -- Calculate percentages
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
    END as multibahasa_percentage,
    mt.created_at,
    mt.updated_at
FROM master_tasks mt
LEFT JOIN master_tasks parent ON mt.parent_id = parent.id
ORDER BY 
    COALESCE(parent.sort_order, mt.sort_order),
    mt.parent_id IS NULL DESC,
    mt.sort_order;

-- Insert sample master tasks with HW breakdown
INSERT INTO master_tasks (id, task_code, title, description, hw_ui, hw_ux, hw_api, hw_multibahasa, parent_id, task_level, sort_order, is_active) VALUES 

-- LD-1: FRONTEND DEVELOPMENT (Parent)
(101, 'LD-1', 'Frontend Development', 'Complete frontend application development', 6.00, 2.00, 0.00, 0.00, NULL, 1, 1, TRUE),

-- LD-1 Sub-tasks
(102, 'LD-1-1', 'Halaman Utama', 'Develop main page/dashboard with navigation and layout', 3.00, 1.00, 0.00, 0.00, 101, 2, 1, TRUE),
(103, 'LD-1-2', 'Tampilan Counter Notifikasi', 'Implement notification counter with maximum limit display', 2.00, 0.00, 0.00, 0.00, 101, 2, 2, TRUE),
(104, 'LD-1-3', 'Alert Waktu Mulai Belum Diisi', 'Create validation alert for empty start time fields', 1.00, 0.00, 0.00, 0.00, 101, 2, 3, TRUE),
(105, 'LD-1-4', 'Form Input Validation', 'Implement client-side form validation with error messages', 2.00, 0.50, 0.00, 0.50, 101, 2, 4, TRUE),
(106, 'LD-1-5', 'Responsive Layout Mobile', 'Optimize layout for mobile devices and tablets', 3.00, 1.00, 0.00, 0.00, 101, 2, 5, TRUE),
(107, 'LD-1-6', 'Loading States & Spinners', 'Add loading indicators for async operations', 2.00, 0.00, 0.00, 0.00, 101, 2, 6, TRUE),

-- LD-2: BACKEND DEVELOPMENT (Parent)
(201, 'LD-2', 'Backend Development', 'Server-side logic and API development', 0.00, 0.00, 8.00, 0.00, NULL, 1, 2, TRUE),

-- LD-2 Sub-tasks  
(202, 'LD-2-1', 'Sidebar dengan Submenu Expand', 'Develop expandable sidebar navigation with role-based menu', 2.00, 0.50, 0.50, 0.00, 201, 2, 1, TRUE),
(203, 'LD-2-2', 'API Authentication', 'Implement JWT-based authentication system', 0.00, 0.00, 4.00, 0.00, 201, 2, 2, TRUE),
(204, 'LD-2-3', 'Database CRUD Operations', 'Create database operations for all entities', 0.00, 0.00, 6.00, 0.00, 201, 2, 3, TRUE),
(205, 'LD-2-4', 'Role-based Access Control', 'Implement user roles and permissions', 0.00, 0.00, 4.00, 0.00, 201, 2, 4, TRUE),
(206, 'LD-2-5', 'API Rate Limiting', 'Add rate limiting to prevent API abuse', 0.00, 0.00, 2.00, 0.00, 201, 2, 5, TRUE),
(207, 'LD-2-6', 'Error Handling & Logging', 'Comprehensive error handling with logging system', 0.00, 0.00, 3.00, 0.00, 201, 2, 6, TRUE),

-- LD-3: DATABASE DESIGN (Parent)
(301, 'LD-3', 'Database Design', 'Database schema and optimization', 0.00, 0.00, 4.00, 0.00, NULL, 1, 3, TRUE),

-- LD-3 Sub-tasks
(302, 'LD-3-1', 'Schema Design & Relationships', 'Design database tables and foreign key relationships', 0.00, 0.50, 2.50, 0.00, 301, 2, 1, TRUE),
(303, 'LD-3-2', 'Indexing & Performance', 'Add database indexes for query optimization', 0.00, 0.00, 2.00, 0.00, 301, 2, 2, TRUE),
(304, 'LD-3-3', 'Data Migration Scripts', 'Create scripts for data migration and seeding', 0.00, 0.00, 2.00, 0.00, 301, 2, 3, TRUE),
(305, 'LD-3-4', 'Backup & Recovery Setup', 'Setup automated backup and recovery procedures', 0.00, 0.00, 3.00, 0.00, 301, 2, 4, TRUE),

-- LD-4: UI/UX IMPLEMENTATION (Parent)
(401, 'LD-4', 'UI/UX Implementation', 'User interface and experience development', 3.00, 3.00, 0.00, 0.00, NULL, 1, 4, TRUE),

-- LD-4 Sub-tasks
(402, 'LD-4-1', 'Design System Components', 'Create reusable UI components library', 2.00, 2.00, 0.00, 0.00, 401, 2, 1, TRUE),
(403, 'LD-4-2', 'Color Scheme & Typography', 'Implement consistent color palette and fonts', 1.00, 1.00, 0.00, 0.00, 401, 2, 2, TRUE),
(404, 'LD-4-3', 'Icon Set & Graphics', 'Add icon library and graphic elements', 1.00, 1.00, 0.00, 0.00, 401, 2, 3, TRUE),
(405, 'LD-4-4', 'Animation & Transitions', 'Implement smooth animations and page transitions', 2.00, 1.00, 0.00, 0.00, 401, 2, 4, TRUE),
(406, 'LD-4-5', 'Accessibility (A11Y)', 'Ensure WCAG compliance and accessibility features', 1.00, 2.00, 0.00, 0.00, 401, 2, 5, TRUE),

-- LD-5: TESTING & QA (Parent)
(501, 'LD-5', 'Testing & Quality Assurance', 'Comprehensive testing and quality control', 1.00, 0.00, 3.00, 0.00, NULL, 1, 5, TRUE),

-- LD-5 Sub-tasks
(502, 'LD-5-1', 'Unit Testing', 'Write unit tests for individual functions and components', 1.00, 0.00, 2.00, 0.00, 501, 2, 1, TRUE),
(503, 'LD-5-2', 'Integration Testing', 'Test API endpoints and database integration', 0.00, 0.00, 4.00, 0.00, 501, 2, 2, TRUE),
(504, 'LD-5-3', 'User Acceptance Testing', 'Conduct UAT with stakeholders and end users', 0.00, 2.00, 0.00, 0.00, 501, 2, 3, TRUE),
(505, 'LD-5-4', 'Performance Testing', 'Load testing and performance optimization', 0.00, 0.00, 3.00, 0.00, 501, 2, 4, TRUE),
(506, 'LD-5-5', 'Security Testing', 'Security audit and penetration testing', 0.00, 0.00, 4.00, 0.00, 501, 2, 5, TRUE),

-- LD-6: DEPLOYMENT & DEVOPS (Parent)
(601, 'LD-6', 'Deployment & DevOps', 'Application deployment and infrastructure', 0.00, 0.00, 3.00, 0.00, NULL, 1, 6, TRUE),

-- LD-6 Sub-tasks
(602, 'LD-6-1', 'Server Setup & Configuration', 'Configure production server environment', 0.00, 0.00, 4.00, 0.00, 601, 2, 1, TRUE),
(603, 'LD-6-2', 'CI/CD Pipeline', 'Setup continuous integration and deployment', 0.00, 0.00, 3.00, 0.00, 601, 2, 2, TRUE),
(604, 'LD-6-3', 'Docker Containerization', 'Create Docker containers for application', 0.00, 0.00, 3.00, 0.00, 601, 2, 3, TRUE),
(605, 'LD-6-4', 'SSL Certificate & Security', 'Install SSL certificates and security configurations', 0.00, 0.00, 2.00, 0.00, 601, 2, 4, TRUE),
(606, 'LD-6-5', 'Monitoring & Alerts', 'Setup application monitoring and alert systems', 0.00, 0.00, 2.00, 0.00, 601, 2, 5, TRUE),

-- LD-7: BUG FIXES & MAINTENANCE (Parent)
(701, 'LD-7', 'Bug Fixes & Maintenance', 'Issue resolution and system maintenance', 1.00, 0.00, 1.00, 0.00, NULL, 1, 7, TRUE),

-- LD-7 Sub-tasks
(702, 'LD-7-1', 'Critical Bug Fixes', 'Fix critical bugs that affect core functionality', 0.50, 0.00, 0.50, 0.00, 701, 2, 1, TRUE),
(703, 'LD-7-2', 'Minor Bug Fixes', 'Fix minor bugs and UI inconsistencies', 0.50, 0.00, 0.00, 0.00, 701, 2, 2, TRUE),
(704, 'LD-7-3', 'Performance Issues', 'Resolve performance bottlenecks and optimization', 0.00, 0.00, 2.00, 0.00, 701, 2, 3, TRUE),
(705, 'LD-7-4', 'Browser Compatibility', 'Fix cross-browser compatibility issues', 1.00, 0.00, 0.00, 0.00, 701, 2, 4, TRUE),
(706, 'LD-7-5', 'Security Vulnerabilities', 'Address security issues and vulnerabilities', 0.00, 0.00, 2.00, 0.00, 701, 2, 5, TRUE),

-- LD-8: DOCUMENTATION (Parent)
(801, 'LD-8', 'Documentation', 'Technical and user documentation', 0.00, 1.00, 0.00, 2.00, NULL, 1, 8, TRUE),

-- LD-8 Sub-tasks
(802, 'LD-8-1', 'API Documentation', 'Document all API endpoints with examples', 0.00, 0.50, 0.50, 1.00, 801, 2, 1, TRUE),
(803, 'LD-8-2', 'User Manual', 'Create comprehensive user manual and guides', 0.00, 1.00, 0.00, 2.00, 801, 2, 2, TRUE),
(804, 'LD-8-3', 'Installation Guide', 'Write detailed installation and setup instructions', 0.00, 0.50, 0.50, 1.00, 801, 2, 3, TRUE),
(805, 'LD-8-4', 'Code Comments', 'Add inline code comments and documentation', 0.00, 0.00, 1.00, 0.00, 801, 2, 4, TRUE),
(806, 'LD-8-5', 'Architecture Document', 'Document system architecture and design decisions', 0.00, 2.00, 2.00, 0.00, 801, 2, 5, TRUE),

-- LD-9: INTERNATIONALIZATION (Parent) - New category focused on multibahasa
(901, 'LD-9', 'Internationalization', 'Multi-language support and localization', 1.00, 1.00, 2.00, 4.00, NULL, 1, 9, TRUE),

-- LD-9 Sub-tasks
(902, 'LD-9-1', 'Language Framework Setup', 'Setup i18n framework and language switching', 0.50, 0.50, 1.00, 1.00, 901, 2, 1, TRUE),
(903, 'LD-9-2', 'Indonesian Translation', 'Complete Indonesian language translation', 0.00, 0.00, 0.00, 2.00, 901, 2, 2, TRUE),
(904, 'LD-9-3', 'English Translation', 'Complete English language translation', 0.00, 0.00, 0.00, 2.00, 901, 2, 3, TRUE),
(905, 'LD-9-4', 'Date/Time Localization', 'Implement locale-specific date and time formatting', 0.50, 0.00, 1.00, 0.50, 901, 2, 4, TRUE),
(906, 'LD-9-5', 'Currency & Number Format', 'Implement currency and number formatting per locale', 0.00, 0.50, 0.50, 1.00, 901, 2, 5, TRUE),
(907, 'LD-9-6', 'RTL Support', 'Right-to-left language support preparation', 0.00, 0.00, 0.50, 0.50, 901, 2, 6, TRUE);

-- Verify the data
SELECT 
    mt.task_code,
    mt.title,
    mt.default_manhour,
    mt.hw_ui,
    mt.hw_ux,
    mt.hw_api,
    mt.hw_multibahasa,
    mt.task_level,
    CASE 
        WHEN mt.default_manhour > 0 THEN 
            CONCAT('UI: ', ROUND((mt.hw_ui/mt.default_manhour)*100, 1), '% | ',
                   'UX: ', ROUND((mt.hw_ux/mt.default_manhour)*100, 1), '% | ',
                   'API: ', ROUND((mt.hw_api/mt.default_manhour)*100, 1), '% | ',
                   'Multi: ', ROUND((mt.hw_multibahasa/mt.default_manhour)*100, 1), '%')
        ELSE 'No breakdown'
    END as percentage_breakdown
FROM master_tasks mt
WHERE mt.is_active = 1
ORDER BY mt.task_level, mt.sort_order;

-- Get summary statistics
SELECT 
    'TOTAL HW SUMMARY' as category,
    SUM(hw_ui) as total_hw_ui,
    SUM(hw_ux) as total_hw_ux,
    SUM(hw_api) as total_hw_api,
    SUM(hw_multibahasa) as total_hw_multibahasa,
    SUM(default_manhour) as total_manhour,
    COUNT(*) as total_tasks
FROM master_tasks
WHERE is_active = 1;

-- Get parent task summary
SELECT 
    mt.task_code,
    mt.title,
    mt.default_manhour as parent_total,
    SUM(sub.default_manhour) as subtasks_total,
    SUM(sub.hw_ui) as subtasks_ui,
    SUM(sub.hw_ux) as subtasks_ux,
    SUM(sub.hw_api) as subtasks_api,
    SUM(sub.hw_multibahasa) as subtasks_multibahasa,
    COUNT(sub.id) as subtask_count
FROM master_tasks mt
LEFT JOIN master_tasks sub ON mt.id = sub.parent_id
WHERE mt.task_level = 1 AND mt.is_active = 1
GROUP BY mt.id, mt.task_code, mt.title, mt.default_manhour
ORDER BY mt.sort_order;

-- =====================================================
-- INSERT DEMO USERS
-- =====================================================

INSERT IGNORE INTO users (email, password, role, ref_id, name, is_active) VALUES 
-- Admin user
('admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NULL, 'System Administrator', TRUE),

-- Programmer users
('john.doe@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'programmer', 1, 'John Doe', TRUE),
('jane.smith@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'programmer', 2, 'Jane Smith', TRUE),
('bob.johnson@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'programmer', 3, 'Bob Johnson', TRUE),

-- QC users
('mike.wilson@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'qc', 1, 'Mike Wilson', TRUE),
('sarah.brown@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'qc', 2, 'Sarah Brown', TRUE),
('tom.davis@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'qc', 3, 'Tom Davis', TRUE);

-- =====================================================
-- 10. CREATE TRIGGERS FOR USAGE COUNT
-- =====================================================

-- Drop existing triggers if they exist
DROP TRIGGER IF EXISTS update_master_task_usage_insert;
DROP TRIGGER IF EXISTS update_master_task_usage_update;
DROP TRIGGER IF EXISTS update_master_task_usage_delete;

-- Trigger for INSERT
DELIMITER $$
CREATE TRIGGER update_master_task_usage_insert
AFTER INSERT ON tasks
FOR EACH ROW
BEGIN
    IF NEW.master_task_id IS NOT NULL THEN
        UPDATE master_tasks 
        SET usage_count = usage_count + 1 
        WHERE id = NEW.master_task_id;
    END IF;
END$$
DELIMITER ;

-- Trigger for UPDATE
DELIMITER $$
CREATE TRIGGER update_master_task_usage_update
AFTER UPDATE ON tasks
FOR EACH ROW
BEGIN
    IF OLD.master_task_id IS NOT NULL AND OLD.master_task_id != NEW.master_task_id THEN
        UPDATE master_tasks 
        SET usage_count = GREATEST(usage_count - 1, 0)
        WHERE id = OLD.master_task_id;
    END IF;
    
    IF NEW.master_task_id IS NOT NULL AND (OLD.master_task_id IS NULL OR OLD.master_task_id != NEW.master_task_id) THEN
        UPDATE master_tasks 
        SET usage_count = usage_count + 1 
        WHERE id = NEW.master_task_id;
    END IF;
END$$
DELIMITER ;

-- Trigger for DELETE
DELIMITER $$
CREATE TRIGGER update_master_task_usage_delete
AFTER DELETE ON tasks
FOR EACH ROW
BEGIN
    IF OLD.master_task_id IS NOT NULL THEN
        UPDATE master_tasks 
        SET usage_count = GREATEST(usage_count - 1, 0)
        WHERE id = OLD.master_task_id;
    END IF;
END$$
DELIMITER ;

-- =====================================================
-- 11. CREATE VIEW FOR HIERARCHICAL STRUCTURE
-- =====================================================

DROP VIEW IF EXISTS master_task_hierarchy;

CREATE VIEW master_task_hierarchy AS
SELECT 
    mt.id,
    mt.task_code,
    mt.title,
    mt.description,
    mt.default_manhour,
    mt.parent_id,
    parent.task_code as parent_code,
    parent.title as parent_title,
    mt.task_level,
    mt.sort_order,
    mt.is_active,
    mt.usage_count,
    COUNT(t.id) as actual_usage,
    COALESCE(AVG(t.manhour), 0) as avg_manhour_used,
    mt.created_at,
    mt.updated_at,
    CASE 
        WHEN mt.task_level = 1 THEN mt.task_code
        WHEN mt.task_level = 2 THEN CONCAT(parent.task_code, ' → ', mt.task_code)
        ELSE mt.task_code
    END as display_hierarchy
FROM master_tasks mt
LEFT JOIN master_tasks parent ON mt.parent_id = parent.id
LEFT JOIN tasks t ON mt.id = t.master_task_id
GROUP BY mt.id, mt.task_code, mt.title, mt.description, mt.default_manhour, 
         mt.parent_id, parent.task_code, parent.title, mt.task_level, 
         mt.sort_order, mt.is_active, mt.usage_count, mt.created_at, mt.updated_at
ORDER BY 
    COALESCE(parent.sort_order, mt.sort_order),
    mt.parent_id IS NULL DESC,
    mt.sort_order;

-- =====================================================
-- 12. UPDATE USAGE COUNTS
-- =====================================================

UPDATE master_tasks mt 
SET usage_count = (
    SELECT COUNT(*) 
    FROM tasks t 
    WHERE t.master_task_id = mt.id
)
WHERE mt.id IN (SELECT DISTINCT master_task_id FROM tasks WHERE master_task_id IS NOT NULL);
