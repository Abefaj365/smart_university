-- =====================================================
-- Smart University Complaint & Service Request System
-- Database: smart_university
-- =====================================================

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS smart_university;

-- Step 2: Select the database to use
USE smart_university;

-- =====================================================
-- Table 1: users
-- Stores all user accounts (students and admin)
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,        -- Unique ID for each user
    name VARCHAR(100) NOT NULL,               -- Full name of the user
    email VARCHAR(100) NOT NULL UNIQUE,        -- Email (must be unique)
    department VARCHAR(100) NOT NULL,          -- Department (e.g., CSE, EEE)
    password VARCHAR(255) NOT NULL,            -- Hashed password for security
    role ENUM('student', 'admin') DEFAULT 'student',  -- Role: student or admin
    password_changed TINYINT(1) DEFAULT 1     -- 1 = password changed, 0 = must change (used for admin first login)
);

-- =====================================================
-- Table 2: complaints
-- Stores all complaints/service requests
-- =====================================================
CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,        -- Unique ID for each complaint
    user_id INT NOT NULL,                     -- Which user submitted this complaint
    title VARCHAR(200) NOT NULL,              -- Short title of the complaint
    category VARCHAR(100) NOT NULL,           -- Category (e.g., Academic, Hostel)
    description TEXT NOT NULL,                -- Detailed description
    status ENUM('Pending', 'In Progress', 'Solved') DEFAULT 'Pending',  -- Current status
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,  -- Auto-set date/time
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    -- Foreign key links complaint to the user who created it
    -- ON DELETE CASCADE: if user is deleted, their complaints are also deleted
);

-- =====================================================
-- Insert a default admin account
-- Email: admin@university.com
-- Password: admin123 (hashed with PHP password_hash)
-- =====================================================
-- NOTE: The password hash below is for 'admin123'
-- We will insert admin via PHP instead for proper hashing
-- See: create_admin.php
