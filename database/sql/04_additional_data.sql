-- =============================================
-- Additional Data for Inventory Backend API
-- Default data for Warehouses, Currencies, Payment Methods, Clients
-- =============================================

-- =============================================
-- Currencies Data
-- =============================================
INSERT INTO `currencies` (`id`, `code`, `name`, `symbol`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'USD', 'US Dollar', '$', 1, NOW(), NOW()),
(2, 'EUR', 'Euro', '€', 1, NOW(), NOW()),
(3, 'GBP', 'British Pound', '£', 1, NOW(), NOW()),
(4, 'TRY', 'Turkish Lira', '₺', 1, NOW(), NOW());

-- =============================================
-- Warehouses Data
-- =============================================
INSERT INTO `warehouses` (`id`, `name`, `city`, `mobile`, `zip`, `email`, `country`, `address`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Main Warehouse', 'New York', '01234567', '10001', 'warehouse1@example.com', 'USA', '123 Main St, New York', 1, NOW(), NOW()),
(2, 'Warehouse 2', 'France', '01234567', '16000', 'warehouse2@example.com', 'Usa', 'Paris Street 456', 1, NOW(), NOW());

-- =============================================
-- Payment Methods Data
-- =============================================
INSERT INTO `payment_methods` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Cash', 'Cash payment', 1, NOW(), NOW()),
(2, 'Credit Card', 'Credit card payment', 1, NOW(), NOW()),
(3, 'Debit Card', 'Debit card payment', 1, NOW(), NOW()),
(4, 'Bank Transfer', 'Bank transfer payment', 1, NOW(), NOW()),
(5, 'Check', 'Check payment', 1, NOW(), NOW()),
(6, 'PayPal', 'PayPal payment', 1, NOW(), NOW()),
(7, 'Other', 'Other payment methods', 1, NOW(), NOW());

-- =============================================
-- Clients Data (Customers & Suppliers)
-- =============================================
INSERT INTO `clients` (
  `id`, `type`, `code`, `name`, `phone`, `tax_number`, `email`, `country`, `city`, `address`,
  `total_amount`, `total_paid`, `due`, `total_amount_return`, `total_paid_return`, `return_due`,
  `client_ecommerce`, `is_royalty_eligible`, `points`, `is_active`, `created_at`, `updated_at`
) VALUES
-- Customers
(1, 'customer', '104', 'Fred C. Rasmussen', '040 33 61 47', NULL, 'Fred@example.com', 'Allemagne', 'Boxhagener', 
  'Boxhagener Str. 11 20535 Hamburg Hamm-Nord', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 1, 1, 0, 1, NOW(), NOW()),
(2, 'customer', '105', 'John Doe', '123456789', 'TAX123', 'john@example.com', 'USA', 'New York', 
  '123 Main Street', 1500.00, 1000.00, 500.00, 0.00, 0.00, 0.00, 0, 0, 50, 1, NOW(), NOW()),

-- Suppliers
(3, 'supplier', 'SUP001', 'ABC Supplies Ltd', '987654321', 'SUP-TAX-001', 'abc@supplies.com', 'UK', 'London', 
  '456 Supply Road', 5000.00, 4000.00, 1000.00, 0.00, 0.00, 0.00, 0, 0, 0, 1, NOW(), NOW());

-- =============================================
-- Additional Permissions
-- =============================================
INSERT INTO `permissions` (`id`, `name`, `slug`, `description`, `group`, `created_at`, `updated_at`) VALUES
-- Warehouse Management
(21, 'View Warehouses', 'warehouses.view', 'Can view warehouses', 'warehouses', NOW(), NOW()),
(22, 'Manage Warehouses', 'warehouses.manage', 'Can create, edit, delete warehouses', 'warehouses', NOW(), NOW()),

-- Currency Management
(23, 'View Currencies', 'currencies.view', 'Can view currencies', 'currencies', NOW(), NOW()),
(24, 'Manage Currencies', 'currencies.manage', 'Can create, edit, delete currencies', 'currencies', NOW(), NOW()),

-- Payment Method Management
(25, 'View Payment Methods', 'payment_methods.view', 'Can view payment methods', 'payment_methods', NOW(), NOW()),
(26, 'Manage Payment Methods', 'payment_methods.manage', 'Can create, edit, delete payment methods', 'payment_methods', NOW(), NOW()),

-- Client Management (Customers & Suppliers)
(27, 'View Clients', 'clients.view', 'Can view clients (customers & suppliers)', 'clients', NOW(), NOW()),
(28, 'Create Client', 'clients.create', 'Can create clients', 'clients', NOW(), NOW()),
(29, 'Edit Client', 'clients.edit', 'Can edit clients', 'clients', NOW(), NOW()),
(30, 'Delete Client', 'clients.delete', 'Can delete clients', 'clients', NOW(), NOW());

-- =============================================
-- Additional Role Permissions
-- =============================================
-- Super Admin gets all new permissions (21-30)
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(1, 21, NOW(), NOW()), (1, 22, NOW(), NOW()), (1, 23, NOW(), NOW()), (1, 24, NOW(), NOW()),
(1, 25, NOW(), NOW()), (1, 26, NOW(), NOW()), (1, 27, NOW(), NOW()), (1, 28, NOW(), NOW()),
(1, 29, NOW(), NOW()), (1, 30, NOW(), NOW());

-- Admin gets most new permissions (21-30)
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(2, 21, NOW(), NOW()), (2, 22, NOW(), NOW()), (2, 23, NOW(), NOW()), (2, 24, NOW(), NOW()),
(2, 25, NOW(), NOW()), (2, 26, NOW(), NOW()), (2, 27, NOW(), NOW()), (2, 28, NOW(), NOW()),
(2, 29, NOW(), NOW()), (2, 30, NOW(), NOW());

-- Manager gets warehouse and client permissions
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(3, 21, NOW(), NOW()), (3, 22, NOW(), NOW()), (3, 23, NOW(), NOW()), (3, 24, NOW(), NOW()),
(3, 27, NOW(), NOW()), (3, 28, NOW(), NOW()), (3, 29, NOW(), NOW());

-- User gets view permissions only
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`, `updated_at`) VALUES
(4, 21, NOW(), NOW()), (4, 23, NOW(), NOW()), (4, 25, NOW(), NOW()), (4, 27, NOW(), NOW());

