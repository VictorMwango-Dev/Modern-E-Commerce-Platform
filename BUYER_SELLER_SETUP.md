# Buyer/Seller Role System

## Overview

The website now supports two types of users:
- **Buyers**: Can browse and purchase products
- **Sellers**: Can upload and manage their own products

## Database Setup

### Update Existing Database

If you already have a database, run this SQL to add the role column:

```bash
mysql -u root -p overlord_store < database/add_role_column.sql
```

Or manually:
```sql
USE overlord_store;
ALTER TABLE users ADD COLUMN role ENUM('buyer', 'seller') DEFAULT 'buyer' AFTER password;
ALTER TABLE products ADD COLUMN seller_id INT NULL AFTER id;
ALTER TABLE products ADD FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE SET NULL;
```

### New Database Setup

If creating a fresh database, the schema already includes roles:
```bash
mysql -u root -p < database/schema.sql
```

## How It Works

### Registration

1. **Buyers**: Select "Buy Products" during signup
   - Can browse the store
   - Can add items to cart
   - Can checkout and place orders
   - See "Seller Dashboard" button in header (if they switch to seller)

2. **Sellers**: Select "Sell Products" during signup
   - Automatically redirected to seller dashboard after signup
   - Can add, edit, and delete products
   - Can view all their products
   - Can manage product details (name, price, category, stock, etc.)

### Login

- **Buyers**: Stay on the main shopping page (`index.html`)
- **Sellers**: Automatically redirected to seller dashboard (`seller.html`)

### Seller Dashboard Features

- **Add Products**: Click "+ Add New Product" button
- **Edit Products**: Click "Edit" on any product card
- **Delete Products**: Click "Delete" on any product card (with confirmation)
- **View Store**: Link to see the public storefront
- **Logout**: Returns to main page

## API Endpoints

### Seller Endpoints

- `GET /api/seller?action=products&seller_id={id}` - Get all seller's products
- `GET /api/seller?id={id}&seller_id={id}` - Get single product
- `POST /api/seller?action=create&seller_id={id}` - Create new product
- `PUT /api/seller?id={id}&seller_id={id}` - Update product
- `DELETE /api/seller?id={id}&seller_id={id}` - Delete product

### Product Fields

- **name** (required): Product name
- **category** (required): hoodies, tshirts, jackets, or accessories
- **price** (required): Product price (decimal)
- **emoji** (optional): Emoji icon
- **badge** (optional): NEW or HOT
- **description** (optional): Product description
- **stock** (required): Available quantity

## Testing

### Create a Seller Account

1. Go to the website
2. Click the user icon
3. Click "Sign Up" tab
4. Fill in details
5. Select "Sell Products" from dropdown
6. Submit

You'll be redirected to the seller dashboard where you can add products.

### Create a Buyer Account

1. Go to the website
2. Click the user icon
3. Click "Sign Up" tab
4. Fill in details
5. Select "Buy Products" from dropdown
6. Submit

You'll stay on the main page and can start shopping.

## Security Notes

- Sellers can only manage their own products
- Buyers cannot access seller dashboard
- Product ownership is tracked via `seller_id` in database
- All API endpoints verify seller ownership before allowing modifications

## Files Modified/Created

- `database/schema.sql` - Added role column and seller_id
- `database/add_role_column.sql` - Migration script for existing databases
- `api/auth.php` - Updated to handle roles
- `api/seller.php` - New seller product management API
- `api/index.php` - Added seller endpoint routing
- `index.html` - Added role selection, redirect logic, seller dashboard link
- `seller.html` - New seller dashboard page

