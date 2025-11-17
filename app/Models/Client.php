<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'code',
        'name',
        'phone',
        'tax_number',
        'email',
        'country',
        'city',
        'address',
        'total_amount',
        'total_paid',
        'due',
        'total_amount_return',
        'total_paid_return',
        'return_due',
        'client_ecommerce',
        'is_royalty_eligible',
        'points',
        'is_active',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'total_paid' => 'decimal:2',
        'due' => 'decimal:2',
        'total_amount_return' => 'decimal:2',
        'total_paid_return' => 'decimal:2',
        'return_due' => 'decimal:2',
        'points' => 'integer',
        'client_ecommerce' => 'boolean',
        'is_royalty_eligible' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Scopes for filtering
    public function scopeCustomers($query)
    {
        return $query->where('type', 'customer');
    }

    public function scopeSuppliers($query)
    {
        return $query->where('type', 'supplier');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}

