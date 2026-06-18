-- ============================================================
-- Hospital Information Management System (HIMS)
-- Default Login: admin / admin123
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `hospital_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `hospital_db`;

-- ------------------------------------------------------------
-- Table: users
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT(11)      NOT NULL AUTO_INCREMENT,
  `username`   VARCHAR(50)  NOT NULL,
  `password`   VARCHAR(255) NOT NULL,
  `full_name`  VARCHAR(100) NOT NULL,
  `role`       ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  `status`     ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: specialties
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `specialties` (
  `id`         INT(11)     NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(100) NOT NULL,
  `color`      VARCHAR(7)   NOT NULL DEFAULT '#4CAF50',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: doctors
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `doctors` (
  `id`           INT(11)     NOT NULL AUTO_INCREMENT,
  `full_name`    VARCHAR(100) NOT NULL,
  `specialty_id` INT(11)     NOT NULL,
  `email`        VARCHAR(100) DEFAULT NULL,
  `phone`        VARCHAR(20)  DEFAULT NULL,
  `room_number`  VARCHAR(20)  DEFAULT NULL,
  `status`       ENUM('Available','On Leave','In Surgery') NOT NULL DEFAULT 'Available',
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at`   TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_doctor_specialty` (`specialty_id`),
  CONSTRAINT `fk_doctor_specialty`
    FOREIGN KEY (`specialty_id`) REFERENCES `specialties` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: patients
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `patients` (
  `id`                INT(11)     NOT NULL AUTO_INCREMENT,
  `full_name`         VARCHAR(100) NOT NULL,
  `birthdate`         DATE         DEFAULT NULL,
  `gender`            ENUM('Male','Female','Other') DEFAULT NULL,
  `phone`             VARCHAR(20)  DEFAULT NULL,
  `address`           TEXT         DEFAULT NULL,
  `emergency_contact` VARCHAR(150) DEFAULT NULL,
  `created_at`        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at`        TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: admissions
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admissions` (
  `id`                      INT(11)     NOT NULL AUTO_INCREMENT,
  `patient_id`              INT(11)     NOT NULL,
  `doctor_id`               INT(11)     NOT NULL,
  `room_number`             VARCHAR(20) NOT NULL,
  `admission_date`          DATE        NOT NULL,
  `admission_time`          TIME        NOT NULL,
  `expected_discharge_date` DATE        NOT NULL,
  `status`                  ENUM('Active','Discharged','Cancelled') NOT NULL DEFAULT 'Active',
  `notes`                   TEXT        DEFAULT NULL,
  `created_at`              TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at`              TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_admission_patient` (`patient_id`),
  KEY `fk_admission_doctor`  (`doctor_id`),
  CONSTRAINT `fk_admission_patient`
    FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_admission_doctor`
    FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Table: activity_logs
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11)      DEFAULT NULL,
  `action`      VARCHAR(100) NOT NULL,
  `description` TEXT         DEFAULT NULL,
  `ip_address`  VARCHAR(45)  DEFAULT NULL,
  `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Seed: specialties
-- ------------------------------------------------------------
INSERT INTO `specialties` (`name`, `color`) VALUES
  ('Pediatrics',        '#4CAF50'),
  ('Internal Medicine', '#2196F3'),
  ('Cardiology',        '#F44336'),
  ('Neurology',         '#9C27B0'),
  ('Orthopedics',       '#FF9800'),
  ('Dermatology',       '#E91E63'),
  ('General Surgery',   '#795548'),
  ('OB-GYN',            '#FF4081');

-- ------------------------------------------------------------
-- Seed: doctors
-- ------------------------------------------------------------
INSERT INTO `doctors` (`full_name`, `specialty_id`, `email`, `phone`, `room_number`, `status`) VALUES
  ('Dr. Juan dela Cruz',   1, 'jdelacruz@hims.local',  '09171234561', '101', 'Available'),
  ('Dr. Maria Garcia',     2, 'mgarcia@hims.local',    '09171234562', '102', 'Available'),
  ('Dr. Robert Santos',    3, 'rsantos@hims.local',    '09171234563', '103', 'On Leave'),
  ('Dr. Ana Reyes',        4, 'areyes@hims.local',     '09171234564', '104', 'Available'),
  ('Dr. Carlos Mendoza',   5, 'cmendoza@hims.local',   '09171234565', '105', 'In Surgery'),
  ('Dr. Luz Bautista',     6, 'lbautista@hims.local',  '09171234566', '106', 'Available'),
  ('Dr. Felix Torres',     7, 'ftorres@hims.local',    '09171234567', '107', 'Available'),
  ('Dr. Elena Villanueva', 8, 'evillanueva@hims.local','09171234568', '108', 'Available');

-- ------------------------------------------------------------
-- Seed: patients
-- ------------------------------------------------------------
INSERT INTO `patients` (`full_name`, `birthdate`, `gender`, `phone`, `address`, `emergency_contact`) VALUES
  ('Pedro Penduko',      '1985-03-15', 'Male',   '09181111111', '123 Rizal St., Manila',       'Maria Penduko - 09181111112'),
  ('Nena Villanueva',    '1990-07-22', 'Female', '09181111113', '456 Bonifacio Ave., QC',       'Jose Villanueva - 09181111114'),
  ('Carlos Ramos',       '1978-11-30', 'Male',   '09181111115', '789 Mabini Blvd., Makati',     'Luz Ramos - 09181111116'),
  ('Rosa dela Cruz',     '1995-05-10', 'Female', '09181111117', '12 Aguinaldo St., Pasig',      'Juan dela Cruz - 09181111118'),
  ('Miguel Santos',      '2010-09-01', 'Male',   '09181111119', '34 Quezon Ave., Marikina',     'Ana Santos - 09181111120'),
  ('Cecilia Reyes',      '1965-12-25', 'Female', '09181111121', '56 Rizal Ave., Caloocan',      'Pedro Reyes - 09181111122');

-- ------------------------------------------------------------
-- Seed: admissions (sample active admissions)
-- ------------------------------------------------------------
INSERT INTO `admissions` (`patient_id`, `doctor_id`, `room_number`, `admission_date`, `admission_time`, `expected_discharge_date`, `status`, `notes`) VALUES
  (1, 1, '201', CURDATE(), '08:00:00', DATE_ADD(CURDATE(), INTERVAL 3 DAY),  'Active', 'Routine check-up and observation.'),
  (2, 2, '202', CURDATE(), '09:30:00', DATE_ADD(CURDATE(), INTERVAL 5 DAY),  'Active', 'Monitoring blood pressure levels.'),
  (3, 4, '203', DATE_SUB(CURDATE(), INTERVAL 1 DAY), '14:00:00', DATE_ADD(CURDATE(), INTERVAL 4 DAY), 'Active', 'Neurological evaluation.');

-- NOTE: Admin user is created by setup.php (run it once after import)
