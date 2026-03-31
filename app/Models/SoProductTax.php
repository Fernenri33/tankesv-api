<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoProductTax extends Model
{
    protected $fillable = [
        'so_product_id',
        'tax_id',
        'applied_amount',
    ];

    protected $casts = [
        'applied_amount' => 'decimal:2',
    ];

    public function soProduct()
    {
        return $this->belongsTo(SoProduct::class, 'so_product_id');
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class, 'tax_id');
    }
}
