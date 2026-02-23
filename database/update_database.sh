#!/bin/bash
# Database Update Script - Handles socket authentication issue

echo "=== Updating Database Schema ==="
echo ""

# Check if database exists
if ! mysql -u root -e "USE overlord_store;" 2>/dev/null; then
    echo "⚠ Database 'overlord_store' does not exist."
    echo "Please create it first by running: mysql -u root < database/schema.sql"
    exit 1
fi

echo "Attempting to update database..."
echo ""

# Try with sudo (for socket authentication)
if sudo mysql overlord_store < database/add_role_column_fixed.sql 2>/dev/null; then
    echo "✓ Database updated successfully using sudo!"
    exit 0
fi

# Try without sudo (for password authentication)
if mysql -u root -p overlord_store < database/add_role_column_fixed.sql 2>/dev/null; then
    echo "✓ Database updated successfully!"
    exit 0
fi

# Try with the database user from config
DB_USER=$(grep "define('DB_USER'" api/config.php | cut -d"'" -f4)
DB_PASS=$(grep "define('DB_PASS'" api/config.php | cut -d"'" -f4)

if [ ! -z "$DB_USER" ] && [ "$DB_USER" != "root" ]; then
    echo "Trying with database user from config..."
    if mysql -u "$DB_USER" -p"$DB_PASS" overlord_store < database/add_role_column_fixed.sql 2>/dev/null; then
        echo "✓ Database updated successfully using config user!"
        exit 0
    fi
fi

echo "✗ Failed to update database."
echo ""
echo "Please try one of these methods manually:"
echo ""
echo "Method 1 (Socket auth - most common):"
echo "  sudo mysql overlord_store < database/add_role_column_fixed.sql"
echo ""
echo "Method 2 (Password auth):"
echo "  mysql -u root -p overlord_store < database/add_role_column_fixed.sql"
echo ""
echo "Method 3 (Interactive):"
echo "  sudo mysql"
echo "  USE overlord_store;"
echo "  (then copy/paste SQL from add_role_column_fixed.sql)"
exit 1

