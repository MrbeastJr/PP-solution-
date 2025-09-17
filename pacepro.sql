CREATE DATABASE pacepro;
USE pacepro;

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    matric_no VARCHAR(50),
    department VARCHAR(100),
    faculty VARCHAR(100),
    phone VARCHAR(20),
    product VARCHAR(100),
    upfront_percentage VARCHAR(10),
    student_id VARCHAR(255),
    passport VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);