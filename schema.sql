-- Rent Management System Database Schema
-- Import this file into a MySQL database before running the application.

CREATE DATABASE IF NOT EXISTS rent_management_system;
USE rent_management_system;

CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS apartments (
  apartment_id INT AUTO_INCREMENT PRIMARY KEY,
  address VARCHAR(255) NOT NULL,
  unit_number VARCHAR(50) DEFAULT NULL,
  monthly_rent DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tenants (
  tenant_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) DEFAULT NULL,
  phone VARCHAR(50) DEFAULT NULL,
  apartment_id INT DEFAULT NULL,
  move_in_date DATE DEFAULT NULL,
  move_out_date DATE DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_tenants_apartment
    FOREIGN KEY (apartment_id) REFERENCES apartments(apartment_id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS rent_payments (
  payment_id INT AUTO_INCREMENT PRIMARY KEY,
  tenant_id INT NOT NULL,
  apartment_id INT NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  payment_month VARCHAR(20) NOT NULL,
  payment_date DATE NOT NULL,
  status ENUM('Paid','Pending','Overdue') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payments_tenant
    FOREIGN KEY (tenant_id) REFERENCES tenants(tenant_id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_payments_apartment
    FOREIGN KEY (apartment_id) REFERENCES apartments(apartment_id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS family_support (
  support_id INT AUTO_INCREMENT PRIMARY KEY,
  month_year VARCHAR(20) NOT NULL,
  amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  recipient VARCHAR(100) NOT NULL,
  notes TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample user (password is 'password123' hashed with password_hash())
-- You should replace this with your own secure credentials after first setup.
INSERT INTO users (username, password, full_name)
VALUES (
  'admin',
  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'Administrator'
)
ON DUPLICATE KEY UPDATE username = username;
