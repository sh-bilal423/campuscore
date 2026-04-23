-- ================================================
-- CampusCore Database v1.0
-- Run this FULL file in phpMyAdmin > SQL tab
-- ================================================

CREATE DATABASE IF NOT EXISTS campuscore_db;
USE campuscore_db;

DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS fee_vouchers;
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS teachers;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS messages;

-- ADMINS
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- TEACHERS
CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    department VARCHAR(100) NOT NULL,
    designation VARCHAR(100) DEFAULT 'Lecturer'
);

-- STUDENTS
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    roll_no VARCHAR(30) UNIQUE NOT NULL,
    department VARCHAR(100) NOT NULL,
    semester INT DEFAULT 1,
    status VARCHAR(20) DEFAULT 'active',
    joined_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- COURSES
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL,
    title VARCHAR(150) NOT NULL,
    credits INT DEFAULT 3,
    department VARCHAR(100) NOT NULL,
    teacher_id INT DEFAULT NULL,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

-- ENROLLMENTS (grade stored here, GPA calculated from it)
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    grade VARCHAR(5) DEFAULT 'N/A',
    grade_points DECIMAL(3,2) DEFAULT 0.00,
    enrolled_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(id)  ON DELETE CASCADE
);

-- ATTENDANCE
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present','absent','late') DEFAULT 'present',
    marked_by INT DEFAULT NULL,
    marked_by_role VARCHAR(20) DEFAULT 'teacher',
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id)  REFERENCES courses(id)  ON DELETE CASCADE
);

