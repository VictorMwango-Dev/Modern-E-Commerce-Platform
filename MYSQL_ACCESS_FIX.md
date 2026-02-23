# Fix MySQL Root Access Error (ERROR 1698)

## The Problem

When you run `mysql -u root -p`, you get:
```
ERROR 1698 (28000): Access denied for user 'root'@'localhost'
```

This happens because MySQL root user uses **socket authentication** (no password needed, but requires sudo).

## ✅ Solution: Use sudo mysql

Instead of `mysql -u root -p`, use:

```bash
sudo mysql
```

**No password needed!** This works because root uses socket authentication.

## Quick Commands

### Access MySQL
```bash
sudo mysql
```

### Access specific database
```bash
sudo mysql overlord_store
```

### Run SQL file
```bash
sudo mysql overlord_store < database/add_role_simple.sql
```

### Run SQL command directly
```bash
sudo mysql overlord_store -e "SHOW TABLES;"
```

## Update Your Database Schema

To add the role columns, run:

```bash
sudo mysql overlord_store < database/add_role_simple.sql
```

Or interactively:

```bash
sudo mysql overlord_store
```

Then paste:
```sql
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

## Alternative: Enable Password Authentication (Optional)

If you prefer password authentication:

```bash
sudo mysql
```

Then in MySQL:
```sql
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY 'your_new_password';
FLUSH PRIVILEGES;
EXIT;
```

After this, you can use `mysql -u root -p` with your password.

## Verify It Works

Test the connection:
```bash
sudo mysql -e "SELECT 'MySQL is working!' AS status;"
```

Check your database:
```bash
sudo mysql overlord_store -e "SHOW TABLES;"
```

## Summary

**Just use `sudo mysql` instead of `mysql -u root -p`** - that's the fix! 🎯

