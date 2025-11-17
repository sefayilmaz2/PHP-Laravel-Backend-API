<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin - All permissions (1-46)
        $superAdminPermissions = range(1, 46);
        foreach ($superAdminPermissions as $permissionId) {
            DB::table('role_permissions')->insert([
                'role_id' => 1, // Super Admin
                'permission_id' => $permissionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Admin - Most permissions except critical ones (user delete, role delete)
        // Includes: User view/create/edit, Product, Warehouse, Client, Purchase, Sale, Returns
        $adminPermissions = array_merge(
            [1, 2, 3, 5, 6, 7, 9, 11, 12], // User, Role, Permission, Settings (except deletes)
            range(13, 46) // All Products, Categories, Brands, Warehouses, Clients, Purchases, Sales, Returns
        );
        foreach ($adminPermissions as $permissionId) {
            DB::table('role_permissions')->insert([
                'role_id' => 2, // Admin
                'permission_id' => $permissionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Manager - Product, Warehouse, Client, Purchase, Sale management and viewing
        $managerPermissions = array_merge(
            [1, 3], // View users, Edit users
            range(13, 46) // All Product, Category, Brand, Warehouse, Client, Purchase, Sale, Return permissions
        );
        foreach ($managerPermissions as $permissionId) {
            DB::table('role_permissions')->insert([
                'role_id' => 3, // Manager
                'permission_id' => $permissionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // User - Basic view permissions
        $userPermissions = [13, 17, 19, 21, 23, 25, 27, 31, 35, 39, 43]; // View only permissions
        foreach ($userPermissions as $permissionId) {
            DB::table('role_permissions')->insert([
                'role_id' => 4, // User
                'permission_id' => $permissionId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

