<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            // Base units
            ['id' => 1, 'name' => 'kilogram', 'short_name' => 'kg', 'base_unit' => null, 'operator' => '*', 'operator_value' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Meter', 'short_name' => 'm', 'base_unit' => null, 'operator' => '*', 'operator_value' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'piece', 'short_name' => 'pc', 'base_unit' => null, 'operator' => '*', 'operator_value' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'Liter', 'short_name' => 'L', 'base_unit' => null, 'operator' => '*', 'operator_value' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'name' => 'Box', 'short_name' => 'box', 'base_unit' => null, 'operator' => '*', 'operator_value' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            
            // Sub units
            ['id' => 6, 'name' => 'Grams', 'short_name' => 'g', 'base_unit' => 1, 'operator' => '/', 'operator_value' => 1000, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 7, 'name' => 'Centimeter', 'short_name' => 'cm', 'base_unit' => 2, 'operator' => '/', 'operator_value' => 100, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 8, 'name' => 'Milliliter', 'short_name' => 'mL', 'base_unit' => 4, 'operator' => '/', 'operator_value' => 1000, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('units')->insert($units);
    }
}

