-- Simple migration script - Add role column and seller_id
-- This version works with both socket and password authentication

USE overlord_store;

-- Add role column to users table
ALTER TABLE users 
ADD COLUMN role ENUM('buyer', 'seller') DEFAULT 'buyer' AFTER password;

-- Add index for role
CREATE INDEX idx_role ON users(role);

-- Update existing users to be buyers by default
UPDATE users SET role = 'buyer' WHERE role IS NULL OR role = '';

-- Add seller_id to products table
ALTER TABLE products 
ADD COLUMN seller_id INT NULL AFTER id;

-- Add foreign key
ALTER TABLE products 
ADD FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE SET NULL;

-- Add index for seller_id
CREATE INDEX idx_seller_id ON products(seller_id);

SELECT 'Migration completed!' AS status;

