<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['id' => 1, 'name' => 'Accessories', 'description' => 'Fashion accessories', 'is_active' => true, 'parent_id' => null, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Computers', 'description' => 'Computer hardware and peripherals', 'is_active' => true, 'parent_id' => null, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Jackets', 'description' => 'Winter and summer jackets', 'is_active' => true, 'parent_id' => null, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'T-Shirts', 'description' => 'Casual t-shirts', 'is_active' => true, 'parent_id' => null, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 5, 'name' => 'Shoes', 'description' => 'Footwear collection', 'is_active' => true, 'parent_id' => null, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 6, 'name' => 'Fruits', 'description' => 'Fresh fruits', 'is_active' => true, 'parent_id' => null, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('categories')->insert($categories);
    }
}

