<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    protected $fillable = [
        'product_id',
        'discount_id',
        'price',
        'qty',
        'case_type',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'qty' => 'decimal:2',
        'case_type' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function discount()
    {
        return $this->belongsTo(Discount::class, 'discount_id');
    }

    public function cartProducts()
    {
        return $this->hasMany(CartProduct::class, 'price_id');
    }

    public function soProducts()
    {
        return $this->hasMany(SoProduct::class, 'price_id');
    }

    public function invoiceProducts()
    {
        return $this->hasMany(InvoiceProduct::class, 'price_id');
    }
}
