# Setup Instructions for Student Attendance System

## Prerequisites
- XAMPP installed on your system
- Web browser

## Setup Steps

### 1. Start XAMPP
- Open XAMPP Control Panel
- Start Apache and MySQL services

### 2. Create Database
- Open your browser and go to: `http://localhost/phpmyadmin`
- Click on "Import" tab
- Click "Choose File" and select `database_schema.sql`
- Click "Go" to execute the SQL script
- This will create the `attendance_system` database with all tables

### 3. Move Files to XAMPP
- Copy all PHP files to: `C:\xampp\htdocs\attendance\` (or your XAMPP htdocs folder)
- Files to copy:
  - config.php
  - studentForm.php
  - courseForm.php
  - classAttendance.php

### 4. Access the Application
- Student Form: `http://localhost/attendance/studentForm.php`
- Course Form: `http://localhost/attendance/courseForm.php`
- Class Attendance: `http://localhost/attendance/classAttendance.php`

## Usage Order
1. First, add students using the Student Form
2. Then, add courses using the Course Form
3. Finally, record attendance using the Class Attendance form

## Database Structure
- **students**: Stores student information
- **courses**: Stores course details
- **attendance**: Records attendance with foreign keys to students and courses

## Troubleshooting
- If you get connection errors, check that MySQL is running in XAMPP
- Default MySQL credentials: username=`root`, password=`` (empty)
- Make sure the database name in config.php matches your database
