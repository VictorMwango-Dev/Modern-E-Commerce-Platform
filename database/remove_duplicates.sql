-- Remove Duplicates from Database
-- Run with: sudo mysql overlord_store < database/remove_duplicates.sql

USE overlord_store;

-- ============================================
-- 1. REMOVE DUPLICATE USERS (by email)
-- ============================================
-- Keep the oldest user record, delete newer duplicates

-- First, see what duplicates exist
SELECT email, COUNT(*) as count 
FROM users 
GROUP BY email 
HAVING count > 1;

-- Remove duplicates, keeping the one with the lowest ID (oldest)
DELETE u1 FROM users u1
INNER JOIN users u2 
WHERE u1.id > u2.id 
AND u1.email = u2.email;

-- ============================================
-- 2. REMOVE DUPLICATE PRODUCTS (by name and seller)
-- ============================================
-- Keep the oldest product, delete newer duplicates

-- First, see what duplicates exist
SELECT name, seller_id, COUNT(*) as count 
FROM products 
GROUP BY name, seller_id 
HAVING count > 1;

-- Remove duplicates, keeping the one with the lowest ID (oldest)
DELETE p1 FROM products p1
INNER JOIN products p2 
WHERE p1.id > p2.id 
AND p1.name = p2.name 
AND (p1.seller_id = p2.seller_id OR (p1.seller_id IS NULL AND p2.seller_id IS NULL));

-- ============================================
-- 3. REMOVE DUPLICATE ORDER ITEMS
-- ============================================
-- Remove duplicate items in the same order

-- First, see what duplicates exist
SELECT order_id, product_id, COUNT(*) as count 
FROM order_items 
GROUP BY order_id, product_id 
HAVING count > 1;

-- Remove duplicates, keeping the one with the lowest ID
DELETE oi1 FROM order_items oi1
INNER JOIN order_items oi2 
WHERE oi1.id > oi2.id 
AND oi1.order_id = oi2.order_id 
AND oi1.product_id = oi2.product_id;

-- ============================================
-- 4. REMOVE DUPLICATE ORDERS (by email and total on same date)
-- ============================================
-- This is more conservative - only remove exact duplicates

-- First, see what duplicates exist
SELECT email, total, DATE(created_at) as order_date, COUNT(*) as count 
FROM orders 
GROUP BY email, total, DATE(created_at) 
HAVING count > 1;

-- Remove duplicates, keeping the one with the lowest ID
DELETE o1 FROM orders o1
INNER JOIN orders o2 
WHERE o1.id > o2.id 
AND o1.email = o2.email 
AND o1.total = o2.total 
AND DATE(o1.created_at) = DATE(o2.created_at);

-- ============================================
-- 5. SUMMARY REPORT
-- ============================================
SELECT 'Duplicates removed successfully!' AS status;
SELECT 'Remaining records:' AS info;
SELECT 'Users:' AS table_name, COUNT(*) AS count FROM users
UNION ALL
SELECT 'Products:', COUNT(*) FROM products
UNION ALL
SELECT 'Orders:', COUNT(*) FROM orders
UNION ALL
SELECT 'Order Items:', COUNT(*) FROM order_items;

