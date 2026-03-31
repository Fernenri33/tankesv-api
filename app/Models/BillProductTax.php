<?php

namespace App\Models;

use App\Models\BillProduct;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillProductTax extends Model
{
    protected $table = 'bill_product_taxes';

    protected $fillable = [
        'bill_product_id',
        'tax_id',
        'applied_amount',
    ];

    protected $casts = [
        'applied_amount' => 'decimal:2',
    ];

    public function billProduct(): BelongsTo
    {
        return $this->belongsTo(BillProduct::class, 'bill_product_id');
    }

    public function tax(): BelongsTo
    {
        return $this->belongsTo(Tax::class, 'tax_id');
    }
}