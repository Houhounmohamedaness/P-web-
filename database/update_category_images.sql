USE ecommerce_db;

-- Add image column to categories if it doesn't exist (assuming it might not)
-- Note: MySQL 8.0 support "IF NOT EXISTS" in ALTER TABLE, but for broader compatibility typically we just run it. 
-- If you run this multiple times it might error on the add column part if it exists, which is fine for this context.
ALTER TABLE categories ADD COLUMN image VARCHAR(255);

-- Update Categories with Images
UPDATE categories SET image = 'https://images.unsplash.com/photo-1498049860654-af1a5c5668ba?w=500&q=80' WHERE name = 'Electronics';
UPDATE categories SET image = 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=500&q=80' WHERE name = 'Clothing';
UPDATE categories SET image = 'https://images.unsplash.com/photo-1524985069026-a77e77d38463?w=500&q=80' WHERE name = 'Books';
