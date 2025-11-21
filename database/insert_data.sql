-- Sample Data for Student Dashboard
-- Execute this AFTER creating tables

USE student_dashboard;

-- Insert sample student (Namrata Chaurasiya)
INSERT INTO students (student_id, name, email, phone, personal_email, emergency_contact, address, department, semester, academic_year, date_of_birth, admission_date, expected_graduation, class_teacher, academic_advisor, cgpa, credits_earned) VALUES
('IT2023001', 'Namrata Chaurasiya', 'namrata@siwscollege.edu.in', '+91-9876543210', 'namrata.personal@gmail.com', '+91-9876543211', '123 Main Street, Mumbai, Maharashtra', 'Information Technology', 5, '2025-26', '2002-05-15', '2023-07-01', '2026-06-30', 'Dr. Nityashree', 'Prof. Gayatri', 8.2, 88);

-- Insert subjects
INSERT INTO subjects (subject_code, subject_name, faculty_name, faculty_email, faculty_phone, credits, semester, department, room, schedule_days, schedule_time, subject_type) VALUES
('SPM001', 'Software Project Management', 'Nityashree Mam', 'nityashree@siwscollege.edu.in', '+91-9876543210', 2, 5, 'Information Technology', 'Room 401', 'Mon-Sat', '11:45am - 5:45pm', 'Major'),
('DS001', 'Distributed System', 'Gayatri Mam', 'gayatri@siwscollege.edu.in', '+91-9876543211', 2, 5, 'Information Technology', 'Room 401', 'Mon-Sat', '11:45am - 5:45pm', 'Major'),
('ISS001', 'Information System Security', 'Rohana Mam', 'rohana@siwscollege.edu.in', '+91-9876543212', 2, 5, 'Information Technology', 'Room 401', 'Mon-Sat', '11:45am - 5:45pm', 'Major'),
('DIP001', 'Introduction to Digital Image Processing', 'Rani Mam', 'rani@siwscollege.edu.in', '+91-9876543213', 2, 5, 'Information Technology', 'Room 401', 'Mon-Sat', '11:45am - 5:45pm', 'Major'),
('IND001', 'Indian Nyaya on Western Dialect', 'Virgin Mam', 'virgin@siwscollege.edu.in', '+91-9876543214', 2, 5, 'Information Technology', 'Room 401', 'Mon-Sat', '11:45am - 5:45pm', 'Major'),
('MP001', 'Major Practical', 'Nityashree Mam', 'nityashree@siwscollege.edu.in', '+91-9876543210', 2, 5, 'Information Technology', 'Room 201', 'Mon-Sat', '11:45am - 5:45pm', 'Practical'),
('MIN001', 'Minor Practical - Ubuntu', 'Rohana Mam', 'rohana@siwscollege.edu.in', '+91-9876543212', 2, 5, 'Information Technology', 'Room 201', 'Mon-Sat', '11:45am - 5:45pm', 'Minor'),
('EL001', 'Elective - Big Data Framework', 'Sudha Mam', 'sudha@siwscollege.edu.in', '+91-9876543215', 2, 5, 'Information Technology', 'Room 401', 'Mon-Sat', '11:45am - 5:45pm', 'Elective'),
('EP001', 'Elective Practical', 'Sudha Mam', 'sudha@siwscollege.edu.in', '+91-9876543215', 2, 5, 'Information Technology', 'Room 201', 'Mon-Sat', '11:45am - 5:45pm', 'Practical'),
('VSC001', 'VSC - Server Side Programming', 'Virgin Mam', 'virgin@siwscollege.edu.in', '+91-9876543214', 2, 5, 'Information Technology', 'Room 201', 'Mon-Sat', '11:45am - 5:45pm', 'Elective'),
('FP001', 'Field Project - For Organisation', 'Gayatri Mam', 'gayatri@siwscollege.edu.in', '+91-9876543211', 2, 5, 'Information Technology', 'Room 201', 'Mon-Sat', '11:45am - 5:45pm', 'Project');

