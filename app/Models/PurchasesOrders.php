<?php

namespace App\Models;

use App\Enums\PurchaseOrderStatus;
use Illuminate\Database\Eloquent\Model;

class PurchasesOrders extends Model
{
    protected $fillable = [
        'supplier_id',
        'status',
        'total',
    ];

    protected $casts = [
        'status' => PurchaseOrderStatus::class,
        'total' => 'decimal:2',
    ];
}
