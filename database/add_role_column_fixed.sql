-- Add role column to users table
-- Run this SQL to update existing database
-- For systems with socket authentication, use: sudo mysql < this_file.sql

USE overlord_store;

-- Add role column (MySQL doesn't support IF NOT EXISTS for ALTER TABLE, so we check first)
SET @dbname = DATABASE();
SET @tablename = "users";
SET @columnname = "role";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 'Column already exists.'",
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN ", @columnname, " ENUM('buyer', 'seller') DEFAULT 'buyer' AFTER password")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add index for role (if it doesn't exist)
CREATE INDEX IF NOT EXISTS idx_role ON users(role);

-- Update existing users to be buyers by default (if any exist)
UPDATE users SET role = 'buyer' WHERE role IS NULL OR role = '';

-- Add seller_id to products table
SET @tablename = "products";
SET @columnname = "seller_id";
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (column_name = @columnname)
  ) > 0,
  "SELECT 'Column already exists.'",
  CONCAT("ALTER TABLE ", @tablename, " ADD COLUMN ", @columnname, " INT NULL AFTER id")
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add foreign key (drop first if exists to avoid errors)
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
    WHERE
      (table_name = @tablename)
      AND (table_schema = @dbname)
      AND (constraint_name = 'products_ibfk_1')
  ) > 0,
  "SELECT 'Foreign key already exists.'",
  "ALTER TABLE products ADD FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE SET NULL"
));
PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Add index for seller_id
CREATE INDEX IF NOT EXISTS idx_seller_id ON products(seller_id);

SELECT 'Migration completed successfully!' AS status;

