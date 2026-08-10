# Rent Management System

A lightweight web-based property and rent management application built with PHP, MySQL, and PDO. It helps landlords and property managers track apartments, tenants, rent payments, and family support records through a simple dashboard-driven interface.

## Overview

This project is designed for small to medium property management workflows where a simple, local-first solution is preferred over a large framework. It includes:

- a secure login system with session-based authentication
- a dashboard with summary metrics and visual charts
- apartment management pages
- tenant management and search capabilities
- rent payment tracking with statuses such as Paid, Pending, and Overdue
- family support record management
- CSV export for common reporting workflows

## Technology Stack

- PHP 7+ / 8+
- MySQL
- PDO for database access
- HTML, CSS, and JavaScript
- Chart.js for dashboard charts

## Project Structure

- [dashboard.php](dashboard.php) — main overview page with summary metrics and charts
- [apartments.php](apartments.php) — apartment listing and management interface
- [tenants.php](tenants.php) — tenant listing, search, and export actions
- [payments.php](payments.php) — payment record tracking and status management
- [family_support.php](family_support.php) — family support record management
- [login.php](login.php) — authentication entry point
- [db.php](db.php) — database connection file
- [config.template.php](config.template.php) — database configuration template
- [schema.sql](schema.sql) — sample MySQL database schema
- [add_*.php](add_tenant.php), [edit_*.php](edit_tenant.php), [delete_*.php](delete_tenant.php) — create, update, and delete workflows

## Prerequisites

Before running the project, make sure you have:

- a PHP-enabled web server such as Apache, Nginx, or PHP’s built-in development server
- a MySQL database server
- PHP with PDO MySQL enabled

## Installation and Setup

### 1. Clone the repository

```bash
git clone <repository-url>
cd Rent-Management-System
```

### 2. Configure the database

Create a copy of the configuration template:

```bash
cp config.template.php config.php
```

Then update [config.php](config.php) with your local database details:

- database host
- database name
- database username
- database password
- database port

### 3. Import the database schema

Import [schema.sql](schema.sql) into your MySQL database.

Example:

```bash
mysql -u root -p < schema.sql
```

### 4. Run the application

You can run the app locally with PHP’s built-in server:

```bash
php -S localhost:8000
```

Then open:

```text
http://localhost:8000/login.php
```

### 5. Local XAMPP / WAMP setup

If you are using XAMPP or WAMP:

1. Place the project folder inside the web server’s root directory (commonly `htdocs` for XAMPP).
2. Start Apache and MySQL.
3. Create the database and import [schema.sql](schema.sql).
4. Open the app in your browser at:

```text
http://localhost/Rent-Management-System/login.php
```

## Database Notes

The application expects a MySQL database with tables for:

- `users` for authentication
- `apartments`
- `tenants`
- `rent_payments`
- `family_support`

The included [schema.sql](schema.sql) file provides a starting point for these tables.

## Usage

1. Log in using a valid user account from the `users` table.
2. Use the dashboard to review overall rent and payment activity.
3. Navigate to apartments, tenants, payments, or family support to manage records.
4. Use the built-in search fields to filter records quickly.
5. Export data to CSV from supported pages for reporting.

## Security Notes

- The application uses session-based authentication and PDO prepared statements.
- Password verification is supported, and the code also includes a fallback for legacy plain-text passwords.
- For production use, it is strongly recommended to store passwords using `password_hash()` and `password_verify()` only.

## Future Improvements

Potential enhancements include:

- improving validation and form handling
- adding role-based access control
- implementing apartment and tenant detail views
- expanding reporting and export features
- adding a proper admin panel for user management

## License

This project is provided as a learning and administrative tool. Please review and adjust licensing terms as needed for your own deployment.
