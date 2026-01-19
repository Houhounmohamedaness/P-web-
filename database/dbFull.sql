-- 1. Setup Database
CREATE DATABASE IF NOT EXISTS ecommerce_db;
USE ecommerce_db;

-- 2. Create Users Table (Full Structure)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    email VARCHAR(100),
    role VARCHAR(20) DEFAULT 'customer'
);

-- 3. Create Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    image VARCHAR(255)
);

-- 4. Create Products Table (Full Structure with Stock & Specs)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255),
    category_id INT,
    stock INT DEFAULT 10,
    specifications TEXT,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- 5. Create Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    zip VARCHAR(20) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- 6. Create Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- 7. Insert Initial Data: Admin User
-- Password is 'admin123' hashed
INSERT INTO users (username, password_hash, role, first_name, last_name, email) 
VALUES ('admin', '$2y$10$x3PNCASaQioF1Xoyx7eIOOYmVB.R7to9ubE/TiLB0mGwtDa26xJky', 'admin', 'System', 'Admin', 'admin@example.com');

-- 8. Insert Initial Data: Categories
INSERT INTO categories (name, image) VALUES 
('Electronics', 'https://images.unsplash.com/photo-1498049860654-af1a5c5668ba?w=500&q=80'), 
('Clothing', 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=500&q=80'), 
('Books', 'https://images.unsplash.com/photo-1524985069026-a77e77d38463?w=500&q=80');

-- 9. Insert Initial Data: Products
INSERT INTO products (name, description, price, image, category_id, stock, specifications) VALUES 
('Smartphone', 'Latest model smartphone with high-res camera.', 699.99, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&q=80', 1, 15, 'Screen: 6.5 inch\nBattery: 4000mAh\nStorage: 128GB'),
('Laptop', 'High performance laptop for gaming and work.', 1200.50, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&q=80', 1, 8, 'Processor: Intel i7\nRAM: 16GB\nSSD: 512GB'),
('Headphones', 'Noise cancelling headphones for immersive sound.', 199.99, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&q=80', 1, 25, 'Type: Over-ear\nConnection: Bluetooth 5.0\nBattery: 30 hours'),
('T-Shirt', 'Comfortable cotton t-shirt.', 19.99, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&q=80', 2, 50, 'Material: 100% Cotton\nSize: S, M, L, XL'),
('Jeans', 'Classic denim jeans.', 49.99, 'https://images.unsplash.com/photo-1542272454315-4c01d7abdf4a?w=400&q=80', 2, 30, 'Material: Denim\nFit: Slim'),
('Jacket', 'Warm winter jacket.', 89.99, 'https://images.unsplash.com/photo-1551028919-ac66e62469d2?w=400&q=80', 2, 10, 'Material: Polyester\nWaterproof: Yes'),
('Novel', 'Best selling fiction novel.', 14.99, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400&q=80', 3, 100, 'Pages: 350\nAuthor: John Doe'),
('Textbook', 'Educational textbook for students.', 59.99, 'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?w=400&q=80', 3, 20, 'Subject: Science\nEdition: 2nd');