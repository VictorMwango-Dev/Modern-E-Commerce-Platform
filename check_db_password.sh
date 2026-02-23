#!/bin/bash
# Check Database Password Configuration

echo "=== Database Password Check ==="
echo ""

# Check config file
echo "1. Checking config.php..."
if [ -f "api/config.php" ]; then
    DB_USER=$(grep "define('DB_USER'" api/config.php | cut -d"'" -f4 2>/dev/null)
    DB_PASS=$(grep "define('DB_PASS'" api/config.php | cut -d"'" -f4 2>/dev/null)
    
    echo "   Database User: $DB_USER"
    if [ -z "$DB_PASS" ] || [ "$DB_PASS" == "" ]; then
        echo "   Database Password: (empty/not set)"
    else
        echo "   Database Password: (set - hidden for security)"
        echo "   Password length: ${#DB_PASS} characters"
    fi
else
    echo "   Config file not found"
fi

echo ""
echo "2. Checking MySQL root user authentication method..."

# Try to check MySQL user authentication
if command -v mysql &> /dev/null; then
    # Check if socket auth works (no password)
    if sudo mysql -e "SELECT 1;" 2>/dev/null; then
        echo "   ✓ Root uses socket authentication (no password needed)"
        echo "   Use: sudo mysql"
    else
        echo "   ✗ Socket authentication failed"
    fi
    
    # Check if password auth works
    if mysql -u root -p'wrongpassword' -e "SELECT 1;" 2>&1 | grep -q "Access denied"; then
        echo "   ✓ Root has password authentication enabled"
        echo "   Use: mysql -u root -p"
    fi
else
    echo "   MySQL client not found"
fi

echo ""
echo "3. Testing database connection..."

# Test with config credentials
if [ ! -z "$DB_USER" ] && [ ! -z "$DB_PASS" ]; then
    if mysql -u "$DB_USER" -p"$DB_PASS" -e "SELECT 1;" overlord_store 2>/dev/null; then
        echo "   ✓ Connection successful with config credentials"
    else
        echo "   ✗ Connection failed with config credentials"
    fi
fi

# Test with sudo (socket auth)
if sudo mysql -e "USE overlord_store; SELECT 1;" 2>/dev/null; then
    echo "   ✓ Connection successful with sudo (socket auth)"
fi

echo ""
echo "=== Summary ==="
echo "To access database:"
echo "  - If socket auth works: sudo mysql overlord_store"
echo "  - If password auth: mysql -u root -p"
echo "  - With config user: mysql -u $DB_USER -p"

