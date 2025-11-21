-- Student Dashboard Database Tables
-- Execute this in phpMyAdmin SQL tab

USE student_dashboard;

-- Students table
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    personal_email VARCHAR(100),
    emergency_contact VARCHAR(15),
    address TEXT,
    department VARCHAR(50),
    semester INT,
    academic_year VARCHAR(10),
    date_of_birth DATE,
    admission_date DATE,
    expected_graduation DATE,
    class_teacher VARCHAR(100),
    academic_advisor VARCHAR(100),
    cgpa DECIMAL(3,2) DEFAULT 0.00,
    credits_earned INT DEFAULT 0,
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Subjects/Courses table
CREATE TABLE subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_code VARCHAR(20) UNIQUE NOT NULL,
    subject_name VARCHAR(100) NOT NULL,
    faculty_name VARCHAR(100),
    faculty_email VARCHAR(100),
    faculty_phone VARCHAR(15),
    credits INT DEFAULT 2,
    semester INT,
    department VARCHAR(50),
    room VARCHAR(20),
    schedule_days VARCHAR(50),
    schedule_time VARCHAR(50),
    subject_type ENUM('Major', 'Minor', 'Elective', 'Practical', 'Project') DEFAULT 'Major',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Assignments table
CREATE TABLE assignments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    assigned_date DATE,
    due_date DATE,
    max_marks INT DEFAULT 100,
    assignment_type ENUM('Individual', 'Group', 'Project') DEFAULT 'Individual',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Assignment submissions table
CREATE TABLE submissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    assignment_id INT,
    student_id INT,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    file_path VARCHAR(255),
    comments TEXT,
    status ENUM('Submitted', 'Late', 'Pending Review', 'Graded') DEFAULT 'Submitted',
    marks_obtained INT,
    feedback TEXT,
    graded_by VARCHAR(100),
    graded_at TIMESTAMP NULL,
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- Attendance table
CREATE TABLE attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    subject_id INT,
    attendance_date DATE,
    status ENUM('Present', 'Absent', 'Late', 'Excused') DEFAULT 'Present',
    marked_by VARCHAR(100),
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, subject_id, attendance_date)
);

-- Grades table
CREATE TABLE grades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    subject_id INT,
    semester INT,
    internal_marks INT DEFAULT 0,
    external_marks INT DEFAULT 0,
    total_marks INT DEFAULT 0,
    grade VARCHAR(5),
    grade_points DECIMAL(3,2),
    exam_type ENUM('Internal', 'External', 'Final') DEFAULT 'Final',
    academic_year VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Exams table
CREATE TABLE exams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_id INT,
    exam_name VARCHAR(100),
    exam_date DATE,
    exam_time TIME,
    duration INT,
    room VARCHAR(20),
    exam_type ENUM('Internal', 'External', 'Practical', 'Viva') DEFAULT 'External',
    max_marks INT DEFAULT 100,
    instructions TEXT,
    status ENUM('Scheduled', 'Ongoing', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Notices table
CREATE TABLE notices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    notice_type ENUM('Urgent', 'Academic', 'Event', 'General', 'Placement') DEFAULT 'General',
    published_by VARCHAR(100),
    published_date DATE,
    expiry_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    target_audience ENUM('All', 'Students', 'Faculty', 'Department') DEFAULT 'Students',
    department VARCHAR(50),
    attachments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Fee structure table
CREATE TABLE fee_structure (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fee_head VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    semester INT,
    academic_year VARCHAR(10),
    department VARCHAR(50),
    is_mandatory BOOLEAN DEFAULT TRUE,
    due_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Fee payments table
CREATE TABLE fee_payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    fee_structure_id INT,
    amount_paid DECIMAL(10,2),
    payment_date DATE,
    payment_method ENUM('Cash', 'Card', 'UPI', 'Net Banking', 'NEFT') DEFAULT 'UPI',
    transaction_id VARCHAR(50),
    receipt_number VARCHAR(50),
    status ENUM('Paid', 'Pending', 'Failed', 'Refunded') DEFAULT 'Paid',
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_structure_id) REFERENCES fee_structure(id) ON DELETE CASCADE
);

-- Library books table
CREATE TABLE library_books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    isbn VARCHAR(20) UNIQUE,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(200),
    publisher VARCHAR(100),
    publication_year YEAR,
    category VARCHAR(50),
    total_copies INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    location VARCHAR(50),
    price DECIMAL(8,2),
    added_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Book issues table
CREATE TABLE book_issues (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    book_id INT,
    issue_date DATE,
    due_date DATE,
    return_date DATE NULL,
    fine_amount DECIMAL(6,2) DEFAULT 0.00,
    status ENUM('Issued', 'Returned', 'Overdue', 'Lost') DEFAULT 'Issued',
    issued_by VARCHAR(100),
    returned_to VARCHAR(100),
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES library_books(id) ON DELETE CASCADE
);

-- Create indexes for better performance
CREATE INDEX idx_student_id ON students(student_id);
CREATE INDEX idx_subject_code ON subjects(subject_code);
CREATE INDEX idx_assignment_due_date ON assignments(due_date);
CREATE INDEX idx_attendance_date ON attendance(attendance_date);
CREATE INDEX idx_exam_date ON exams(exam_date);
CREATE INDEX idx_notice_date ON notices(published_date);
CREATE INDEX idx_payment_date ON fee_payments(payment_date);
CREATE INDEX idx_book_issue_date ON book_issues(issue_date);