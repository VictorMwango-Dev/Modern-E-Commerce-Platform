# THEOVERLORD E-commerce Website

A modern e-commerce website with PHP/MySQL backend and a sleek frontend interface.

## Features

- 🛍️ Product catalog with category filtering
- 👤 User authentication (Login/Signup with email or Google)
- 🛒 Shopping cart functionality
- 💳 Order processing
- 📱 Responsive design
- 🔒 Secure password hashing

## Tech Stack

- **Frontend**: HTML, CSS, JavaScript
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB 10.3+
- **Server**: Apache with mod_rewrite (or PHP built-in server)

## Installation & Setup

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher (or MariaDB 10.3+)
- Apache web server with mod_rewrite (optional, can use PHP built-in server)
- Composer (optional, not required for basic setup)

### Step 1: Start MySQL/MariaDB

**First, ensure MySQL/MariaDB is running:**

```bash
# Check status
sudo systemctl status mariadb
# OR
sudo systemctl status mysql

# If not running, start it
sudo systemctl start mariadb
# OR
sudo systemctl start mysql

# Enable it to start on boot (optional)
sudo systemctl enable mariadb
```

### Step 2: Database Setup

**Option A: Using the setup script (Recommended)**

```bash
./setup_database.sh
```

**Option B: Manual setup**

1. Import the database schema:
   ```bash
   mysql -u root -p < database/schema.sql
   ```

   Or manually:
   ```bash
   mysql -u root -p
   ```
   Then in MySQL:
   ```sql
   source database/schema.sql;
   ```

### Step 3: Configure Database Connection

1. Open `api/config.php` and update the database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'overlord_store');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   ```

### Step 4: Web Server Setup

#### Option A: Using PHP Built-in Server (Development)

1. Navigate to the project directory:
   ```bash
   cd /home/overlord55/website
   ```

2. Start the PHP development server:
   ```bash
   php -S localhost:8080
   ```

3. Access the website at: `http://localhost:8080`

#### Option B: Using Apache (Production)

1. Point your Apache document root to the project directory

2. Enable mod_rewrite:
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

3. Ensure `.htaccess` files are enabled in Apache configuration

4. Access the website through your configured domain/port

### Step 5: Set Permissions (Linux/Mac)

```bash
chmod 755 api/
chmod 644 api/*.php
```

## API Endpoints

### Authentication
- `POST /api/auth?action=register` - Register new user
- `POST /api/auth?action=login` - Login user
- `POST /api/auth?action=google` - Google authentication
- `GET /api/auth?action=check&user_id={id}` - Check session

### Products
- `GET /api/products` - Get all products
- `GET /api/products?category={category}` - Get products by category

### Orders
- `POST /api/orders` - Create new order
- `GET /api/orders?id={id}` - Get order by ID
- `GET /api/orders?action=user&user_id={id}` - Get user orders

## Project Structure

```
website/
├── api/                    # Backend API
│   ├── config.php         # Database configuration
│   ├── auth.php           # Authentication endpoints
│   ├── products.php       # Products endpoints
│   ├── orders.php         # Orders endpoints
│   └── index.php          # API router
├── database/
│   └── schema.sql         # Database schema
├── index.html             # Frontend application
├── .htaccess              # Apache rewrite rules
└── README.md              # This file
```

## Google Sign-In Setup (Optional)

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing
3. Enable Google+ API
4. Go to **Credentials** → Create **OAuth 2.0 Client ID**
5. Set authorized JavaScript origins:
   - `http://localhost:8080` (for development)
   - Your production domain
6. Copy the Client ID
7. Update `index.html` line ~1615:
   ```javascript
   const GOOGLE_CLIENT_ID = 'your-actual-client-id-here';
   ```

## Troubleshooting

### MySQL Connection Error: "Can't connect to local server through socket"

**Error:** `ERROR 2002 (HY000): Can't connect to local server through socket '/run/mysqld/mysqld.sock' (2)`

**Solution:** MySQL/MariaDB is not running. Start it with:

```bash
# For MariaDB (most common on newer systems)
sudo systemctl start mariadb

# OR for MySQL
sudo systemctl start mysql

# Verify it's running
sudo systemctl status mariadb
```

### Database Connection Issues

- Verify MySQL/MariaDB is running: `sudo systemctl status mariadb` or `sudo systemctl status mysql`
- Check database credentials in `api/config.php`
- Ensure database exists: `mysql -u root -p -e "SHOW DATABASES;"`
- Test connection: `mysql -u root -p -e "USE overlord_store; SHOW TABLES;"`

### API Not Working

- Check PHP error logs: `tail -f /var/log/apache2/error.log` (Apache) or check PHP output
- Verify `.htaccess` is being read (if using Apache)
- Test API directly: `curl http://localhost:8080/api/products`

### CORS Issues

- Update `ALLOWED_ORIGINS` in `api/config.php` with your frontend URL
- Check browser console for specific CORS errors

### Products Not Loading

- Verify database has products: `SELECT * FROM products;`
- Check browser console for JavaScript errors
- Verify API endpoint is accessible

## Security Notes

⚠️ **For Production:**

1. Change `JWT_SECRET` in `api/config.php`
2. Use environment variables for sensitive data
3. Enable HTTPS
4. Update CORS settings to restrict origins
5. Add rate limiting
6. Implement proper session management
7. Sanitize all user inputs (already implemented with prepared statements)
8. Use environment-specific database credentials

## Development

The frontend is a single-page application that communicates with the PHP backend via REST API calls. All data is stored in MySQL database.

### Adding Products

Insert directly into database or create an admin interface:
```sql
INSERT INTO products (name, category, price, emoji, badge) 
VALUES ('Product Name', 'category', 99.99, '🎯', 'NEW');
```

## License

This is a demo project for educational purposes.

## Support

For issues or questions, please check:
- PHP error logs
- Browser console for frontend errors
- Database connection status
- API endpoint accessibility

