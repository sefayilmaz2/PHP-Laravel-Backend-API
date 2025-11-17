<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseReturn extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'ref',
        'date',
        'purchase_id',
        'supplier_id',
        'warehouse_id',
        'tax_rate',
        'tax_net',
        'discount',
        'shipping',
        'grand_total',
        'paid_amount',
        'payment_status',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'tax_rate' => 'decimal:2',
        'tax_net' => 'decimal:2',
        'discount' => 'decimal:2',
        'shipping' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    // Relationships
    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Client::class, 'supplier_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function details()
    {
        return $this->hasMany(PurchaseReturnDetail::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Generate unique reference number
    public static function generateRef()
    {
        $lastReturn = self::orderBy('id', 'desc')->first();
        $number = $lastReturn ? (intval(substr($lastReturn->ref, 3)) + 1) : 1;
        return 'PRR' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }
}

