<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $product = [
            'id' => 1,
            'type' => 'is_single',
            'code' => '71934224',
            'type_barcode' => 'CODE128',
            'name' => 'pineapple',
            'description' => 'Fresh pineapple fruit',
            'image' => 'pineapple.jpg',
            'category_id' => 6,
            'brand_id' => null,
            'unit_id' => 1,
            'unit_sale_id' => 1,
            'unit_purchase_id' => 1,
            'cost' => 16.00,
            'price' => 20.00,
            'wholesale_price' => 20.00,
            'min_price' => 0.00,
            'tax_method' => '1',
            'tax_net' => 0.00,
            'discount_method' => '1',
            'discount' => null,
            'stock_alert' => 10,
            'has_warranty' => true,
            'warranty_period' => 2,
            'warranty_unit' => 'days',
            'warranty_terms' => 'Customer must present the original purchase receipt.',
            'has_guarantee' => false,
            'guarantee_period' => 0,
            'guarantee_unit' => 'days',
            'points' => 0,
            'is_variant' => false,
            'is_imei' => false,
            'not_selling' => false,
            'is_featured' => false,
            'is_active' => true,
            'note' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::table('products')->insert($product);
    }
}

