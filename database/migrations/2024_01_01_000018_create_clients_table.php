<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['customer', 'supplier'])->default('customer')->comment('1=customer, 2=supplier');
            $table->string('code', 50)->unique();
            $table->string('name', 255);
            $table->string('phone', 50)->nullable();
            $table->string('tax_number', 100)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->text('address')->nullable();
            
            // Financial fields
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('total_paid', 15, 2)->default(0);
            $table->decimal('due', 15, 2)->default(0);
            $table->decimal('total_amount_return', 15, 2)->default(0);
            $table->decimal('total_paid_return', 15, 2)->default(0);
            $table->decimal('return_due', 15, 2)->default(0);
            
            // Loyalty & E-commerce
            $table->boolean('client_ecommerce')->default(false);
            $table->boolean('is_royalty_eligible')->default(false);
            $table->integer('points')->default(0);
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['type', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};

