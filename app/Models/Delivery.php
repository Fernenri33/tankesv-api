<?php

namespace App\Models;

use App\Enums\DeliveryStatus;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $fillable = [
        'invoice_id',
        'cart_id',
        'status',
        'delivered_at',
    ];

    protected $casts = [
        'status' => DeliveryStatus::class,
        'delivered_at' => 'datetime',
    ];

    public function Invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }
    public function route()
    {
        return $this->belongsTo(Route::class, 'route_id');
    }
}
