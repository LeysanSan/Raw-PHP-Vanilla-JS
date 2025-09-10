-- === USERS (Auth) ===
INSERT INTO users (id, name, email, password, role) VALUES
(1, 'Admin User', 'admin@example.com', '$2y$12$InyuKVQMWUP1aq3Y7fLZne49vq1cBFoMetjlMPuvnpZL3tM/zJHJG', 'admin'),
(2, 'Staff Member', 'staff@example.com', '$2y$12$InyuKVQMWUP1aq3Y7fLZne49vq1cBFoMetjlMPuvnpZL3tM/zJHJG', 'staff'),
(3, 'Student One', 'student1@example.com', '$2y$12$InyuKVQMWUP1aq3Y7fLZne49vq1cBFoMetjlMPuvnpZL3tM/zJHJG', 'student'),
(4, 'Student Two', 'student2@example.com', '$2y$12$InyuKVQMWUP1aq3Y7fLZne49vq1cBFoMetjlMPuvnpZL3tM/zJHJG', 'student');

-- password for all = "password123"

-- === STUDENTS ===
INSERT INTO students (id, name, email, roll_no, dob, course) VALUES
(1, 'Student One', 'student1@example.com', '1001', '2005-04-12', 'Mathematics'),
(2, 'Student Two', 'student2@example.com', '1002', '2004-09-23', 'Science');

-- === FEES ===
INSERT INTO fees (id, student_id, amount, status, due_date) VALUES
(1, 1, 5000, 'paid', '2025-07-01'),
(2, 2, 5000, 'unpaid', '2025-07-01');

-- === RESULTS ===
INSERT INTO results (id, student_id, exam_name, subject, marks, max_marks) VALUES
(1, 1, 'Midterm 2025', 'Mathematics', 88, 100),
(2, 2, 'Midterm 2025', 'Science', 72, 100);

-- === BLOG POSTS ===
INSERT INTO posts (id, title, body, status, created_at) VALUES
(1, 'Welcome to Aadarsh Coaching Academy', 'We are excited to launch our new student portal!', 'published', NOW()),
(2, 'Exam Tips', 'Here are 5 tips to help you prepare for exams effectively.', 'published', NOW());
