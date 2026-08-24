-- Run this once in phpMyAdmin (or mysql CLI) after creating the
-- "mathapp" database, e.g.:
--   CREATE DATABASE mathapp;
--   USE mathapp;
--   (then paste this whole file)

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    role ENUM('parent','child') NOT NULL,
    pin VARCHAR(20) NOT NULL   -- kept simple/plain text for a home offline app
);

CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT NOT NULL,
    type ENUM('multiplication','combination') NOT NULL,
    param INT NOT NULL,           -- table number (e.g. 4) or target sum (e.g. 10)
    question_count INT NOT NULL DEFAULT 10,
    due_date DATE NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (child_id) REFERENCES users(id)
);

CREATE TABLE attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL,
    started_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    finished_at DATETIME NULL,
    score INT NULL,
    total INT NULL,
    FOREIGN KEY (assignment_id) REFERENCES assignments(id)
);

CREATE TABLE attempt_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attempt_id INT NOT NULL,
    position INT NOT NULL,
    question_text VARCHAR(100) NOT NULL,
    correct_answer INT NOT NULL,
    given_answer INT NULL,
    is_correct TINYINT NULL,
    FOREIGN KEY (attempt_id) REFERENCES attempts(id)
);

-- Seed users - EDIT THESE to your names and change the PINs.
INSERT INTO users (name, role, pin) VALUES
    ('Mom or Dad', 'parent', '1234'),
    ('Champ', 'child', '1111');
