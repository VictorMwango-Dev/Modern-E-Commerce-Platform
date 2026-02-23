# Access Database Data

## Quick Commands

### View All Data
```bash
sudo mysql overlord_store < database/view_data.sql
```

### Interactive MySQL Access
```bash
sudo mysql overlord_store
```

## Common Queries

### View Users
```bash
sudo mysql overlord_store -e "SELECT * FROM users;"
```

### View Products
```bash
sudo mysql overlord_store -e "SELECT * FROM products;"
```

### View Orders
```bash
sudo mysql overlord_store -e "SELECT * FROM orders ORDER BY created_at DESC LIMIT 10;"
```

### View Specific User
```bash
sudo mysql overlord_store -e "SELECT * FROM users WHERE email='user@example.com';"
```

### View Products by Seller
```bash
sudo mysql overlord_store -e "SELECT * FROM products WHERE seller_id=1;"
```

## Interactive Commands

### Start MySQL Session
```bash
sudo mysql overlord_store
```

### Then run SQL queries:

```sql
-- View all users
SELECT * FROM users;

-- View all products
SELECT * FROM products;

-- View recent orders
SELECT * FROM orders ORDER BY created_at DESC LIMIT 10;

-- Count records
SELECT 
    (SELECT COUNT(*) FROM users) AS total_users,
    (SELECT COUNT(*) FROM products) AS total_products,
    (SELECT COUNT(*) FROM orders) AS total_orders;

-- View users with their role
SELECT id, name, email, role, created_at FROM users;

-- View products with seller info
SELECT p.id, p.name, p.price, u.name AS seller_name 
FROM products p 
LEFT JOIN users u ON p.seller_id = u.id;

-- View orders with items
SELECT o.id, o.email, o.total, COUNT(oi.id) AS item_count
FROM orders o
LEFT JOIN order_items oi ON o.id = oi.order_id
GROUP BY o.id
ORDER BY o.created_at DESC;
```

## Export Data

### Export to CSV
```bash
sudo mysql overlord_store -e "SELECT * FROM users;" > users.csv
sudo mysql overlord_store -e "SELECT * FROM products;" > products.csv
```

### Export Full Database
```bash
sudo mysqldump overlord_store > database_export.sql
```

## Useful One-Liners

```bash
# Count users
sudo mysql overlord_store -e "SELECT COUNT(*) FROM users;"

# Count products
sudo mysql overlord_store -e "SELECT COUNT(*) FROM products;"

# List all table names
sudo mysql overlord_store -e "SHOW TABLES;"

# Describe table structure
sudo mysql overlord_store -e "DESCRIBE users;"
sudo mysql overlord_store -e "DESCRIBE products;"

# View table structure
sudo mysql overlord_store -e "SHOW CREATE TABLE users;"
```

## Search Data

```bash
# Find user by email
sudo mysql overlord_store -e "SELECT * FROM users WHERE email LIKE '%example%';"

# Find products by name
sudo mysql overlord_store -e "SELECT * FROM products WHERE name LIKE '%hoodie%';"

# Find orders by email
sudo mysql overlord_store -e "SELECT * FROM orders WHERE email='user@example.com';"
```

