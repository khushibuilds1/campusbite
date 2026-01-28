-- CampusBites Database Setup
-- Run this SQL file in phpMyAdmin or MySQL command line to create all required tables

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS campusbitesdbs;
USE campusbitesdbs;

-- 1. User/Signup Table
CREATE TABLE IF NOT EXISTS signuptbl (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    user_password VARCHAR(255) NOT NULL,
    contactno VARCHAR(20) NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Menu Table
CREATE TABLE IF NOT EXISTS menutbl (
    productid INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Orders Table
CREATE TABLE IF NOT EXISTS orderstbl (
    orderid INT AUTO_INCREMENT PRIMARY KEY,
    id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id) REFERENCES signuptbl(id) ON DELETE CASCADE
);

-- 4. Order Items Table
CREATE TABLE IF NOT EXISTS order_itemstbl (
    itemid INT AUTO_INCREMENT PRIMARY KEY,
    orderid INT NOT NULL,
    productid INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (orderid) REFERENCES orderstbl(orderid) ON DELETE CASCADE,
    FOREIGN KEY (productid) REFERENCES menutbl(productid) ON DELETE CASCADE
);

-- 5. Contact Table
CREATE TABLE IF NOT EXISTS contacttbls (
    contactid INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional: Insert a sample admin user (password: admin123 - change this!)
-- Uncomment the line below and change the password after first login
-- INSERT INTO signuptbl (firstname, lastname, email, user_password, contactno, role) 
-- VALUES ('Admin', 'User', 'admin@campusbite.com', 'admin123', '1234567890', 'admin');

