<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartProduct extends Model
{
    protected $fillable = [
        'price_id',
        'product_qty',
        'price_qty',
        'case_type',
        'unit_price',
        'case_price',
        'total',
    ];

    protected $casts = [
        'product_qty' => 'decimal:2',
        'price_qty' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'case_price' => 'decimal:2',
        'total' => 'decimal:2',
        'case_type' => 'boolean',
    ];

    public function price()
    {
        return $this->belongsTo(Price::class, 'price_id');
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }
}
