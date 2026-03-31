<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PoProductTax extends Model
{
    protected $table = 'po_product_taxes';

    protected $fillable = [
        'po_product_id',
        'tax_id',
        'applied_amount',
    ];

    protected $casts = [
        'applied_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function poProduct(): BelongsTo
    {
        return $this->belongsTo(PoProduct::class, 'po_product_id');
    }

    public function tax(): BelongsTo
    {
        return $this->belongsTo(Tax::class, 'tax_id');
    }
}