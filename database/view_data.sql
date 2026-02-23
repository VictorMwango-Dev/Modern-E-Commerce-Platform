-- View Database Data
-- Run with: sudo mysql overlord_store < database/view_data.sql

USE overlord_store;

SELECT '=== USERS ===' AS section;
SELECT id, name, email, role, provider, created_at FROM users ORDER BY id;
SELECT '';

SELECT '=== PRODUCTS ===' AS section;
SELECT id, seller_id, name, category, price, emoji, badge, stock FROM products ORDER BY id;
SELECT '';

SELECT '=== ORDERS ===' AS section;
SELECT id, user_id, email, full_name, total, status, created_at FROM orders ORDER BY id DESC LIMIT 20;
SELECT '';

SELECT '=== ORDER ITEMS ===' AS section;
SELECT oi.id, oi.order_id, oi.product_id, oi.product_name, oi.quantity, oi.price 
FROM order_items oi 
ORDER BY oi.order_id DESC 
LIMIT 50;
SELECT '';

SELECT '=== SUMMARY ===' AS section;
SELECT 
    'Total Users' AS metric, COUNT(*) AS count FROM users
UNION ALL
SELECT 'Total Products', COUNT(*) FROM products
UNION ALL
SELECT 'Total Orders', COUNT(*) FROM orders
UNION ALL
SELECT 'Total Order Items', COUNT(*) FROM order_items
UNION ALL
SELECT 'Buyers', COUNT(*) FROM users WHERE role = 'buyer'
UNION ALL
SELECT 'Sellers', COUNT(*) FROM users WHERE role = 'seller';

