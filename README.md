# Vehicle Management System

A straightforward vehicle listing website with an admin panel for managing inventory.

## What It Does

- Public-facing page showing available vehicles
- Click any vehicle to see full details
- Admin login to manage the inventory
- Edit vehicle information
- Pagination for browsing through listings

## Tech Stack

- PHP 8.2.4
- MySQL
- Bootstrap 5

## What You'll Need

- XAMPP (or any Apache/PHP/MySQL setup)
- PHP 8.1+
- MySQL or MariaDB

## Installation

1. Clone or download this project into your htdocs folder

2. Import the db:
    - Open phpMyAdmin at `http://localhost/phpmyadmin`
    - Create a new db called 'gratis_vehicles'
    - Import the `database.sql` file

3. Make sure the db config is correct in `includes/config.php`. Default settings should work with XAMPP out of the box.

4. Access the site:
    - Main Page: `http://localhost/gratis-vehicle-app/public/index.php`
    - Admin login: `http://localhost/gratis-vehicle-app/public/login.php`

## Admin Login

Username: `admin`
Password: `password123`

## DB Structure

**users table**
- Basic authentication
- Passwords hashed using password_hash()

**vehicle table**
- All vehicle info:
    - Make
    - Model
    - Year
    - Condition
    - Price
    - Mileage
    - Image url
    - Description

## Notes

This was built as a technical assessment