# Quick Data Access Commands

## Fastest Way to View Data

### Quick Summary
```bash
./view_data_quick.sh
```

### View All Data (Formatted)
```bash
sudo mysql overlord_store < database/view_data.sql
```

## Most Common Commands

### 1. View All Users
```bash
sudo mysql overlord_store -e "SELECT * FROM users;"
```

### 2. View All Products
```bash
sudo mysql overlord_store -e "SELECT * FROM products;"
```

### 3. View All Orders
```bash
sudo mysql overlord_store -e "SELECT * FROM orders;"
```

### 4. Count Records
```bash
sudo mysql overlord_store -e "SELECT 
    (SELECT COUNT(*) FROM users) AS users,
    (SELECT COUNT(*) FROM products) AS products,
    (SELECT COUNT(*) FROM orders) AS orders;"
```

## Interactive Mode (Best for Exploring)

```bash
sudo mysql overlord_store
```

Then you can run queries like:
```sql
-- See all tables
SHOW TABLES;

-- View users
SELECT * FROM users;

-- View products
SELECT * FROM products;

-- View orders
SELECT * FROM orders;

-- Exit
EXIT;
```

## Search Specific Data

```bash
# Find user by email
sudo mysql overlord_store -e "SELECT * FROM users WHERE email='test@example.com';"

# Find products by category
sudo mysql overlord_store -e "SELECT * FROM products WHERE category='hoodies';"

# Find orders by user email
sudo mysql overlord_store -e "SELECT * FROM orders WHERE email='test@example.com';"
```

