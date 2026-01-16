CREATE DATABASE IF NOT EXISTS lambunao_db;
USE lambunao_db;

CREATE TABLE IF NOT EXISTS applicants (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    position VARCHAR(50) NOT NULL,
    status ENUM('Pending', 'Hired', 'Rejected') DEFAULT 'Pending',
    applied_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS attendance_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_name VARCHAR(100) NOT NULL,
    action VARCHAR(20) NOT NULL, -- Will store 'IN' or 'OUT'
    log_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO applicants (full_name, position, status) VALUES 
('Juan Dela Cruz', 'Frontend Developer', 'Pending'),
('Maria Clara', 'UI/UX Designer', 'Hired');

INSERT INTO attendance_logs (user_name, action) VALUES 
('Admin', 'IN');
