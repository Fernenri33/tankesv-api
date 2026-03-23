<?php

namespace App\Models;

use App\Enums\BillStatus;
use Illuminate\Database\Eloquent\Model;

class Bills extends Model
{
    protected $fillable = [
        'supplier_id',
        'po_id',
        'status',
        'total',
    ];

    protected $casts = [
        'status' => BillStatus::class,
        'total' => 'decimal:2',
    ];
}
