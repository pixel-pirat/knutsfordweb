-- Database Schema for Student Attendance System
-- Run this in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS attendance_system;
USE attendance_system;

-- Students Table
CREATE TABLE IF NOT EXISTS students (
    studentID INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    courseID VARCHAR(20) PRIMARY KEY,
    courseName VARCHAR(100) NOT NULL,
    lecturer VARCHAR(100) NOT NULL,
    level ENUM('100', '200', '300', '400') NOT NULL,
    startTime TIME NOT NULL,
    endTime TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Attendance Table
CREATE TABLE IF NOT EXISTS attendance (
    attendanceID INT PRIMARY KEY AUTO_INCREMENT,
    courseID VARCHAR(20) NOT NULL,
    studentID INT NOT NULL,
    date DATE NOT NULL,
    timeIn TIME NOT NULL,
    timeOut TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (courseID) REFERENCES courses(courseID) ON DELETE CASCADE,
    FOREIGN KEY (studentID) REFERENCES students(studentID) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (courseID, studentID, date)
);
