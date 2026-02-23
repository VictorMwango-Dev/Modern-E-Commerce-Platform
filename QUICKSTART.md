# Quick Start Guide

## Fix: MySQL Connection Error

If you see this error:
```
ERROR 2002 (HY000): Can't connect to local server through socket
```

**Solution:** Start MySQL/MariaDB first:

```bash
# Start MariaDB (Kali/Debian)
sudo systemctl start mariadb

# Verify it's running
sudo systemctl status mariadb
```

Then continue with database setup:

```bash
# Import database schema
mysql -u root -p < database/schema.sql
```

## Complete Setup in 3 Steps

### 1. Start MySQL/MariaDB
```bash
sudo systemctl start mariadb
```

### 2. Import Database
```bash
mysql -u root -p < database/schema.sql
```

### 3. Update Config & Start Server
```bash
# Edit api/config.php with your database password
nano api/config.php

# Start PHP server
php -S localhost:8080
```

Visit: `http://localhost:8080`

## Alternative: Use Setup Script

```bash
./setup_database.sh
```

This script will:
- Check if MySQL is running
- Offer to start it if needed
- Import the database schema
- Guide you through the next steps

