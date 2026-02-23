# Remove Duplicates from Database

## Quick Commands

### 1. Check for Duplicates (Safe - Read Only)
```bash
sudo mysql overlord_store < database/check_duplicates.sql
```

This shows you what duplicates exist without making any changes.

### 2. Remove Duplicates
```bash
sudo mysql overlord_store < database/remove_duplicates.sql
```

This removes duplicates from all tables.

## What Gets Removed

### Users Table
- **Duplicate emails**: Keeps the oldest user (lowest ID), deletes newer ones
- **Why**: Each email should be unique

### Products Table
- **Duplicate products**: Same name + same seller = duplicate
- **Keeps**: Oldest product (lowest ID)
- **Why**: Same seller shouldn't have duplicate product names

### Order Items Table
- **Duplicate items**: Same order + same product = duplicate
- **Keeps**: Oldest item (lowest ID)
- **Why**: An order shouldn't have the same product listed twice

### Orders Table
- **Duplicate orders**: Same email + same total + same date = duplicate
- **Keeps**: Oldest order (lowest ID)
- **Why**: Prevents accidental duplicate orders

## Manual SQL Commands

### Check Duplicates Manually

```bash
sudo mysql overlord_store
```

Then run:
```sql
-- Check duplicate users
SELECT email, COUNT(*) as count 
FROM users 
GROUP BY email 
HAVING count > 1;

-- Check duplicate products
SELECT name, seller_id, COUNT(*) as count 
FROM products 
GROUP BY name, seller_id 
HAVING count > 1;
```

### Remove Specific Duplicates

```sql
-- Remove duplicate users (keep oldest)
DELETE u1 FROM users u1
INNER JOIN users u2 
WHERE u1.id > u2.id 
AND u1.email = u2.email;

-- Remove duplicate products (keep oldest)
DELETE p1 FROM products p1
INNER JOIN products p2 
WHERE p1.id > p2.id 
AND p1.name = p2.name 
AND (p1.seller_id = p2.seller_id OR (p1.seller_id IS NULL AND p2.seller_id IS NULL));
```

## Safety Notes

⚠️ **Before removing duplicates:**
1. **Backup your database first:**
   ```bash
   sudo mysqldump overlord_store > backup_$(date +%Y%m%d).sql
   ```

2. **Check what will be deleted:**
   ```bash
   sudo mysql overlord_store < database/check_duplicates.sql
   ```

3. **Then remove:**
   ```bash
   sudo mysql overlord_store < database/remove_duplicates.sql
   ```

## Backup Command

Always backup before removing duplicates:
```bash
sudo mysqldump overlord_store > database_backup_$(date +%Y%m%d_%H%M%S).sql
```

## Restore from Backup

If something goes wrong:
```bash
sudo mysql overlord_store < database_backup_YYYYMMDD_HHMMSS.sql
```