-- FEE VOUCHERS
CREATE TABLE fee_vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    due_date DATE NOT NULL,
    semester INT NOT NULL,
    description VARCHAR(200) DEFAULT 'Semester Fee',
    status ENUM('unpaid','paid','overdue') DEFAULT 'unpaid',
    issued_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- NOTIFICATIONS (for all students or specific)
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('fee','festival','general','urgent') DEFAULT 'general',
    target_student_id INT DEFAULT NULL,  -- NULL means all students
    is_read_by TEXT DEFAULT '',           -- comma-separated student IDs who read it
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (target_student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- MESSAGES
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(150),
    subject VARCHAR(200),
    message TEXT,
    is_read TINYINT DEFAULT 0,
    sent_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ================================================
-- SAMPLE DATA (passwords set by setup.php)
-- ================================================

INSERT INTO admins (name, email, password) VALUES
('Admin User', 'admin@campuscore.com', 'PLACEHOLDER');

INSERT INTO teachers (name, email, password, department, designation) VALUES
('Dr. Ahmed Ali',    'ahmed@campuscore.com',  'PLACEHOLDER', 'Computer Science', 'Associate Professor'),
('Dr. Sara Khan',    'sara@campuscore.com',   'PLACEHOLDER', 'Computer Science', 'Assistant Professor'),
('Dr. Usman Raza',   'usman@campuscore.com',  'PLACEHOLDER', 'Mathematics',      'Professor'),
('Prof. Ayesha Noor','ayesha@campuscore.com', 'PLACEHOLDER', 'Physics',          'Lecturer'),
('Dr. Bilal Hassan', 'bilal@campuscore.com',  'PLACEHOLDER', 'Computer Science', 'Professor');

INSERT INTO students (name, email, password, roll_no, department, semester) VALUES
('Ali Hassan',   'ali@campuscore.com',   'PLACEHOLDER', '2024-CS-001', 'Computer Science', 3),
('Sara Ahmed',   'sara2@campuscore.com', 'PLACEHOLDER', '2024-CS-002', 'Computer Science', 2),
('Omar Sheikh',  'omar@campuscore.com',  'PLACEHOLDER', '2024-MT-001', 'Mathematics',      1),
('Fatima Malik', 'fatima@campuscore.com','PLACEHOLDER', '2024-CS-003', 'Computer Science', 4),
('Zain Ali',     'zain@campuscore.com',  'PLACEHOLDER', '2024-PH-001', 'Physics',          2);

INSERT INTO courses (code, title, credits, department, teacher_id) VALUES
('CS101', 'Introduction to Programming', 3, 'Computer Science', 1),
('CS201', 'Data Structures',             3, 'Computer Science', 2),
('CS301', 'Database Systems',            3, 'Computer Science', 3),
('CS401', 'Web Development',             3, 'Computer Science', 5),
('MT101', 'Calculus I',                  3, 'Mathematics',      3),
('PH101', 'Physics Fundamentals',        3, 'Physics',          4),
('CS501', 'Artificial Intelligence',     3, 'Computer Science', 1),
('MT201', 'Linear Algebra',              3, 'Mathematics',      3);

INSERT INTO enrollments (student_id, course_id, grade, grade_points) VALUES
(1,1,'A',4.00),(1,2,'B+',3.33),(1,4,'A-',3.67),
(2,1,'B',3.00),(2,3,'A',4.00),(2,4,'B+',3.33),
(3,5,'A+',4.00),(3,6,'B',3.00),
(4,1,'A-',3.67),(4,2,'A',4.00),(4,3,'B+',3.33),(4,4,'A',4.00),
(5,6,'C+',2.33),(5,5,'B-',2.67);

-- Sample attendance (last 5 days)
INSERT INTO attendance (student_id, course_id, date, status) VALUES
(1,1,CURDATE(),'present'),(1,1,DATE_SUB(CURDATE(),INTERVAL 1 DAY),'present'),
(1,1,DATE_SUB(CURDATE(),INTERVAL 2 DAY),'absent'),(1,1,DATE_SUB(CURDATE(),INTERVAL 3 DAY),'present'),
(2,1,CURDATE(),'present'),(2,1,DATE_SUB(CURDATE(),INTERVAL 1 DAY),'late'),
(3,5,CURDATE(),'absent'),(3,5,DATE_SUB(CURDATE(),INTERVAL 1 DAY),'present');

-- Fee vouchers
INSERT INTO fee_vouchers (student_id, amount, due_date, semester, description, status) VALUES
(1, 25000.00, DATE_ADD(CURDATE(), INTERVAL 15 DAY), 3, 'Semester 3 Tuition Fee', 'unpaid'),
(2, 25000.00, DATE_SUB(CURDATE(), INTERVAL 5 DAY),  2, 'Semester 2 Tuition Fee', 'overdue'),
(3, 20000.00, DATE_ADD(CURDATE(), INTERVAL 20 DAY), 1, 'Semester 1 Tuition Fee', 'unpaid'),
(4, 25000.00, DATE_ADD(CURDATE(), INTERVAL 10 DAY), 4, 'Semester 4 Tuition Fee', 'unpaid'),
(5, 22000.00, DATE_SUB(CURDATE(), INTERVAL 2 DAY),  2, 'Semester 2 Tuition Fee', 'overdue');

-- Sample notifications
INSERT INTO notifications (title, message, type, target_student_id) VALUES
('🎉 Annual Sports Festival 2024', 'Join us for the Annual Sports Festival on December 15th! Registration open for cricket, football, and athletics. Register at the sports office before December 10th.', 'festival', NULL),
('🎭 Cultural Night 2024', 'CampusCore Cultural Night is on December 20th. Showcase your talent! Singing, dancing and drama competitions. Register with your department coordinator.', 'festival', NULL),
('📢 Mid-Term Exams Schedule', 'Mid-term examinations begin December 1st. Check your exam schedule on the notice board. Students must bring their ID cards.', 'general', NULL),
('⚠️ Fee Due Reminder', 'Your semester fee voucher is due soon. Please clear your dues before the deadline to avoid late charges.', 'fee', 1),
('⚠️ Fee Overdue Notice', 'Your fee payment is overdue. Please pay immediately to avoid academic hold on your account.', 'fee', 2);
