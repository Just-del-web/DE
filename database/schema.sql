CREATE DATABASE IF NOT EXISTS charite_hospital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE charite_hospital;

CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('patient','doctor','admin') NOT NULL DEFAULT 'patient',
 active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointments (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 patient_id INT UNSIGNED NOT NULL,
 doctor_id INT UNSIGNED NULL,
 department VARCHAR(100) NOT NULL,
 appointment_date DATE NOT NULL,
 reason VARCHAR(1000) NULL,
 status ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_appointment_patient FOREIGN KEY(patient_id) REFERENCES users(id),
 CONSTRAINT fk_appointment_doctor FOREIGN KEY(doctor_id) REFERENCES users(id),
 INDEX idx_appointment_date(appointment_date),
 INDEX idx_appointment_status(status)
) ENGINE=InnoDB;
