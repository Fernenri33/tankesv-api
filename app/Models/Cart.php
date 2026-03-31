<?php

namespace App\Models;

use App\Enums\CartStatus;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'customer_id',
        'address_id',
        'status',
        'currency',
        'subtotal',
        'coupon_code',
        'delivery_fee',
        'total',
    ];

    protected $casts = [
        'status' => CartStatus::class,
        'subtotal' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customers::class, 'customer_id');
    }

    public function address()
    {
        return $this->belongsTo(Addresses::class, 'address_id');
    }

    public function couponCode()
    {
        return $this->belongsTo(CouponCode::class, 'coupon_code');
    }

    public function products()
    {
        return $this->hasMany(CartsProducts::class, 'cart_id');
    }
}
