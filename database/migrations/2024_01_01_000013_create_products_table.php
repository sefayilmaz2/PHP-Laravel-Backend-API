<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['is_single', 'is_variant'])->default('is_single');
            $table->string('code', 100)->unique();
            $table->enum('type_barcode', ['CODE128', 'CODE39', 'EAN13', 'EAN8', 'UPC'])->default('CODE128');
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            
            // Category, Brand, Units
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->foreignId('brand_id')->nullable()->constrained('brands')->onDelete('set null');
            $table->foreignId('unit_id')->constrained('units')->onDelete('restrict');
            $table->foreignId('unit_sale_id')->constrained('units')->onDelete('restrict');
            $table->foreignId('unit_purchase_id')->constrained('units')->onDelete('restrict');
            
            // Pricing
            $table->decimal('cost', 10, 2)->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('wholesale_price', 10, 2)->default(0);
            $table->decimal('min_price', 10, 2)->default(0);
            
            // Tax & Discount
            $table->enum('tax_method', ['1', '2'])->default('1')->comment('1=Exclusive, 2=Inclusive');
            $table->decimal('tax_net', 10, 2)->default(0);
            $table->enum('discount_method', ['1', '2'])->default('1')->comment('1=Fixed, 2=Percentage');
            $table->decimal('discount', 10, 2)->nullable();
            
            // Stock
            $table->integer('stock_alert')->default(10);
            
            // Warranty & Guarantee
            $table->boolean('has_warranty')->default(false);
            $table->integer('warranty_period')->default(0);
            $table->enum('warranty_unit', ['days', 'months', 'years'])->default('days');
            $table->text('warranty_terms')->nullable();
            $table->boolean('has_guarantee')->default(false);
            $table->integer('guarantee_period')->default(0);
            $table->enum('guarantee_unit', ['days', 'months', 'years'])->default('days');
            
            // Features
            $table->integer('points')->default(0);
            $table->boolean('is_variant')->default(false);
            $table->boolean('is_imei')->default(false);
            $table->boolean('not_selling')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            
            $table->text('note')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['category_id', 'brand_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

