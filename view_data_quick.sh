#!/bin/bash
# Quick Data Viewer

echo "=== Database Summary ==="
sudo mysql overlord_store -e "
SELECT 
    'Users' AS table_name, COUNT(*) AS count FROM users
UNION ALL
SELECT 'Products', COUNT(*) FROM products
UNION ALL
SELECT 'Orders', COUNT(*) FROM orders
UNION ALL
SELECT 'Order Items', COUNT(*) FROM order_items;
"

echo ""
echo "=== Recent Users ==="
sudo mysql overlord_store -e "SELECT id, name, email, role FROM users ORDER BY id DESC LIMIT 5;"

echo ""
echo "=== Recent Products ==="
sudo mysql overlord_store -e "SELECT id, name, category, price FROM products ORDER BY id DESC LIMIT 5;"

echo ""
echo "=== Recent Orders ==="
sudo mysql overlord_store -e "SELECT id, email, total, status, created_at FROM orders ORDER BY id DESC LIMIT 5;"
