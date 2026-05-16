# QR Code Attendance Tracking System 

## Overview
The QR Code Attendance Tracking System is a web-based application that allows lecturers to generate QR codes for sessions and enables students to scan them to mark attendance.

The system ensures:
- Accurate attendance tracking
- Prevention of duplicate records
- Secure access through authentication
- Real-time interaction between frontend and backend

---

## Features
 
### Authentication
- Student and Lecturer signup
- Login and logout functionality
- Session-based access control

### QR Code System
- Lecturer generates QR codes for sessions
- Students scan QR codes to mark attendance

### Attendance Management
- Automatic attendance recording
- Duplicate scan prevention
- Session-based attendance tracking

### Dashboards
- Student dashboard (view attendance history)
- Lecturer dashboard (view session attendance)

---

## System Architecture

### Frontend
- HTML, CSS, JavaScript
- QR Scanner (JavaScript)

### Backend
- PHP
- REST-style request handling

### Database
- MySQL (via WAMP/phpMyAdmin)

### QR Library
- `phpqrcode` (QR generation)

---

## ⚙️ Setup Instructions (WAMP)

### 1. Install WAMP
Download and install WAMP server.

### 2. Place Project
Move project folder to: C:\wamp64\www\

### 3. Start WAMP
- Ensure WAMP icon is green
- Apache and MySQL must be running

### 4. Create Database
- Open: http://localhost/phpmyadmin
- Create database (e.g. `attendance_db`)
- Import or create required tables

### 5. Configure Database
Update:config/db.php

### 6. Run Application
Open in browser: http://localhost/attendance-system/


---

## User Roles

### Student
- Sign up and log in
- Scan QR code
- View attendance history

### Lecturer
- Generate QR codes
- View attendance records
- Manage sessions

---
