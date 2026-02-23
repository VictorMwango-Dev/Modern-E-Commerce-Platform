#!/bin/bash
# Database Setup Script for THEOVERLORD Website
# This script helps set up the MySQL/MariaDB database

echo "=== THEOVERLORD Database Setup ==="
echo ""

# Check if MySQL/MariaDB is running
if systemctl is-active --quiet mariadb || systemctl is-active --quiet mysql; then
    echo "✓ MySQL/MariaDB is already running"
else
    echo "⚠ MySQL/MariaDB is not running"
    echo ""
    echo "Please start MySQL/MariaDB with one of these commands:"
    echo "  sudo systemctl start mariadb"
    echo "  OR"
    echo "  sudo systemctl start mysql"
    echo ""
    read -p "Do you want to start it now? (y/n) " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        if sudo systemctl start mariadb 2>/dev/null || sudo systemctl start mysql 2>/dev/null; then
            echo "✓ MySQL/MariaDB started successfully"
        else
            echo "✗ Failed to start MySQL/MariaDB. Please run manually:"
            echo "  sudo systemctl start mariadb"
            exit 1
        fi
    else
        echo "Please start MySQL/MariaDB manually and run this script again."
        exit 1
    fi
fi

echo ""
echo "Importing database schema..."

# Check if database already exists
if mysql -u root -p -e "USE overlord_store;" 2>/dev/null; then
    echo "⚠ Database 'overlord_store' already exists"
    read -p "Do you want to drop and recreate it? (y/n) " -n 1 -r
    echo
    if [[ $REPLY =~ ^[Yy]$ ]]; then
        mysql -u root -p <<EOF
DROP DATABASE IF EXISTS overlord_store;
EOF
        echo "✓ Old database dropped"
    else
        echo "Keeping existing database. Import skipped."
        exit 0
    fi
fi

# Import schema
if mysql -u root -p < database/schema.sql; then
    echo "✓ Database schema imported successfully!"
    echo ""
    echo "Next steps:"
    echo "1. Update api/config.php with your database credentials"
    echo "2. Start the PHP server: php -S localhost:8080"
    echo "3. Visit http://localhost:8080 in your browser"
else
    echo "✗ Failed to import database schema"
    echo "Please check your MySQL root password and try again."
    exit 1
fi

