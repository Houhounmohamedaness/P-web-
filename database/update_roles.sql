USE ecommerce_db;

-- Add role column with default 'customer'
ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'customer';

-- Create a default admin user 'admin' with password 'admin123'
INSERT INTO users (username, password_hash, role) VALUES ('admin', '$2y$10$x3PNCASaQioF1Xoyx7eIOOYmVB.R7to9ubE/TiLB0mGwtDa26xJky', 'admin');
