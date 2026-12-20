CREATE DATABASE mpa_providers;
USE mpa_providers;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL,
    instructor VARCHAR(100) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    fee DECIMAL(10,2) NOT NULL
);

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(50) DEFAULT 'Enrolled',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
);

INSERT INTO courses (course_name, instructor, duration, fee) VALUES
('Web Development Fundamentals', 'Dr. Ahmed Al-Qahtani', '8 Weeks', 500.00),
('Database Systems', 'Dr. Faisal Al-Harbi', '10 Weeks', 650.00),
('JavaScript Essentials', 'Ms. Reem Al-Otaibi', '6 Weeks', 400.00),
('PHP and MySQL Development', 'Mr. سلمان Al-Dossari', '8 Weeks', 550.00);