# Fix: MySQL Access Denied Error (ERROR 1698)

## The Problem

You're getting: `ERROR 1698 (28000): Access denied for user 'root'@'localhost'`

This happens because MySQL/MariaDB root user uses **socket authentication** instead of password authentication on newer systems.

## Solutions

### Solution 1: Use sudo (Recommended - Socket Auth)

If your system uses socket authentication, use `sudo` without `-p`:

```bash
sudo mysql overlord_store < database/add_role_simple.sql
```

### Solution 2: Use Your Database User (From Config)

Your config file shows you have a database user. Use that instead:

```bash
mysql -u overlord55 -p'12747alumina' overlord_store < database/add_role_simple.sql
```

Or interactively:
```bash
mysql -u overlord55 -p overlord_store
# Enter password: 12747alumina
# Then run: source database/add_role_simple.sql;
```

### Solution 3: Interactive MySQL Session

```bash
# Start MySQL
sudo mysql

# Or with password
mysql -u root -p
```

Then in MySQL:
```sql
USE overlord_store;

ALTER TABLE users 
ADD COLUMN role ENUM('buyer', 'seller') DEFAULT 'buyer' AFTER password;

CREATE INDEX idx_role ON users(role);

UPDATE users SET role = 'buyer' WHERE role IS NULL OR role = '';

ALTER TABLE products 
ADD COLUMN seller_id INT NULL AFTER id;

ALTER TABLE products 
ADD FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE SET NULL;

CREATE INDEX idx_seller_id ON products(seller_id);
```

### Solution 4: Use the Update Script

```bash
./database/update_database.sh
```

This script tries multiple methods automatically.

## Verify the Update

After running the migration, verify it worked:

```bash
mysql -u overlord55 -p'12747alumina' overlord_store -e "DESCRIBE users;"
```

You should see a `role` column in the output.

## Quick Command (Using Your Config User)

```bash
mysql -u overlord55 -p'12747alumina' overlord_store < database/add_role_simple.sql
```

This should work immediately with your current setup!

