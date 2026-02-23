# How to Login to MySQL/MariaDB Database

## Quick Login

```bash
mysql -u root -p
```

Enter your MySQL root password when prompted.

## Alternative Login Methods

### 1. Login as root (most common)
```bash
mysql -u root -p
```

### 2. Login as specific user
```bash
mysql -u username -p
```

### 3. Login without password (if configured)
```bash
mysql -u root
```

### 4. Login and select database directly
```bash
mysql -u root -p overlord_store
```

## Common Commands After Login

```sql
-- Show all databases
SHOW DATABASES;

-- Use the overlord_store database
USE overlord_store;

-- Show all tables
SHOW TABLES;

-- View users table
SELECT * FROM users;

-- View products table
SELECT * FROM products;

-- View orders table
SELECT * FROM orders;

-- Exit MySQL
EXIT;
```

## Troubleshooting

### If you forgot the root password:
```bash
sudo mysql -u root
# Then change password:
ALTER USER 'root'@'localhost' IDENTIFIED BY 'new_password';
FLUSH PRIVILEGES;
```

### If MySQL won't start:
```bash
sudo systemctl start mariadb
# OR
sudo systemctl start mysql
```

