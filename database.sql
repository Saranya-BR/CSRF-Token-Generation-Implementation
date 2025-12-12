CREATE DATABASE IF NOT EXISTS clinic_db;

USE clinic_db;

CREATE TABLE IF NOT EXISTS appointments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    patient_name VARCHAR(100),
    patient_email VARCHAR(100),
    patient_mobile VARCHAR(20),
    appointment_date DATE,
    appointment_time TIME,
    reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);