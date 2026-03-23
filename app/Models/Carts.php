<?php

namespace App\Models;

use App\Enums\CartStatus;
use Illuminate\Database\Eloquent\Model;

class Carts extends Model
{
    protected $fillable = [
        'customer_id',
        'status',
        'total',
    ];

    protected $casts = [
        'status' => CartStatus::class,
        'total' => 'decimal:2',
    ];
}
