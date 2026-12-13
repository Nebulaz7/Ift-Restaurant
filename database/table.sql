-- Run in phpMyAdmin: Import this file. It creates the database and tables.
CREATE DATABASE IF NOT EXISTS ift_restaurant;
USE ift_restaurant;

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(60) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(100) NULL,
  reservation_date DATE NOT NULL,
  reservation_time TIME NOT NULL,
  party_size TINYINT UNSIGNED NOT NULL,
  special_request VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
