-- Run this in phpMyAdmin: create a database called ift_restaurant, then Import this file.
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

-- TODO (leader): add a menu_items table if the menu should come from the database.
