# Fix MariaDB Root Password Syntax

## The Error

You got:
```
ERROR 1064 (42000): You have an error in your SQL syntax... near 'BY '12747alumina''
```

## The Fix

**MariaDB uses different syntax than MySQL!**

### ❌ Wrong (MySQL syntax):
```sql
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '12747alumina';
```

### ✅ Correct (MariaDB syntax):
```sql
ALTER USER 'root'@'localhost' IDENTIFIED BY '12747alumina';
```

## Quick Fix

Run this in your MySQL session:

```sql
ALTER USER 'root'@'localhost' IDENTIFIED BY '12747alumina';
FLUSH PRIVILEGES;
EXIT;
```

Or use the SQL file:
```bash
sudo mysql < database/set_root_password.sql
```

## After Setting Password

You can now access MySQL with:
```bash
mysql -u root -p
# Enter password: 12747alumina
```

## Alternative: Keep Socket Auth

If you prefer to keep using `sudo mysql` (no password), you don't need to change anything. Socket authentication is actually more secure for local access.

## Summary

**MariaDB syntax** (what you have):
- `ALTER USER 'root'@'localhost' IDENTIFIED BY 'password';`

**MySQL syntax** (different):
- `ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY 'password';`

Just remove the `WITH mysql_native_password` part! 🎯

