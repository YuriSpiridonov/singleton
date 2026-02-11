-- Create database
CREATE DATABASE IF NOT EXISTS test_db;
USE test_db;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    age INT,
    role VARCHAR(50),
    joinDate DATE,
    skills TEXT,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO users (name, email, age, role, joinDate, skills, active) VALUES
('Alice Johnson', 'alice.johnson@example.com', 28, 'developer', '2024-03-15', 'PHP, JavaScript, MongoDB', TRUE),
('Bob Smith', 'bob.smith@example.com', 35, 'designer', '2023-07-20', 'UI/UX, Figma, Photoshop', TRUE),
('Charlie Brown', 'charlie.brown@example.com', 42, 'manager', '2022-01-10', 'Project Management, Agile, Scrum', FALSE),
('Diana Prince', 'diana.prince@example.com', 31, 'developer', '2024-06-01', 'Python, Docker, Kubernetes', TRUE),
('Ethan Hunt', 'ethan.hunt@example.com', 29, 'security', '2023-11-12', 'Security, Penetration Testing, Cryptography', TRUE);
