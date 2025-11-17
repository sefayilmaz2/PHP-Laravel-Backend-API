<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // User Management
            ['name' => 'View Users', 'slug' => 'users.view', 'description' => 'Can view users list', 'group' => 'users', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create User', 'slug' => 'users.create', 'description' => 'Can create new users', 'group' => 'users', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Edit User', 'slug' => 'users.edit', 'description' => 'Can edit existing users', 'group' => 'users', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete User', 'slug' => 'users.delete', 'description' => 'Can delete users', 'group' => 'users', 'created_at' => now(), 'updated_at' => now()],
            
            // Role Management
            ['name' => 'View Roles', 'slug' => 'roles.view', 'description' => 'Can view roles list', 'group' => 'roles', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Role', 'slug' => 'roles.create', 'description' => 'Can create new roles', 'group' => 'roles', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Edit Role', 'slug' => 'roles.edit', 'description' => 'Can edit existing roles', 'group' => 'roles', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Role', 'slug' => 'roles.delete', 'description' => 'Can delete roles', 'group' => 'roles', 'created_at' => now(), 'updated_at' => now()],
            
            // Permission Management
            ['name' => 'View Permissions', 'slug' => 'permissions.view', 'description' => 'Can view permissions list', 'group' => 'permissions', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Assign Permissions', 'slug' => 'permissions.assign', 'description' => 'Can assign permissions to roles', 'group' => 'permissions', 'created_at' => now(), 'updated_at' => now()],
            
            // Settings
            ['name' => 'View Settings', 'slug' => 'settings.view', 'description' => 'Can view system settings', 'group' => 'settings', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Edit Settings', 'slug' => 'settings.edit', 'description' => 'Can edit system settings', 'group' => 'settings', 'created_at' => now(), 'updated_at' => now()],
            
            // Product Management
            ['name' => 'View Products', 'slug' => 'products.view', 'description' => 'Can view products', 'group' => 'products', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Product', 'slug' => 'products.create', 'description' => 'Can create products', 'group' => 'products', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Edit Product', 'slug' => 'products.edit', 'description' => 'Can edit products', 'group' => 'products', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Product', 'slug' => 'products.delete', 'description' => 'Can delete products', 'group' => 'products', 'created_at' => now(), 'updated_at' => now()],
            
            // Category Management
            ['name' => 'View Categories', 'slug' => 'categories.view', 'description' => 'Can view categories', 'group' => 'categories', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Manage Categories', 'slug' => 'categories.manage', 'description' => 'Can create, edit, delete categories', 'group' => 'categories', 'created_at' => now(), 'updated_at' => now()],
            
            // Brand Management
            ['name' => 'View Brands', 'slug' => 'brands.view', 'description' => 'Can view brands', 'group' => 'brands', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Manage Brands', 'slug' => 'brands.manage', 'description' => 'Can create, edit, delete brands', 'group' => 'brands', 'created_at' => now(), 'updated_at' => now()],
            
            // Warehouse Management
            ['name' => 'View Warehouses', 'slug' => 'warehouses.view', 'description' => 'Can view warehouses', 'group' => 'warehouses', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Manage Warehouses', 'slug' => 'warehouses.manage', 'description' => 'Can create, edit, delete warehouses', 'group' => 'warehouses', 'created_at' => now(), 'updated_at' => now()],
            
            // Currency Management
            ['name' => 'View Currencies', 'slug' => 'currencies.view', 'description' => 'Can view currencies', 'group' => 'currencies', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Manage Currencies', 'slug' => 'currencies.manage', 'description' => 'Can create, edit, delete currencies', 'group' => 'currencies', 'created_at' => now(), 'updated_at' => now()],
            
            // Payment Method Management
            ['name' => 'View Payment Methods', 'slug' => 'payment_methods.view', 'description' => 'Can view payment methods', 'group' => 'payment_methods', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Manage Payment Methods', 'slug' => 'payment_methods.manage', 'description' => 'Can create, edit, delete payment methods', 'group' => 'payment_methods', 'created_at' => now(), 'updated_at' => now()],
            
            // Client Management (Customers & Suppliers)
            ['name' => 'View Clients', 'slug' => 'clients.view', 'description' => 'Can view clients (customers & suppliers)', 'group' => 'clients', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Client', 'slug' => 'clients.create', 'description' => 'Can create clients', 'group' => 'clients', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Edit Client', 'slug' => 'clients.edit', 'description' => 'Can edit clients', 'group' => 'clients', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Client', 'slug' => 'clients.delete', 'description' => 'Can delete clients', 'group' => 'clients', 'created_at' => now(), 'updated_at' => now()],
            
            // Purchase Management
            ['name' => 'View Purchases', 'slug' => 'purchases.view', 'description' => 'Can view purchases', 'group' => 'purchases', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Purchase', 'slug' => 'purchases.create', 'description' => 'Can create purchases', 'group' => 'purchases', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Edit Purchase', 'slug' => 'purchases.edit', 'description' => 'Can edit purchases', 'group' => 'purchases', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Purchase', 'slug' => 'purchases.delete', 'description' => 'Can delete purchases', 'group' => 'purchases', 'created_at' => now(), 'updated_at' => now()],
            
            // Sale Management
            ['name' => 'View Sales', 'slug' => 'sales.view', 'description' => 'Can view sales', 'group' => 'sales', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Sale', 'slug' => 'sales.create', 'description' => 'Can create sales', 'group' => 'sales', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Edit Sale', 'slug' => 'sales.edit', 'description' => 'Can edit sales', 'group' => 'sales', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Sale', 'slug' => 'sales.delete', 'description' => 'Can delete sales', 'group' => 'sales', 'created_at' => now(), 'updated_at' => now()],
            
            // Purchase Return Management
            ['name' => 'View Purchase Returns', 'slug' => 'purchase_returns.view', 'description' => 'Can view purchase returns', 'group' => 'purchase_returns', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Purchase Return', 'slug' => 'purchase_returns.create', 'description' => 'Can create purchase returns', 'group' => 'purchase_returns', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Edit Purchase Return', 'slug' => 'purchase_returns.edit', 'description' => 'Can edit purchase returns', 'group' => 'purchase_returns', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Purchase Return', 'slug' => 'purchase_returns.delete', 'description' => 'Can delete purchase returns', 'group' => 'purchase_returns', 'created_at' => now(), 'updated_at' => now()],
            
            // Sale Return Management
            ['name' => 'View Sale Returns', 'slug' => 'sale_returns.view', 'description' => 'Can view sale returns', 'group' => 'sale_returns', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Create Sale Return', 'slug' => 'sale_returns.create', 'description' => 'Can create sale returns', 'group' => 'sale_returns', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Edit Sale Return', 'slug' => 'sale_returns.edit', 'description' => 'Can edit sale returns', 'group' => 'sale_returns', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Delete Sale Return', 'slug' => 'sale_returns.delete', 'description' => 'Can delete sale returns', 'group' => 'sale_returns', 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('permissions')->insert($permissions);
    }
}

