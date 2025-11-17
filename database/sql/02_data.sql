-- =============================================
-- Default Data for Inventory Backend API
-- =============================================

-- =============================================
-- Languages Data
-- =============================================
INSERT INTO `languages` (`id`, `name`, `code`, `flag`, `is_active`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 'English', 'en', '🇺🇸', 1, 1, NOW(), NOW()),
(2, 'Turkish', 'tr', '🇹🇷', 1, 0, NOW(), NOW()),
(3, 'German', 'de', '🇩🇪', 1, 0, NOW(), NOW());

-- =============================================
-- Roles Data
-- =============================================
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Super Administrator', 'super-admin', 'Has full access to all features and settings', 1, NOW(), NOW()),
(2, 'Administrator', 'admin', 'Has access to administrative features', 1, NOW(), NOW()),
(3, 'Manager', 'manager', 'Can manage inventory and users', 1, NOW(), NOW()),
(4, 'User', 'user', 'Basic user with limited access', 1, NOW(), NOW());

-- =============================================
-- Permissions Data
-- =============================================
INSERT INTO `permissions` (`id`, `name`, `slug`, `description`, `group`, `created_at`, `updated_at`) VALUES
(1, 'View Users', 'users.view', 'Can view users list', 'users', NOW(), NOW()),
(2, 'Create User', 'users.create', 'Can create new users', 'users', NOW(), NOW()),
(3, 'Edit User', 'users.edit', 'Can edit existing users', 'users', NOW(), NOW()),
(4, 'Delete User', 'users.delete', 'Can delete users', 'users', NOW(), NOW()),
(5, 'View Roles', 'roles.view', 'Can view roles list', 'roles', NOW(), NOW()),
(6, 'Create Role', 'roles.create', 'Can create new roles', 'roles', NOW(), NOW()),
(7, 'Edit Role', 'roles.edit', 'Can edit existing roles', 'roles', NOW(), NOW()),
(8, 'Delete Role', 'roles.delete', 'Can delete roles', 'roles', NOW(), NOW()),
(9, 'View Permissions', 'permissions.view', 'Can view permissions list', 'permissions', NOW(), NOW()),
(10, 'Assign Permissions', 'permissions.assign', 'Can assign permissions to roles', 'permissions', NOW(), NOW()),
(11, 'View Settings', 'settings.view', 'Can view system settings', 'settings', NOW(), NOW()),
(12, 'Edit Settings', 'settings.edit', 'Can edit system settings', 'settings', NOW(), NOW()),
(13, 'View Products', 'products.view', 'Can view products', 'products', NOW(), NOW()),
(14, 'Create Product', 'products.create', 'Can create products', 'products', NOW(), NOW()),
(15, 'Edit Product', 'products.edit', 'Can edit products', 'products', NOW(), NOW()),
(16, 'Delete Product', 'products.delete', 'Can delete products', 'products', NOW(), NOW()),
(17, 'View Categories', 'categories.view', 'Can view categories', 'categories', NOW(), NOW()),
(18, 'Manage Categories', 'categories.manage', 'Can create, edit, delete categories', 'categories', NOW(), NOW()),
(19, 'View Brands', 'brands.view', 'Can view brands', 'brands', NOW(), NOW()),
(20, 'Manage Brands', 'brands.manage', 'Can create, edit, delete brands', 'brands', NOW(), NOW()),
(21, 'View Units', 'units.view', 'Can view units', 'units', NOW(), NOW()),
(22, 'Manage Units', 'units.manage', 'Can create, edit, delete units', 'units', NOW(), NOW()),
(23, 'View Inventory', 'inventory.view', 'Can view inventory', 'inventory', NOW(), NOW()),
(24, 'Manage Inventory', 'inventory.manage', 'Can manage inventory', 'inventory', NOW(), NOW());

