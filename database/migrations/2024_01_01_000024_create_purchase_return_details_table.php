<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_return_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_return_id')->constrained('purchase_returns')->onDelete('cascade');
            $table->foreignId('purchase_detail_id')->nullable()->constrained('purchase_details')->onDelete('restrict');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->onDelete('restrict');
            
            // Quantity & Unit
            $table->decimal('quantity', 15, 2);
            $table->foreignId('return_unit_id')->constrained('units')->onDelete('restrict');
            
            // Pricing
            $table->decimal('unit_cost', 15, 2)->comment('Unit purchase cost');
            $table->decimal('cost', 15, 2)->comment('Total cost before tax and discount');
            
            // Tax
            $table->decimal('tax_percent', 10, 2)->default(0);
            $table->enum('tax_method', ['1', '2'])->default('1')->comment('1=Exclusive, 2=Inclusive');
            $table->decimal('tax_net', 15, 2)->default(0)->comment('Tax amount');
            
            // Discount
            $table->decimal('discount', 15, 2)->default(0);
            $table->enum('discount_method', ['1', '2'])->default('2')->comment('1=Percentage, 2=Fixed');
            $table->decimal('discount_net', 15, 2)->default(0)->comment('Discount amount');
            
            $table->decimal('subtotal', 15, 2)->comment('Final line total');
            
            $table->timestamps();
            
            $table->index(['purchase_return_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_return_details');
    }
};

