<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_returns', function (Blueprint $table) {
            $table->id();
            $table->string('ref', 50)->unique()->comment('Purchase return reference number');
            $table->date('date');
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->onDelete('restrict');
            $table->foreignId('supplier_id')->constrained('clients')->onDelete('restrict');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('restrict');
            
            // Financial fields
            $table->decimal('tax_rate', 10, 2)->default(0)->comment('Tax percentage');
            $table->decimal('tax_net', 15, 2)->default(0)->comment('Total tax amount');
            $table->decimal('discount', 15, 2)->default(0)->comment('Discount amount');
            $table->decimal('shipping', 15, 2)->default(0)->comment('Shipping cost');
            $table->decimal('grand_total', 15, 2)->default(0)->comment('Final total amount');
            $table->decimal('paid_amount', 15, 2)->default(0)->comment('Amount returned');
            
            // Status fields
            $table->enum('payment_status', ['unpaid', 'partial', 'paid'])->default('unpaid');
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['date', 'status']);
            $table->index(['supplier_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_returns');
    }
};

