<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            ['id' => 1, 'name' => 'Cash', 'description' => 'Cash payment', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Credit Card', 'description' => 'Credit card payment', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Debit Card', 'description' => 'Debit card payment', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'Bank Transfer', 'description' => 'Bank transfer payment', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'name' => 'Check', 'description' => 'Check payment', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'name' => 'PayPal', 'description' => 'PayPal payment', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'name' => 'Other', 'description' => 'Other payment methods', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('payment_methods')->insert($methods);
    }
}

