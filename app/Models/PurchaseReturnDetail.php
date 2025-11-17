<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseReturnDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_return_id',
        'purchase_detail_id',
        'product_id',
        'product_variant_id',
        'quantity',
        'return_unit_id',
        'unit_cost',
        'cost',
        'tax_percent',
        'tax_method',
        'tax_net',
        'discount',
        'discount_method',
        'discount_net',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'cost' => 'decimal:2',
        'tax_percent' => 'decimal:2',
        'tax_net' => 'decimal:2',
        'discount' => 'decimal:2',
        'discount_net' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    // Relationships
    public function purchaseReturn()
    {
        return $this->belongsTo(PurchaseReturn::class);
    }

    public function purchaseDetail()
    {
        return $this->belongsTo(PurchaseDetail::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function returnUnit()
    {
        return $this->belongsTo(Unit::class, 'return_unit_id');
    }
}

