# Check Database Password Status

## Current Configuration

Based on your `api/config.php`:

- **Database User**: `overlord55`
- **Database Password**: Set (12 characters)
- **Database Name**: `overlord_store`

## Password Status

### Root User
- **Authentication**: Password authentication enabled
- **Access Method**: `mysql -u root -p` (requires password)

### Config User (overlord55)
- **Password**: Configured in config.php
- **Status**: Connection test failed (user may not exist or password incorrect)

## How to Check/Verify Passwords

### 1. Check Root Password

```bash
# Try to access (will prompt for password)
mysql -u root -p

# If it works, root has a password
# If you get ERROR 1698, root uses socket auth (use sudo mysql instead)
```

### 2. Check Config User Password

```bash
# Test connection with config credentials
mysql -u overlord55 -p'12747alumina' overlord_store -e "SELECT 1;"
```

### 3. View All MySQL Users

```bash
sudo mysql -e "SELECT user, host, plugin FROM mysql.user;"
```

This shows:
- `auth_socket` = No password needed (use sudo)
- `mysql_native_password` = Password required
- `caching_sha2_password` = Password required (newer MySQL)

## Common Scenarios

### Scenario 1: Root Uses Socket Auth (No Password)
```bash
# Access without password
sudo mysql

# No password prompt needed
```

### Scenario 2: Root Has Password
```bash
# Access with password
mysql -u root -p
# Enter password when prompted
```

### Scenario 3: Config User Doesn't Exist
If the `overlord55` user doesn't exist, create it:

```bash
sudo mysql
```

Then:
```sql
CREATE USER 'overlord55'@'localhost' IDENTIFIED BY '12747alumina';
GRANT ALL PRIVILEGES ON overlord_store.* TO 'overlord55'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

## Quick Check Commands

### Run the check script
```bash
./check_db_password.sh
```

### Manual check
```bash
# Check root authentication method
sudo mysql -e "SELECT user, host, plugin FROM mysql.user WHERE user='root';"

# Check if config user exists
sudo mysql -e "SELECT user, host FROM mysql.user WHERE user='overlord55';"

# Test config user connection
mysql -u overlord55 -p'12747alumina' overlord_store -e "SELECT 1;"
```

## Summary

**Your database has passwords configured:**
- Root user: Password authentication (use `mysql -u root -p`)
- Config user: Password set in config.php (`12747alumina`)

**To access:**
- Root: `mysql -u root -p` (enter password)
- Config user: `mysql -u overlord55 -p'12747alumina' overlord_store`
- Or use sudo: `sudo mysql overlord_store` (if socket auth works)

