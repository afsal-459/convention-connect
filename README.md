# Convention Connect

A PHP + MySQL convention-centre discovery and booking management web application for a college project.

> This repository is a reconstructed starter project based on the previously discussed requirements, not the lost original source code. See the project files and setup instructions below.

## Features

### Customer
- Register and log in
- Search convention centres by name, facilities and location
- View venue information, facilities, capacity, images and indicative daily price
- Submit booking requests
- View booking status and cancel pending requests

### Convention manager
- Register as a manager
- Add and edit owned convention-centre listings
- Upload venue cover images
- View customer booking requests
- Approve or reject pending requests

### Administrator
- Admin dashboard with basic platform counts
- View users and enable/disable accounts

## Technology
- PHP 8+
- MySQL / MariaDB
- HTML, CSS and JavaScript
- PDO prepared statements, password hashing, session-based roles and CSRF checks

## Run with XAMPP
1. Extract the project into `C:\\xampp\\htdocs\\convention_connect`.
2. Start Apache and MySQL.
3. Import `database/convention_connect.sql` using phpMyAdmin.
4. Check `config/config.php` for local database settings (`root` and blank password are XAMPP defaults; change them for your environment).
5. Visit `http://localhost/convention_connect/setup_admin.php` and create the first administrator with a strong password.
6. Delete `setup_admin.php` immediately after creating the administrator.
7. Open `http://localhost/convention_connect`.

## Limitations
This is a reconstructed college-project starter build, not the original lost project. It has not been fully end-to-end tested. Booking conflict checks are application-level; production use requires transactional locking or a stronger date-inventory model. No payment gateway, email/SMS notification, password reset, multi-day booking calendar or manager verification workflow is included.
