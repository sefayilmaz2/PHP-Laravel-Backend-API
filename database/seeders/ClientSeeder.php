<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        $clients = [
            // Customers
            [
                'id' => 1,
                'type' => 'customer',
                'code' => '104',
                'name' => 'Fred C. Rasmussen',
                'phone' => '040 33 61 47',
                'tax_number' => null,
                'email' => 'Fred@example.com',
                'country' => 'Allemagne',
                'city' => 'Boxhagener',
                'address' => 'Boxhagener Str. 11 20535 Hamburg Hamm-Nord',
                'total_amount' => 0,
                'total_paid' => 0,
                'due' => 0,
                'total_amount_return' => 0,
                'total_paid_return' => 0,
                'return_due' => 0,
                'client_ecommerce' => true,
                'is_royalty_eligible' => true,
                'points' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'type' => 'customer',
                'code' => '105',
                'name' => 'John Doe',
                'phone' => '123456789',
                'tax_number' => 'TAX123',
                'email' => 'john@example.com',
                'country' => 'USA',
                'city' => 'New York',
                'address' => '123 Main Street',
                'total_amount' => 1500.00,
                'total_paid' => 1000.00,
                'due' => 500.00,
                'total_amount_return' => 0,
                'total_paid_return' => 0,
                'return_due' => 0,
                'client_ecommerce' => false,
                'is_royalty_eligible' => false,
                'points' => 50,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Suppliers
            [
                'id' => 3,
                'type' => 'supplier',
                'code' => 'SUP001',
                'name' => 'ABC Supplies Ltd',
                'phone' => '987654321',
                'tax_number' => 'SUP-TAX-001',
                'email' => 'abc@supplies.com',
                'country' => 'UK',
                'city' => 'London',
                'address' => '456 Supply Road',
                'total_amount' => 5000.00,
                'total_paid' => 4000.00,
                'due' => 1000.00,
                'total_amount_return' => 0,
                'total_paid_return' => 0,
                'return_due' => 0,
                'client_ecommerce' => false,
                'is_royalty_eligible' => false,
                'points' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('clients')->insert($clients);
    }
}

