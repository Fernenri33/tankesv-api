<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Model;

class Invoices extends Model
{
    protected $fillable = [
        'customer_id',
        'status',
        'total',
    ];

    protected $casts = [
        'status' => InvoiceStatus::class,
        'total' => 'decimal:2',
    ];
}
