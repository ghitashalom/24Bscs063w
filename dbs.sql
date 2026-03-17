CREATE DATABASE IF NOT EXISTS lazzo_advisers;
USE lazzo_advisers;

-- Advice requests table
CREATE TABLE IF NOT EXISTS advice_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    issue_type ENUM('love', 'marriage', 'relationship', 'family') NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending', 'responded', 'closed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Advisers table
CREATE TABLE IF NOT EXISTS advisers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(200),
    bio TEXT,
    image VARCHAR(255),
    experience INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Messages table for contact form
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO testimonials (client_name, content, rating) VALUES
('John D.', 'The advice I received helped save my marriage. Forever grateful!', 5),
('Sarah M.', 'Professional and compassionate advisers. They really understand.', 5),
('Michael R.', 'Got clarity on my relationship issues. Highly recommended!', 4);