-- =============================================
-- Role Permissions Data
-- Super Admin: All permissions (1-24)
-- Admin: Most permissions except critical ones
-- Manager: Product management and viewing
-- User: Basic view permissions
-- =============================================
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
-- Super Admin (all permissions 1-24)
(1, 1, NOW(), NOW()), (1, 2, NOW(), NOW()), (1, 3, NOW(), NOW()), (1, 4, NOW(), NOW()),
(1, 5, NOW(), NOW()), (1, 6, NOW(), NOW()), (1, 7, NOW(), NOW()), (1, 8, NOW(), NOW()),
(1, 9, NOW(), NOW()), (1, 10, NOW(), NOW()), (1, 11, NOW(), NOW()), (1, 12, NOW(), NOW()),
(1, 13, NOW(), NOW()), (1, 14, NOW(), NOW()), (1, 15, NOW(), NOW()), (1, 16, NOW(), NOW()),
(1, 17, NOW(), NOW()), (1, 18, NOW(), NOW()), (1, 19, NOW(), NOW()), (1, 20, NOW(), NOW()),
(1, 21, NOW(), NOW()), (1, 22, NOW(), NOW()), (1, 23, NOW(), NOW()), (1, 24, NOW(), NOW()),

-- Admin (most permissions)
(2, 1, NOW(), NOW()), (2, 2, NOW(), NOW()), (2, 3, NOW(), NOW()),
(2, 5, NOW(), NOW()), (2, 6, NOW(), NOW()), (2, 7, NOW(), NOW()),
(2, 9, NOW(), NOW()), (2, 11, NOW(), NOW()), (2, 12, NOW(), NOW()),
(2, 13, NOW(), NOW()), (2, 14, NOW(), NOW()), (2, 15, NOW(), NOW()), (2, 16, NOW(), NOW()),
(2, 17, NOW(), NOW()), (2, 18, NOW(), NOW()), (2, 19, NOW(), NOW()), (2, 20, NOW(), NOW()),
(2, 21, NOW(), NOW()), (2, 22, NOW(), NOW()), (2, 23, NOW(), NOW()), (2, 24, NOW(), NOW()),

-- Manager (product management)
(3, 1, NOW(), NOW()), (3, 3, NOW(), NOW()),
(3, 13, NOW(), NOW()), (3, 14, NOW(), NOW()), (3, 15, NOW(), NOW()), (3, 16, NOW(), NOW()),
(3, 17, NOW(), NOW()), (3, 18, NOW(), NOW()),
(3, 21, NOW(), NOW()),
(3, 23, NOW(), NOW()),

-- User (view only)
(4, 13, NOW(), NOW()), (4, 17, NOW(), NOW()), (4, 21, NOW(), NOW()), (4, 23, NOW(), NOW());

-- =============================================
-- Users Data
-- Default password for all users: password
-- Hash: $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi = "password"
-- =============================================
INSERT INTO `users` (`id`, `first_name`, `last_name`, `username`, `email`, `phone`, `password`, `role_id`, `language_id`, `is_active`, `email_verified_at`, `created_at`, `updated_at`) VALUES
(1, 'Super', 'Admin', 'superadmin', 'superadmin@inventory.com', '+1234567890', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1, 1, 1, NOW(), NOW(), NOW()),
(2, 'Admin', 'User', 'admin', 'admin@inventory.com', '+1234567891', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2, 1, 1, NOW(), NOW(), NOW()),
(3, 'Manager', 'User', 'manager', 'manager@inventory.com', '+1234567892', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3, 2, 1, NOW(), NOW(), NOW()),
(4, 'Test', 'User', 'user', 'user@inventory.com', '+1234567893', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4, 1, 1, NOW(), NOW(), NOW());

