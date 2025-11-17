<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        $warehouses = [
            [
                'id' => 1,
                'name' => 'Main Warehouse',
                'city' => 'New York',
                'mobile' => '01234567',
                'zip' => '10001',
                'email' => 'warehouse1@example.com',
                'country' => 'USA',
                'address' => '123 Main St, New York',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Warehouse 2',
                'city' => 'France',
                'mobile' => '01234567',
                'zip' => '16000',
                'email' => 'warehouse2@example.com',
                'country' => 'Usa',
                'address' => 'Paris Street 456',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('warehouses')->insert($warehouses);
    }
}

