-- Add grade tuition table
CREATE TABLE IF NOT EXISTS grade_tuition (
    id INT AUTO_INCREMENT PRIMARY KEY,
    grade_level VARCHAR(50) NOT NULL UNIQUE,
    annual_tuition DECIMAL(10,2) NOT NULL DEFAULT 0,
    monthly_tuition DECIMAL(10,2) NOT NULL DEFAULT 0,
    school_year VARCHAR(9) NOT NULL DEFAULT '2025-2026',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_grade_year (grade_level, school_year)
) ENGINE=InnoDB;

-- Insert some initial data
INSERT INTO grade_tuition (grade_level, annual_tuition, monthly_tuition, school_year) VALUES
('Grade 1', 48000.00, 4000.00, '2025-2026'),
('Grade 2', 52000.00, 4333.33, '2025-2026'),
('Grade 3', 56000.00, 4666.67, '2025-2026'),
('Grade 4', 60000.00, 5000.00, '2025-2026'),
('Grade 5', 64000.00, 5333.33, '2025-2026'),
('Grade 6', 68000.00, 5666.67, '2025-2026'),
('Grade 7', 72000.00, 6000.00, '2025-2026'),
('Grade 8', 76000.00, 6333.33, '2025-2026'),
('Grade 9', 80000.00, 6666.67, '2025-2026'),
('Grade 10', 84000.00, 7000.00, '2025-2026'),
('Grade 11', 88000.00, 7333.33, '2025-2026'),
('Grade 12', 92000.00, 7666.67, '2025-2026');