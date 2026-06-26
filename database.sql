CREATE DATABASE IF NOT EXISTS sehatpantau_db;

USE sehatpantau_db;

DROP TABLE IF EXISTS patient_data;

CREATE TABLE patient_data (

    id INT AUTO_INCREMENT PRIMARY KEY,

    patient_id VARCHAR(50) NOT NULL,

    systolic INT NOT NULL,

    diastolic INT NOT NULL,

    spo2 INT NOT NULL,

    heart_rate INT NOT NULL,

    weight DECIMAL(5,2) NOT NULL,

    prediction_label VARCHAR(20) NULL,

    prediction_score DECIMAL(6,4) NULL,

    prediction_reason TEXT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);