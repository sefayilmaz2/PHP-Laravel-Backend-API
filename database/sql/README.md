# SQL Import Files

This folder contains SQL files for database setup and default data.

## Files

### 01_structure.sql
Contains the database structure (tables, indexes, foreign keys).
Import this file first.

### 02_data.sql
Contains default data for all tables.
Import this file second.

## Import Instructions

### Using phpMyAdmin
1. Open phpMyAdmin
2. Create a new database named `inventory_db`
3. Select the database
4. Go to "Import" tab
5. Import `01_structure.sql` first
6. Then import `02_data.sql`

### Using MySQL Command Line
```bash
# Create database
mysql -u root -p -e "CREATE DATABASE inventory_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Import structure
mysql -u root -p inventory_db < 01_structure.sql

# Import data
mysql -u root -p inventory_db < 02_data.sql
```

### Using XAMPP
1. Start MySQL from XAMPP Control Panel
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Follow the phpMyAdmin instructions above

## Default Users

After importing, you can login with these credentials:

| Username | Email | Password | Role |
|----------|-------|----------|------|
| superadmin | superadmin@inventory.com | password | Super Administrator |
| admin | admin@inventory.com | password | Administrator |
| manager | manager@inventory.com | password | Manager |
| user | user@inventory.com | password | User |

## Database Information

- **Database Name:** inventory_db
- **Charset:** utf8mb4
- **Collation:** utf8mb4_unicode_ci
- **Engine:** InnoDB

## Default Data Summary

After importing, you'll have:

### Users (4)
- 1 Super Admin
- 1 Admin
- 1 Manager
- 1 User

### Permissions (24)
- User Management (4)
- Role Management (4)
- Permission Management (2)
- Settings (2)
- Products (4)
- Categories (2)
- Brands (2)
- Units (2)
- Inventory (2)

### Categories (6)
- Accessories, Computers, Jackets, T-Shirts, Shoes, Fruits

### Brands (4)
- Adidas, Colgate, Samsung, Huawei

### Units (8)
- **Base Units (5):** kilogram, Meter, piece, Liter, Box
- **Sub Units (3):** Grams, Centimeter, Milliliter

### Products (1)
- Pineapple (example product with full details)

### Languages (3)
- English (default), Turkish, German

### Translations (21)
- 7 translations per language (auth + common)

## Tables Created

### Core System Tables (1-9)
1. `languages` - Multi-language support
2. `roles` - User roles
3. `permissions` - System permissions
4. `role_permissions` - Role-Permission relationships
5. `users` - User accounts
6. `password_reset_tokens` - Password reset tokens
7. `translations` - Multi-language translations
8. `mail_logs` - Email sending logs
9. `personal_access_tokens` - Laravel Sanctum tokens

### Product Management Tables (10-14)
10. `categories` - Product categories (hierarchical)
11. `brands` - Product brands
12. `units` - Measurement units (base + sub-units)
13. `products` - Products with full details
14. `product_variants` - Product variants

**Total: 14 Tables**

