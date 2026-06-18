# Bicutan Medical Center Information System (BMCIS)

## Requirements
- PHP 8.0 or higher
- MySQL 5.7 / MariaDB 10.3 or higher
- Apache with mod_rewrite (XAMPP / WAMP / LAMP)

## Installation Steps

### 1. Copy Files
Place the `hospital-system` folder inside your web server root:
- XAMPP: `C:/xampp/htdocs/hospital-system`
- WAMP:  `C:/wamp64/www/hospital-system`
- Linux: `/var/www/html/hospital-system`

### 2. Create Database
1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **Import**
3. Choose file: `hospital-system/database/hospital.sql`
4. Click **Go**

### 3. Configure Database   
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'hospital_db');
define('DB_USER', 'root');       // your MySQL username
define('DB_PASS', '');           // your MySQL password
```

### 4. Create Admin Account
Open your browser and visit:
```
http://localhost/hospital-system/setup.php
```
This creates the default users. **Delete setup.php after running!**

### 5. Login
Visit: `http://localhost/hospital-system/login.php`

| Role  | Username | Password  |
|-------|----------|-----------|
| Admin | admin    | admin123  |
| Staff | staff1   | staff123  |

## Features
- Doctor Management (add, edit, delete, specialty assignment)
- Patient Registration (CRUD with soft delete)
- Admission Module (doctor & room conflict checking via AJAX)
- Calendar View (FullCalendar with specialty color coding)
- Dashboard Analytics (Chart.js — bar, doughnut, line charts)
- Specialty Color Labels
- Activity Log
- Role-based access (Admin / Staff)
- CSRF Protection
- PDO Prepared Statements
- XSS Protection (htmlspecialchars throughout)

## Default Credentials
- Admin: `admin` / `admin123`
- Staff: `staff1` / `staff123`
