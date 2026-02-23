-- Check for Duplicates (Read-only - Safe to run)
-- Run with: sudo mysql overlord_store < database/check_duplicates.sql

USE overlord_store;

SELECT '=== Checking for Duplicates ===' AS info;
SELECT '';

-- Check duplicate users
SELECT 'DUPLICATE USERS (by email):' AS check_type;
SELECT email, COUNT(*) as count, GROUP_CONCAT(id ORDER BY id) as user_ids
FROM users 
GROUP BY email 
HAVING count > 1;

-- Check duplicate products
SELECT 'DUPLICATE PRODUCTS (by name and seller):' AS check_type;
SELECT name, seller_id, COUNT(*) as count, GROUP_CONCAT(id ORDER BY id) as product_ids
FROM products 
GROUP BY name, seller_id 
HAVING count > 1;

-- Check duplicate order items
SELECT 'DUPLICATE ORDER ITEMS (same order and product):' AS check_type;
SELECT order_id, product_id, COUNT(*) as count, GROUP_CONCAT(id ORDER BY id) as item_ids
FROM order_items 
GROUP BY order_id, product_id 
HAVING count > 1;

-- Check duplicate orders (same email, total, and date)
SELECT 'DUPLICATE ORDERS (same email, total, date):' AS check_type;
SELECT email, total, DATE(created_at) as order_date, COUNT(*) as count, GROUP_CONCAT(id ORDER BY id) as order_ids
FROM orders 
GROUP BY email, total, DATE(created_at) 
HAVING count > 1;

SELECT '';
SELECT '=== Summary ===' AS info;
SELECT 'If any duplicates are found above, run: sudo mysql overlord_store < database/remove_duplicates.sql' AS next_step;