-- Insert assignments (matching your frontend)
INSERT INTO assignments (subject_id, title, description, assigned_date, due_date, max_marks, assignment_type) VALUES
(2, 'RMI Client and Server Communication', 'Create RMI client and RMI server and try to create a communication using Java', '2024-07-23', '2024-07-30', 100, 'Individual'),
(10, 'Calculator with Read-only Result', 'Create a calculator to display the result on same page in read only text box', '2024-07-19', '2024-07-26', 100, 'Individual'),
(11, 'Organisation Project with Certificate', 'Create a project for an organisation and submit it with certificate', '2024-07-20', '2024-08-05', 100, 'Project'),
(6, 'Practical 1 with Output', 'Write practical 1 in assignment sheet with output', '2024-07-17', '2024-07-24', 100, 'Individual'),
(10, 'Dynamic College Website', 'Create a dynamic college website using PHP', '2024-07-04', '2024-07-11', 100, 'Individual'),
(10, 'Database Integration Project', 'Create PHP application with MySQL database', '2024-06-28', '2024-07-05', 100, 'Individual');

-- Insert assignment submissions (some completed)
INSERT INTO submissions (assignment_id, student_id, submission_date, status, marks_obtained, feedback, graded_by) VALUES
(1, 1, '2024-07-29 14:30:00', 'Graded', 80, 'Good implementation of RMI communication. Well structured code.', 'Gayatri Mam'),
(2, 1, '2024-07-25 16:45:00', 'Graded', 85, 'Very good implementation. Clean code and proper functionality.', 'Virgin Mam'),
(5, 1, '2024-07-10 12:20:00', 'Graded', 82, 'Good work on PHP implementation. Nice design and functionality.', 'Virgin Mam'),
(6, 1, '2024-07-03 18:15:00', 'Graded', 70, 'Good database integration. Could improve error handling.', 'Virgin Mam');

-- Insert exam schedule (matching your frontend)
INSERT INTO exams (subject_id, exam_name, exam_date, exam_time, duration, room, exam_type, max_marks) VALUES
(1, 'Software Project Management', '2025-08-11', '11:30:00', 30, 'Room 401', 'External', 100),
(2, 'Distributed System', '2025-08-12', '11:30:00', 30, 'Room 401', 'External', 100),
(3, 'Information System Security', '2025-08-13', '11:30:00', 30, 'Room 401', 'External', 100),
(4, 'Introduction to Digital Image Processing', '2025-08-14', '11:30:00', 30, 'Room 401', 'External', 100),
(5, 'Indian Nyaya on Western Dialect', '2025-08-16', '11:30:00', 30, 'Room 401', 'External', 100),
(6, 'Major Practical', '2025-08-18', '11:30:00', 30, 'Room 401', 'Practical', 100),
(7, 'Minor Practical - Ubuntu', '2025-08-19', '11:30:00', 30, 'Room 401', 'Practical', 100),
(8, 'Elective - Big Data Framework', '2025-08-20', '11:30:00', 30, 'Room 401', 'External', 100),
(9, 'Elective Practical', '2025-08-21', '11:30:00', 30, 'Room 401', 'Practical', 100),
(11, 'Field Project - For Organisation', '2025-08-22', '11:30:00', 30, 'Room 401', 'Project', 100);

-- Insert notices (matching your frontend)
INSERT INTO notices (title, content, notice_type, published_by, published_date, expiry_date, target_audience) VALUES
('URGENT: Exam Schedule Released', 'Class test for semester 5 will commence from August 11th, 2025. All students are required to download their hall tickets from the student portal by August 8th.', 'Urgent', 'Examination Department', '2025-07-20', '2025-08-11', 'Students'),
('Library Timing Update', 'During the examination period, the library will remain open from 8:00 AM to 5:00 PM on all working days including Saturdays.', 'Academic', 'Library Department', '2025-07-29', '2025-08-31', 'Students'),
('Annual Tech Fest 2026', 'Registration is now open for the Annual Tech Fest 2026. Students can participate in various competitions including coding, robotics, and project exhibitions. Event Date: February 15-17, 2026. Registration Deadline: February 28, 2026.', 'Event', 'Event Committee', '2025-07-25', '2026-02-28', 'Students');

