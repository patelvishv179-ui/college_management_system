# 🎓 College Management System

A complete **College Management System** developed using **PHP, MySQL, HTML5, CSS3, JavaScript, Bootstrap and FPDF**.

This web application simplifies college administration by providing a centralized platform to manage students, faculty, clerks, librarians, principals, notices, attendance, marksheets, fees, and library operations through a secure and user-friendly interface.

---

# 🚀 Features

* 🔐 Secure Login & Logout System
* 🔒 Password Hashing using Bcrypt
* 👨‍🎓 Student Dashboard
* 👨‍🏫 Faculty Dashboard
* 👨‍💼 Clerk Dashboard
* 📚 Librarian Dashboard
* 🎓 Principal Dashboard
* 📢 Notice Management System
* 💰 Fee Management System
* 📊 Attendance Management
* 📝 Marksheet Management
* 📚 Library Management
* 📧 Contact Request Management
* 🖼️ Profile Picture Upload
* 📄 PDF Report Generation
* 🗂️ Role-Based Access Control
* ⚡ Fast & User-Friendly Navigation

---

# 🛠️ Technologies Used

* PHP
* MySQL
* HTML5
* CSS3
* Bootstrap 5
* JavaScript
* FPDF Library

---

# 📁 Project Structure

```text
College-Management-System/
│
├── Assets/
│   ├── Video.mp4
│   ├── Connection.php
│   ├── College_Management_System_Documentation.pdf
|
├── fpdf186/
│
├── uploads/
│   ├── clerk_profile_pictures/
│   ├── faculty_profile_pictures/
│   ├── librarian_profile_pictures/
│   ├── notices/
│   ├── principal_profile_pictures/
│   └── student_profile_pictures/
│
├── Student_Dashboard.php
├── Faculty_Dashboard.php
├── Clerk_Dashboard.php
├── Librarian_Dashboard.php
├── Principal_Dashboard.php
│
├── Login.php
├── Logout.php
├── index.php
├── README.md
└── database.sql
```

---

# 👥 User Modules

## 👨‍🎓 Student

* View Dashboard
* Update Profile
* View Notices
* View Semester Marksheets

---

## 👨‍🏫 Faculty

* Manage Student Information
* Prepare Marksheets
* Manage Attendance
* View Student Marksheets
* View Notices

---

## 👨‍💼 Clerk

* Dashboard Overview
* Manage Student Information
* Manage Faculty Information
* Manage Attendance
* Manage Marksheets
* Create College Notices
* View Published Notices
* Change Fee Structure
* Collect Student Fees
* View Pending Fees
* View Collected Fees
* View Contact Requests

---

## 📚 Librarian

* Create Book Records
* Manage Issued Books
* Manage Returned Books

---

## 🎓 Principal

* Monitor Overall College Activities
* View System Information
* Access Administrative Reports

---

# 📂 Upload System

The project stores uploaded files inside the following directories:

```text
uploads/
├── student_profile_pictures/
├── faculty_profile_pictures/
├── clerk_profile_pictures/
├── librarian_profile_pictures/
├── principal_profile_pictures/
└── notices/
```

---

# 📄 PDF Generation

This project uses the **FPDF Library** to generate printable PDF reports and documents.

---

# 🔒 Security

* Passwords are securely stored using **Bcrypt Hashing**.
* Role-Based Authentication System.
* Session-Based User Authorization.
* Protected Dashboard Access.
* Secure Login & Logout Mechanism.

---

# ⚙️ Installation Guide

## Step 1

Clone the repository.

```bash
git clone https://github.com/your-username/College-Management-System.git
```

---

## Step 2

Move the project folder to your local server.

### XAMPP

```text
xampp/htdocs/
```

### WAMP

```text
wamp64/www/
```

---

## Step 3

Create a new MySQL database.

Example:

```text
college_management_system
```

---

## Step 4

Import the `database.sql` file using **phpMyAdmin**.

---

## Step 5

Update the database connection inside:

```text
Assets/Connection.php
```

---

## Step 6

Start **Apache** and **MySQL**.

---

## Step 7

Open your browser.

```text
http://localhost/College-Management-System/
```

---

# 🔒 Demo Information

This project is publicly available for portfolio purposes.

For security reasons:

* Only the **Home Page** and **Login Page** are publicly accessible.
* Internal modules require authentication.
* Dummy data and hashed passwords are used for demonstration.

---

# 📸 Screenshots

The project includes the following modules:

* 🏠 Home Page
* 🔐 Login Page
* 👨‍🎓 Student Dashboard
* 👨‍🏫 Faculty Dashboard
* 👨‍💼 Clerk Dashboard
* 📚 Librarian Dashboard
* 🎓 Principal Dashboard

---

# 🚀 Future Improvements

* 📧 Email Notifications
* 🎓 Online Admission System
* 📱 Mobile Application
* 🔔 Push Notifications
* 📈 Dashboard Analytics
* 📷 QR Code Attendance
* 🌐 REST API Integration
* 🌍 Multi-language Support

---

# 🎯 Project Objective

The primary objective of this project is to automate college administration and reduce manual work through a secure, efficient, and user-friendly web application that improves academic and administrative management.

---

## 📄 Project Documentation

For security reasons, the complete functionality of the system is not publicly accessible.

Please download the project documentation to view dashboards, features, and workflow.

[📄 Download Documentation](Assets/College_Management_System_Documentation.pdf)

---

# 👨‍💻 Developer

**Patel Vishv**

**B.Sc. Information Technology Student**

Aspiring **Full Stack Web Developer**

---

# ⭐ Support

If you found this project useful, please consider giving it a **⭐ Star** on GitHub.

Your support is greatly appreciated!

---

## ❤️ Thank You for Visiting This Project
