# Campus Complaint and Maintenance Management System

**Course:** Software Project Management (CSE-494), Final-term Examination, Fall 2026
**Institution:** COMSATS University Islamabad, Sahiwal Campus
**Student:** Ali Hasnain (FA23-BSE-140)
**Instructor:** Mr. Bilal Shabbir Qaisar

## Introduction

A small web application that lets students report campus facility problems (broken furniture, faulty electricity, projector or Wi-Fi issues) and lets an administrator track and update them. It replaces informal reporting with a single record of every complaint and its current status.

It runs locally on XAMPP (Apache + MySQL/MariaDB + PHP) and needs no internet services.

## Functionality

**Student**
- Log in and log out securely
- Submit a complaint (title, category, location, description)
- View own complaints and their status (Pending, In Progress, Resolved)
- Cannot see other students' complaints

**Administrator**
- View all complaints with the submitting student's name
- Open complaint details and update status
- Dashboard totals by status and a summary by category

**Security and quality**
- Passwords stored as bcrypt hashes
- Role-based access control for student and admin pages
- CSRF tokens on all forms, prepared SQL statements, escaped output
- Server-side validation of all fields

## Technology stack

| Layer | Technology |
|---|---|
| Server | Apache (XAMPP) |
| Language | PHP 8.x (PDO) |
| Database | MySQL / MariaDB |
| Front end | HTML, CSS, JavaScript |

## Database structure

Database name: `campus_complaints`

**users**

| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED | Primary key, auto increment |
| name | VARCHAR(100) | |
| email | VARCHAR(150) | Unique |
| password | VARCHAR(255) | bcrypt hash |
| role | ENUM('student','admin') | |

**complaints**

| Column | Type | Notes |
|---|---|---|
| id | INT UNSIGNED | Primary key, auto increment |
| student_id | INT UNSIGNED | Foreign key to `users.id` |
| title | VARCHAR(100) | |
| category | ENUM | Classroom, Laboratory, Furniture, Electricity, Internet Connectivity |
| location | VARCHAR(50) | |
| description | TEXT | |
| status | ENUM | Pending (default), In Progress, Resolved |
| created_at, updated_at | DATETIME | |

One user (student) can have many complaints.

## Project structure

```
index.php            Login page
student.php          Student dashboard (submit and view complaints)
admin.php            Administrator dashboard (review, update status, summary)
logout.php           Ends the session
config.php           Database settings (XAMPP defaults)
includes/            Shared bootstrap (PDO, sessions, CSRF), header, footer
assets/              style.css, script.js, logo.png
database/            campus_complaints.sql (schema and demo data)
tests/               Manual test cases
```

## Installation (Windows, XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) with Apache, MySQL, PHP and phpMyAdmin.
2. Download this repository (**Code > Download ZIP**) or run:
   ```
   git clone https://github.com/alihasnain-engineer/campus-complaint-management-system.git
   ```
3. Put the project in a folder named `campus-complaint-system` inside `C:\xampp\htdocs\`, so that `C:\xampp\htdocs\campus-complaint-system\index.php` exists. If you downloaded the ZIP, rename the extracted folder `campus-complaint-management-system-main` to `campus-complaint-system`.
4. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
5. Open <http://localhost/phpmyadmin/>, choose the **Import** tab, select `database/campus_complaints.sql` and click **Import**. This creates the `campus_complaints` database with its two tables and demo data.
6. Open <http://localhost/campus-complaint-system/>.

`config.php` uses the XAMPP defaults (host `127.0.0.1`, port `3306`, user `root`, empty password). Change it only if your MySQL setup differs. If Apache uses port 8080, use `http://localhost:8080/campus-complaint-system/`.

Open the application through Apache (`localhost`), not by double-clicking the PHP files or using Live Server.

## Demonstration credentials

These are demo accounts for local use only.

| Role | Email | Password |
|---|---|---|
| Administrator | admin@campus.test | Admin123 |
| Student | student@campus.test | Student123 |
| Second student | student2@campus.test | Student123 |

The SQL file also adds five sample complaints (projector, Wi-Fi, chair, tube light, lost bag) so the dashboards are not empty. All data is fictional sample data.

## Suggested demonstration

1. Log in as `student@campus.test` and submit a complaint. It appears as **Pending**.
2. Log in as `admin@campus.test`, open the complaint and set it to **In Progress**. The dashboard totals update.
3. Log in as the student again and see the new status.

See [tests/MANUAL_TEST_CASES.md](tests/MANUAL_TEST_CASES.md) for the full test checklist.

## Notes

This is an academic project intended for local demonstration, not public production hosting.
