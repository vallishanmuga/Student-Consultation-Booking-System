CREATE DATABASE IF NOT EXISTS uniconnect_scb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE uniconnect_scb;
CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,role ENUM('Student','Lecturer') NOT NULL,
 matric_number VARCHAR(40) NULL UNIQUE,is_active TINYINT DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE consultation_slots(
 id INT AUTO_INCREMENT PRIMARY KEY,lecturer_id INT NOT NULL,slot_date DATE NOT NULL,start_time TIME NOT NULL,end_time TIME NOT NULL,
 consultation_type ENUM('Online','Face-to-Face') NOT NULL,meeting_link VARCHAR(500) NULL,location VARCHAR(255) NULL,
 is_active TINYINT DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(lecturer_id) REFERENCES users(id),INDEX(slot_date),INDEX(lecturer_id,slot_date)
) ENGINE=InnoDB;
CREATE TABLE bookings(
 id INT AUTO_INCREMENT PRIMARY KEY,student_id INT NOT NULL,slot_id INT NOT NULL,remarks TEXT NULL,
 status ENUM('Pending','Approved','Rejected','Cancelled','Completed') DEFAULT 'Pending',
 active_slot_id INT GENERATED ALWAYS AS(CASE WHEN status IN('Pending','Approved') THEN slot_id ELSE NULL END) STORED,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(student_id) REFERENCES users(id),FOREIGN KEY(slot_id) REFERENCES consultation_slots(id),
 UNIQUE KEY uq_active_slot(active_slot_id),INDEX(student_id,status)
) ENGINE=InnoDB;
CREATE TABLE notifications(
 id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,booking_id INT NULL,
 type ENUM('New Request','Approved','Rejected','Booking Cancelled','Reminder','Consultation Completed','System') DEFAULT 'System',
 message TEXT NOT NULL,is_read TINYINT DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id),FOREIGN KEY(booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
 UNIQUE KEY uq_booking_type(booking_id,type),INDEX(user_id,is_read)
) ENGINE=InnoDB;

-- Demo account password for both accounts: password
INSERT INTO users(name,email,password_hash,role,matric_number) VALUES
('Demo Student','student@demo.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Student','DEMO001'),
('Demo Lecturer','lecturer@demo.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Lecturer',NULL);
INSERT INTO consultation_slots(lecturer_id,slot_date,start_time,end_time,consultation_type,location)
SELECT id,DATE_ADD(CURDATE(),INTERVAL 3 DAY),'10:00:00','10:30:00','Online',NULL FROM users WHERE email='lecturer@demo.com';
INSERT INTO consultation_slots(lecturer_id,slot_date,start_time,end_time,consultation_type,location)
SELECT id,DATE_ADD(CURDATE(),INTERVAL 4 DAY),'14:00:00','14:30:00','Face-to-Face','School of Computing, Consultation Room' FROM users WHERE email='lecturer@demo.com';
