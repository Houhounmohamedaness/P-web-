USE ecommerce_db;

-- Update Users Table (Previous Step)
ALTER TABLE users ADD COLUMN first_name VARCHAR(50) AFTER password_hash;
ALTER TABLE users ADD COLUMN last_name VARCHAR(50) AFTER first_name;
ALTER TABLE users ADD COLUMN email VARCHAR(100) AFTER last_name;

-- Update Products Table (New Step)
ALTER TABLE products ADD COLUMN stock INT DEFAULT 10;
ALTER TABLE products ADD COLUMN specifications TEXT;
