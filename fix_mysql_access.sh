#!/bin/bash
# Fix MySQL Root Access Issue
# This script helps resolve ERROR 1698 (socket authentication)

echo "=== Fixing MySQL Root Access ==="
echo ""

# Method 1: Try sudo mysql (socket authentication)
echo "Method 1: Using sudo mysql (socket authentication)..."
if sudo mysql -e "SELECT 1;" 2>/dev/null; then
    echo "✓ Socket authentication works!"
    echo ""
    echo "To access MySQL, use:"
    echo "  sudo mysql"
    echo ""
    echo "To run SQL files, use:"
    echo "  sudo mysql overlord_store < database/add_role_simple.sql"
    exit 0
fi

# Method 2: Try to enable password authentication for root
echo "Method 2: Attempting to enable password authentication..."
echo ""
echo "Run this command to set a password for root:"
echo "  sudo mysql"
echo ""
echo "Then in MySQL, run:"
echo "  ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password BY '12747alumina';"
echo "  FLUSH PRIVILEGES;"
echo "  EXIT;"
echo ""
echo "After that, you can use: mysql -u root -p"

