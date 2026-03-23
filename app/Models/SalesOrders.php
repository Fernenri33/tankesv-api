<?php

namespace App\Models;

use App\Enums\SalesOrderStatus;
use Illuminate\Database\Eloquent\Model;

class SalesOrders extends Model
{
    protected $fillable = [
        'customer_id',
        'status',
        'total',
    ];

    protected $casts = [
        'status' => SalesOrderStatus::class,
        'total' => 'decimal:2',
    ];
}
