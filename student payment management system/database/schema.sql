-- Student Payment Management System Database Schema
-- S1-S6_L3-L5 School System Configuration

-- Create database
CREATE DATABASE IF NOT EXISTS student_payment_system;
USE student_payment_management_system;

-- Students table for S1-S6_P1-P6 system
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reg_number VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    class VARCHAR(50) NOT NULL,
    section ENUM('S1', 'S2', 'S3', 'S4', 'S5', 'L6') NOT NULL,
    father_name VARCHAR(100) NOT NULL,
    mother_name VARCHAR(100) NOT NULL,
    parent_phone_number VARCHAR(20) NOT NULL,
    status ENUM('active', 'inactive', 'graduated', 'transferred', 'suspended') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (reg_number),
    INDEX (section),
    INDEX (class)
);

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_type ENUM('tuition', 'activity_fee', 'materials', 'transportation', 'uniform', 'late_fee', 'other') DEFAULT 'tuition',
    receipt_number VARCHAR(50) UNIQUE NOT NULL,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'completed',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    INDEX (student_id),
    INDEX (payment_date)
);

-- Insert sample data for S1-S6_L3-L5 system
INSERT INTO students (reg_number, name, class, section, father_name, mother_name, parent_phone_number) VALUES
('S1-001', 'John Smith', 'S1', 'S1', 'Robert Smith', 'Mary Smith', '0788123456'),
('S2-001', 'Sarah Johnson', 'S2', 'S2', 'David Johnson', 'Lisa Johnson', '0788234567'),
('S3-001', 'Michael Brown', 'S3', 'S3', 'James Brown', 'Jennifer Brown', '0788345678'),
('S4-001', 'Emma Wilson', 'S4', 'S4', 'Thomas Wilson', 'Patricia Wilson', '0788456789'),
('S5-001', 'Daniel Davis', 'S5', 'S5', 'Richard Davis', 'Susan Davis', '0788567890'),
('S6-001', 'Olivia Taylor', 'L6', 'L6', 'Charles Taylor', 'Barbara Taylor', '0788678901'),
('L1-001', 'Sophia Anderson', 'L1', 'L6', 'William Anderson', 'Margaret Anderson', '0788789012'),
('L2-001', 'Lucas Miller', 'L2', 'L6', 'Joseph Miller', 'Jennifer Miller', '0788789013'),
('L3-001', 'Ethan Garcia', 'L3', 'L6', 'Robert Garcia', 'Maria Garcia', '0788789014'),
('L4-001', 'Mia Martinez', 'L4', 'L6', 'Luis Martinez', 'Ana Martinez', '0788789015'),
('L5-001', 'Noah Rodriguez', 'L5', 'L6', 'Juan Rodriguez', 'Carmen Rodriguez', '0788789016');

-- Insert sample payments
INSERT INTO payments (student_id, amount, payment_method, payment_type, receipt_number, notes) VALUES
(1, 150000, 'cash', 'tuition', 'RCPT20240415001', 'Full year tuition payment - S1'),
(2, 150000, 'mobile_money', 'tuition', 'RCPT20240415002', 'Full year tuition payment - S2'),
(3, 75000, 'bank_transfer', 'tuition', 'RCPT20240415003', 'Half year tuition payment - S3'),
(4, 150000, 'cash', 'tuition', 'RCPT20240415004', 'Full year tuition payment - S4'),
(5, 150000, 'mobile_money', 'tuition', 'RCPT20240415005', 'Full year tuition payment - S5'),
(6, 150000, 'cash', 'tuition', 'RCPT20240415006', 'Full year tuition payment - L1'),
(7, 150000, 'bank_transfer', 'tuition', 'RCPT20240415007', 'Full year tuition payment - L2'),
(8, 150000, 'mobile_money', 'tuition', 'RCPT20240415008', 'Full year tuition payment - L3'),
(9, 150000, 'cash', 'tuition', 'RCPT20240415009', 'Full year tuition payment - L4'),
(10, 150000, 'cash', 'tuition', 'RCPT20240415010', 'Full year tuition payment - L5');
