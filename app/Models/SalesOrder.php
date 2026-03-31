<?php

namespace App\Models;

use App\Enums\SalesOrderStatus;
use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    protected $fillable = [
        'customer_id',
        'cart_id',
        'status',
        'currency',
        'subtotal',
        'cupon_amount',
        'delivery_amount',
        'tax_amount',
        'total',
    ];

    protected $casts = [
        'status' => SalesOrderStatus::class,
        'subtotal' => 'decimal:2',
        'cupon_amount' => 'decimal:2',
        'delivery_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customers::class, 'customer_id');
    }

    public function cart()
    {
        return $this->belongsTo(Carts::class, 'cart_id');
    }

    public function products()
    {
        return $this->hasMany(SoProducts::class, 'so_id');
    }
}
