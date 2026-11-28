-- 1. Create the Database
DROP DATABASE IF EXISTS pharmacy_db;
CREATE DATABASE pharmacy_db;
USE pharmacy_db;

-- 2. Create Users Table (Handles both Admin and Customers)
CREATE TABLE users (
id INT(11) AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
role ENUM('admin', 'customer') DEFAULT 'customer'
);

-- 3. Create Products Table (Medicine Inventory)
CREATE TABLE products (
id INT(11) AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
price DECIMAL(10, 2) NOT NULL,
stock INT(11) NOT NULL
);

-- 4. Create Cart Table (Temporary storage for user shopping)
CREATE TABLE cart (
id INT(11) AUTO_INCREMENT PRIMARY KEY,
user_id INT(11),
product_id INT(11),
quantity INT(11) DEFAULT 1,
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 5. Create Orders Table (With Status and Delivery Tracking)
CREATE TABLE orders (
id INT(11) AUTO_INCREMENT PRIMARY KEY,
user_id INT(11),
product_details TEXT,
total_price DECIMAL(10, 2),
status ENUM('Pending', 'Processing', 'Out for Delivery', 'Delivered') DEFAULT 'Pending',
delivery_man_name VARCHAR(100) DEFAULT 'Not Assigned',
delivery_man_phone VARCHAR(20) DEFAULT '-',
order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Insert Initial Data for Testing
-- Admin Credentials: admin / 123
INSERT INTO users (username, password, role) VALUES ('admin', '123', 'admin');
-- Customer Credentials: user1 / 123
INSERT INTO users (username, password, role) VALUES ('user1', '123', 'customer');

-- Sample Medicine Data
INSERT INTO products (name, price, stock) VALUES ('Napa Extend', 15.00, 100);
INSERT INTO products (name, price, stock) VALUES ('Ace Plus', 10.00, 50);
INSERT INTO products (name, price, stock) VALUES ('Fexo 120mg', 8.50, 20);
INSERT INTO products (name, price, stock) VALUES ('Sergel 20mg', 7.00, 0); -- Testing Out of Stock