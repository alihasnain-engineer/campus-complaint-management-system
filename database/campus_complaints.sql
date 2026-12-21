-- Campus Complaint and Maintenance Management System
-- COMSATS University Islamabad, Sahiwal Campus | CSE-494
-- Import with phpMyAdmin. Safe to re-import: existing records are never overwritten.
CREATE DATABASE IF NOT EXISTS campus_complaints CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_complaints;
SET NAMES utf8mb4;
SET time_zone = '+05:00';

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS complaints (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    title VARCHAR(100) NOT NULL,
    category ENUM('Classroom','Laboratory','Furniture','Electricity','Internet Connectivity') NOT NULL,
    location VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Pending','In Progress','Resolved') NOT NULL DEFAULT 'Pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT complaints_student_fk FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Demo accounts (passwords are bcrypt hashes, not plain text).
-- If the account already exists, its password and other fields stay unchanged.
INSERT INTO users (name,email,password,role) VALUES ('Demo Student', 'student@campus.test', '$2y$10$.Qg9KdKVbOGfajSKDlQ8u.cI06nPdVIS5pH7MMoIaqQWSoh0pLf6.', 'student') ON DUPLICATE KEY UPDATE email = VALUES(email);
INSERT INTO users (name,email,password,role) VALUES ('Second Student', 'student2@campus.test', '$2y$10$gbSh.8RBfJP.a/dc2ZBX7.nEc.zeE.IU1r55pk8JC36x5ZIlWjkUm', 'student') ON DUPLICATE KEY UPDATE email = VALUES(email);
INSERT INTO users (name,email,password,role) VALUES ('Demo Admin', 'admin@campus.test', '$2y$10$iTJkXpYCr2ztz7LOWEWph.HZGH/YQUXTUNUKew9hZ5i6IAj9tPm5a', 'admin') ON DUPLICATE KEY UPDATE email = VALUES(email);

-- Original local demonstration complaints, migrated from the previous project.
-- Insert only when the complaint table was empty at the start of this import.
SET @seed_demo = (SELECT COUNT(*) = 0 FROM complaints);
INSERT INTO complaints (student_id,title,category,location,description,status,created_at,updated_at)
SELECT id, 'Projector not working', 'Classroom', 'Room B-12', 'The projector does not turn on during lectures.', 'In Progress', '2026-12-14 09:23:16', '2026-12-14 09:23:25' FROM users WHERE email = 'student@campus.test' AND @seed_demo = 1;
INSERT INTO complaints (student_id,title,category,location,description,status,created_at,updated_at)
SELECT id, 'Wi-Fi keeps disconnecting', 'Internet Connectivity', 'Computer Lab 2', 'The Wi-Fi connection drops every few minutes.', 'Pending', '2026-12-14 09:23:20', '2026-12-14 09:23:20' FROM users WHERE email = 'student@campus.test' AND @seed_demo = 1;
INSERT INTO complaints (student_id,title,category,location,description,status,created_at,updated_at)
SELECT id, 'Broken chair', 'Furniture', 'Room A-05', 'One chair has a broken back rest.', 'Resolved', '2026-12-14 09:23:21', '2026-12-14 09:23:25' FROM users WHERE email = 'student@campus.test' AND @seed_demo = 1;
INSERT INTO complaints (student_id,title,category,location,description,status,created_at,updated_at)
SELECT id, 'Tube light fused', 'Electricity', 'Library Hall', 'Two tube lights near the entrance are not working.', 'Pending', '2026-12-14 09:23:23', '2026-12-14 09:23:23' FROM users WHERE email = 'student2@campus.test' AND @seed_demo = 1;
INSERT INTO complaints (student_id,title,category,location,description,status,created_at,updated_at)
SELECT id, 'Bag lost', 'Classroom', 'C Block CLAB9', 'today my bag is lost bag color is red its a university bag', 'In Progress', '2026-12-14 09:33:05', '2026-12-14 09:33:51' FROM users WHERE email = 'student@campus.test' AND @seed_demo = 1;
