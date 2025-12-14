CREATE DATABASE IF NOT EXISTS iems CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE iems;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100),
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','sales','inventory','admin') DEFAULT 'customer',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(50) NOT NULL UNIQUE,
  name VARCHAR(200) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image_path VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX(name),
  INDEX(sku)
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  status ENUM('PENDING','PAID','PROCESSING','SHIPPED','CANCELLED') DEFAULT 'PENDING',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  quantity INT NOT NULL
);

CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  provider VARCHAR(100),
  provider_ref VARCHAR(200),
  status ENUM('INIT','SUCCESS','FAILED') DEFAULT 'INIT',
  amount DECIMAL(10,2),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS inventory_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  change_qty INT NOT NULL,
  reason VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Sample users (password hash is placeholder; register users to set real passwords)
INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES
('Admin','User','admin@example.com','$2y$10$KbQiQ1Yf1nJwZ6FvQq7QX..q0G1v1s3yZf0nJzZ1a2b3c4d5e6f7G','admin'),
('Jane','Customer','jane.customer@example.com','$2y$10$KbQiQ1Yf1nJwZ6FvQq7QX..q0G1v1s3yZf0nJzZ1a2b3c4d5e6f7G','customer');

INSERT INTO products (sku, name, description, price, stock, image_path) VALUES ('E001', 'Wireless Bluetooth Earbuds', 'Noise-cancelling earbuds with charging case and long battery life.', 799.99, 25, '/iems_project/uploads/earbuds.jpg');
INSERT INTO products (sku, name, description, price, stock, image_path) VALUES ('E002', 'Smart Fitness Watch', 'Tracks steps, heart rate, sleep, with customizable watch faces.', 1299.00, 18, '/iems_project/uploads/smartwatch.jpg');
INSERT INTO products (sku, name, description, price, stock, image_path) VALUES ('E003', '65W Fast Charger', 'Universal Type-C fast charger supporting PD & QC fast protocols.', 399.00, 40, '/iems_project/uploads/charger.jpg');
INSERT INTO products (sku, name, description, price, stock, image_path) VALUES ('E004', 'Portable Power Bank 20000mAh', 'High-capacity fast-charging power bank with dual outputs.', 699.00, 30, '/iems_project/uploads/powerbank.jpg');
INSERT INTO products (sku, name, description, price, stock, image_path) VALUES ('E005', 'Wireless Keyboard & Mouse Combo', 'Ergonomic wireless keyboard and mouse with long battery life.', 999.00, 15, '/iems_project/uploads/keyboardmouse.jpg');
INSERT INTO products (sku, name, description, price, stock, image_path) VALUES ('E006', 'HD Webcam 1080p', 'Plug & play webcam with built-in microphone and low-light correction.', 899.99, 20, '/iems_project/uploads/webcam.jpg');
INSERT INTO products (sku, name, description, price, stock, image_path) VALUES ('E007', 'USB-C Hub 7-in-1', 'Multiport adapter with HDMI, SD, USB3.0 and PD pass-through.', 549.50, 35, '/iems_project/uploads/hub.jpg');
INSERT INTO products (sku, name, description, price, stock, image_path) VALUES ('E008', 'Bluetooth Speaker Mini', 'Portable waterproof speaker with deep bass and 12-hour playtime.', 459.99, 22, '/iems_project/uploads/speaker.jpg');
INSERT INTO products (sku, name, description, price, stock, image_path) VALUES ('E009', 'Smart Home LED Bulb', 'Wi-Fi color bulb controllable via app and voice assistants.', 299.00, 45, '/iems_project/uploads/ledbulb.jpg');
INSERT INTO products (sku, name, description, price, stock, image_path) VALUES ('E010', 'Wireless Charging Pad', 'Qi-certified fast charging pad with anti-slip surface.', 349.00, 27, '/iems_project/uploads/chargingpad.jpg');
