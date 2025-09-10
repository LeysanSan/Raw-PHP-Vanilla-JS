CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','staff','student') NOT NULL
);

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  roll_no VARCHAR(20),
  dob DATE,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  exam_name VARCHAR(100),
  marks INT,
  published BOOLEAN DEFAULT 0,
  FOREIGN KEY (student_id) REFERENCES students(id)
);