-- =============================================
-- Translations Data
-- =============================================
INSERT INTO `translations` (`language_id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
-- English
(1, 'auth.login', 'Login', 'auth', NOW(), NOW()),
(1, 'auth.logout', 'Logout', 'auth', NOW(), NOW()),
(1, 'auth.forgot_password', 'Forgot Password', 'auth', NOW(), NOW()),
(1, 'auth.reset_password', 'Reset Password', 'auth', NOW(), NOW()),
(1, 'common.welcome', 'Welcome', 'common', NOW(), NOW()),
(1, 'common.success', 'Success', 'common', NOW(), NOW()),
(1, 'common.error', 'Error', 'common', NOW(), NOW()),

-- Turkish
(2, 'auth.login', 'Giriş Yap', 'auth', NOW(), NOW()),
(2, 'auth.logout', 'Çıkış Yap', 'auth', NOW(), NOW()),
(2, 'auth.forgot_password', 'Şifremi Unuttum', 'auth', NOW(), NOW()),
(2, 'auth.reset_password', 'Şifre Sıfırla', 'auth', NOW(), NOW()),
(2, 'common.welcome', 'Hoş Geldiniz', 'common', NOW(), NOW()),
(2, 'common.success', 'Başarılı', 'common', NOW(), NOW()),
(2, 'common.error', 'Hata', 'common', NOW(), NOW()),

-- German
(3, 'auth.login', 'Anmelden', 'auth', NOW(), NOW()),
(3, 'auth.logout', 'Abmelden', 'auth', NOW(), NOW()),
(3, 'auth.forgot_password', 'Passwort vergessen', 'auth', NOW(), NOW()),
(3, 'auth.reset_password', 'Passwort zurücksetzen', 'auth', NOW(), NOW()),
(3, 'common.welcome', 'Willkommen', 'common', NOW(), NOW()),
(3, 'common.success', 'Erfolg', 'common', NOW(), NOW()),
(3, 'common.error', 'Fehler', 'common', NOW(), NOW());

-- =============================================
-- Categories Data
-- =============================================
INSERT INTO `categories` (`id`, `name`, `description`, `image`, `parent_id`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Accessories', 'Fashion accessories', NULL, NULL, 1, NOW(), NOW()),
(2, 'Computers', 'Computer hardware and peripherals', NULL, NULL, 1, NOW(), NOW()),
(3, 'Jackets', 'Winter and summer jackets', NULL, NULL, 1, NOW(), NOW()),
(4, 'T-Shirts', 'Casual t-shirts', NULL, NULL, 1, NOW(), NOW()),
(5, 'Shoes', 'Footwear collection', NULL, NULL, 1, NOW(), NOW()),
(6, 'Fruits', 'Fresh fruits', NULL, NULL, 1, NOW(), NOW());

-- =============================================
-- Brands Data
-- =============================================
INSERT INTO `brands` (`id`, `name`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Adidas', 'Sports brand', NULL, 1, NOW(), NOW()),
(2, 'Colgate', 'Personal care brand', NULL, 1, NOW(), NOW()),
(3, 'Samsung', 'Electronics brand', NULL, 1, NOW(), NOW()),
(4, 'Huawei', 'Technology brand', NULL, 1, NOW(), NOW());

-- =============================================
-- Units Data
-- Base units and sub-units
-- =============================================
INSERT INTO `units` (`id`, `name`, `short_name`, `base_unit`, `operator`, `operator_value`, `is_active`, `created_at`, `updated_at`) VALUES
-- Base units
(1, 'kilogram', 'kg', NULL, '*', 1.00, 1, NOW(), NOW()),
(2, 'Meter', 'm', NULL, '*', 1.00, 1, NOW(), NOW()),
(3, 'piece', 'pc', NULL, '*', 1.00, 1, NOW(), NOW()),
(4, 'Liter', 'L', NULL, '*', 1.00, 1, NOW(), NOW()),
(5, 'Box', 'box', NULL, '*', 1.00, 1, NOW(), NOW()),
-- Sub units
(6, 'Grams', 'g', 1, '/', 1000.00, 1, NOW(), NOW()),
(7, 'Centimeter', 'cm', 2, '/', 100.00, 1, NOW(), NOW()),
(8, 'Milliliter', 'mL', 4, '/', 1000.00, 1, NOW(), NOW());

-- =============================================
-- Products Data
-- Example product: Pineapple
-- =============================================
INSERT INTO `products` (
  `id`, `type`, `code`, `type_barcode`, `name`, `description`, `image`,
  `category_id`, `brand_id`, `unit_id`, `unit_sale_id`, `unit_purchase_id`,
  `cost`, `price`, `wholesale_price`, `min_price`,
  `tax_method`, `tax_net`, `discount_method`, `discount`, `stock_alert`,
  `has_warranty`, `warranty_period`, `warranty_unit`, `warranty_terms`,
  `has_guarantee`, `guarantee_period`, `guarantee_unit`,
  `points`, `is_variant`, `is_imei`, `not_selling`, `is_featured`, `is_active`,
  `note`, `created_at`, `updated_at`
) VALUES (
  1, 'is_single', '71934224', 'CODE128', 'pineapple', 'Fresh pineapple fruit', 'pineapple.jpg',
  6, NULL, 1, 1, 1,
  16.00, 20.00, 20.00, 0.00,
  '1', 0.00, '1', NULL, 10,
  1, 2, 'days', 'Customer must present the original purchase receipt.',
  0, 0, 'days',
  0, 0, 0, 0, 0, 1,
  '', NOW(), NOW()
);

