<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'code',
        'type_barcode',
        'name',
        'description',
        'image',
        'category_id',
        'brand_id',
        'unit_id',
        'unit_sale_id',
        'unit_purchase_id',
        'cost',
        'price',
        'wholesale_price',
        'min_price',
        'tax_method',
        'tax_net',
        'discount_method',
        'discount',
        'stock_alert',
        'has_warranty',
        'warranty_period',
        'warranty_unit',
        'warranty_terms',
        'has_guarantee',
        'guarantee_period',
        'guarantee_unit',
        'points',
        'is_variant',
        'is_imei',
        'not_selling',
        'is_featured',
        'is_active',
        'note',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'price' => 'decimal:2',
        'wholesale_price' => 'decimal:2',
        'min_price' => 'decimal:2',
        'tax_net' => 'decimal:2',
        'discount' => 'decimal:2',
        'stock_alert' => 'integer',
        'has_warranty' => 'boolean',
        'warranty_period' => 'integer',
        'has_guarantee' => 'boolean',
        'guarantee_period' => 'integer',
        'points' => 'integer',
        'is_variant' => 'boolean',
        'is_imei' => 'boolean',
        'not_selling' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function unitSale()
    {
        return $this->belongsTo(Unit::class, 'unit_sale_id');
    }

    public function unitPurchase()
    {
        return $this->belongsTo(Unit::class, 'unit_purchase_id');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }
}

