-- Add role column to users table
-- Run this SQL to update existing database

USE overlord_store;

-- Add role column if it doesn't exist
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS role ENUM('buyer', 'seller') DEFAULT 'buyer' AFTER password;

-- Add index for role
CREATE INDEX IF NOT EXISTS idx_role ON users(role);

-- Update existing users to be buyers by default (if any exist)
UPDATE users SET role = 'buyer' WHERE role IS NULL OR role = '';

-- Add seller_id to products table to track who created the product
ALTER TABLE products 
ADD COLUMN IF NOT EXISTS seller_id INT NULL AFTER id,
ADD FOREIGN KEY IF NOT EXISTS (seller_id) REFERENCES users(id) ON DELETE SET NULL,
ADD INDEX IF NOT EXISTS idx_seller_id (seller_id);