-- Insert fee structure (all the fees from your frontend)
INSERT INTO fee_structure (fee_head, amount, semester, academic_year, department, due_date) VALUES
('Admission Processing Fees', 200.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Tuition Fees', 18650.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Library Fees', 1200.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Exam Fees', 2750.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Other Fees - Extra Cur Activities', 250.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Sports', 250.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Development Fund', 840.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Laboratory Fees', 6800.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Alumni Association Fees', 25.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Project Fees', 1000.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Certificate and Degree Registration Fees Any Two', 2500.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Association Fees', 200.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Credit Course Fees', 750.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Examination and Evaluation Fees', 20.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Marksheet Fees', 100.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Magazine Fees', 100.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('I Card and Identity Cards', 80.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Group Insurance', 62.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Student Welfare Fund', 50.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Industrial Visit Fees', 500.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('E-Charges', 20.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('University Sports and Cultural Activities', 36.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Vice-Chancellors Fund', 20.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Disaster Relief Fund', 10.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('S-Swatha', 50.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('NSS', 10.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Computer Practicals', 1000.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Entrepreneurship Development Cell', 10.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Digitization Facilities', 70.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Sports Contribution', 60.00, 5, '2025-26', 'Information Technology', '2025-07-31'),
('Computer Internet Fees', 500.00, 5, '2025-26', 'Information Technology', '2025-07-31');

-- Insert fee payments (all fees paid - matching your frontend)
INSERT INTO fee_payments (student_id, fee_structure_id, amount_paid, payment_date, payment_method, transaction_id, receipt_number, status) VALUES
(1, 1, 200.00, '2025-07-15', 'NEFT', 'TXN987654321', 'RCP001', 'Paid'),
(1, 2, 18650.00, '2025-07-15', 'NEFT', 'TXN987654322', 'RCP002', 'Paid'),
(1, 3, 1200.00, '2025-07-15', 'NEFT', 'TXN987654323', 'RCP003', 'Paid'),
(1, 4, 2750.00, '2025-07-15', 'NEFT', 'TXN987654324', 'RCP004', 'Paid'),
(1, 5, 250.00, '2025-07-15', 'NEFT', 'TXN987654325', 'RCP005', 'Paid'),
(1, 6, 250.00, '2025-07-15', 'NEFT', 'TXN987654326', 'RCP006', 'Paid'),
(1, 7, 840.00, '2025-07-15', 'NEFT', 'TXN987654327', 'RCP007', 'Paid'),
(1, 8, 6800.00, '2025-07-15', 'NEFT', 'TXN987654328', 'RCP008', 'Paid'),
(1, 9, 25.00, '2025-07-15', 'NEFT', 'TXN987654329', 'RCP009', 'Paid'),
(1, 10, 1000.00, '2025-07-15', 'NEFT', 'TXN987654330', 'RCP010', 'Paid'),
(1, 11, 2500.00, '2025-07-15', 'NEFT', 'TXN987654331', 'RCP011', 'Paid'),
(1, 12, 200.00, '2025-07-15', 'NEFT', 'TXN987654332', 'RCP012', 'Paid'),
(1, 13, 750.00, '2025-07-15', 'NEFT', 'TXN987654333', 'RCP013', 'Paid'),
(1, 14, 20.00, '2025-07-15', 'NEFT', 'TXN987654334', 'RCP014', 'Paid'),
(1, 15, 100.00, '2025-07-15', 'NEFT', 'TXN987654335', 'RCP015', 'Paid'),
(1, 16, 100.00, '2025-07-15', 'NEFT', 'TXN987654336', 'RCP016', 'Paid'),
(1, 17, 80.00, '2025-07-15', 'NEFT', 'TXN987654337', 'RCP017', 'Paid'),
(1, 18, 62.00, '2025-07-15', 'NEFT', 'TXN987654338', 'RCP018', 'Paid'),
(1, 19, 50.00, '2025-07-15', 'NEFT', 'TXN987654339', 'RCP019', 'Paid'),
(1, 20, 500.00, '2025-07-15', 'NEFT', 'TXN987654340', 'RCP020', 'Paid'),
(1, 21, 20.00, '2025-07-15', 'NEFT', 'TXN987654341', 'RCP021', 'Paid'),
(1, 22, 36.00, '2025-07-15', 'NEFT', 'TXN987654342', 'RCP022', 'Paid'),
(1, 23, 20.00, '2025-07-15', 'NEFT', 'TXN987654343', 'RCP023', 'Paid'),
(1, 24, 10.00, '2025-07-15', 'NEFT', 'TXN987654344', 'RCP024', 'Paid'),
(1, 25, 50.00, '2025-07-15', 'NEFT', 'TXN987654345', 'RCP025', 'Paid'),
(1, 26, 10.00, '2025-07-15', 'NEFT', 'TXN987654346', 'RCP026', 'Paid'),
(1, 27, 1000.00, '2025-07-15', 'NEFT', 'TXN987654347', 'RCP027', 'Paid'),
(1, 28, 10.00, '2025-07-15', 'NEFT', 'TXN987654348', 'RCP028', 'Paid'),
(1, 29, 70.00, '2025-07-15', 'NEFT', 'TXN987654349', 'RCP029', 'Paid'),
(1, 30, 60.00, '2025-07-15', 'NEFT', 'TXN987654350', 'RCP030', 'Paid'),
(1, 31, 500.00, '2025-07-15', 'NEFT', 'TXN987654351', 'RCP031', 'Paid');

-- Insert library books (matching your frontend)
INSERT INTO library_books (isbn, title, author, publisher, publication_year, category, total_copies, available_copies, location, price, added_date) VALUES
('978-0-13-283796-2', 'Data Structures and Algorithms', 'Thomas H. Cormen', 'MIT Press', 2022, 'Computer Science', 5, 4, 'CS Section A1', 1200.00, '2023-01-15'),
('978-0-07-352332-3', 'Database System Concepts', 'Abraham Silberschatz', 'McGraw Hill', 2021, 'Computer Science', 3, 2, 'CS Section A2', 1500.00, '2023-01-20'),
('978-0-13-212695-3', 'Computer Networks', 'Andrew S. Tanenbaum', 'Pearson', 2020, 'Computer Science', 4, 3, 'CS Section B1', 1300.00, '2023-02-01'),
('978-0-13-394303-0', 'Software Engineering', 'Ian Sommerville', 'Pearson', 2019, 'Computer Science', 3, 3, 'CS Section B2', 1400.00, '2023-02-10'),
('978-1-11-82729-0', 'Operating System Concepts', 'Abraham Silberschatz', 'Wiley', 2021, 'Computer Science', 4, 3, 'CS Section C1', 1350.00, '2023-02-15');

-- Insert book issues (matching your frontend)
INSERT INTO book_issues (student_id, book_id, issue_date, due_date, status, issued_by) VALUES
(1, 1, '2025-07-15', '2025-08-15', 'Issued', 'Librarian'),
(1, 2, '2025-07-20', '2025-08-20', 'Issued', 'Librarian'),
(1, 3, '2025-07-10', '2025-08-05', 'Issued', 'Librarian'),
(1, 4, '2025-07-08', '2025-08-03', 'Issued', 'Librarian'),
(1, 5, '2025-07-25', '2025-08-25', 'Issued', 'Librarian');