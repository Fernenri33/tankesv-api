<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProduct extends Model
{
    protected $fillable = [
        'price_id',
        'so_id', // Nota: Según migración, pero debería ser invoice_id?
        'product_name_snapshot',
        'product_sku_snapshot',
        'case_type',
        'units_per_price',
        'price_quantity',
        'base_units',
        'unit_price_amount',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total',
    ];

    protected $casts = [
        'case_type' => 'boolean',
        'units_per_price' => 'decimal:2',
        'price_quantity' => 'decimal:2',
        'base_units' => 'decimal:2',
        'unit_price_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function price()
    {
        return $this->belongsTo(Price::class, 'price_id');
    }

    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'so_id');
    }

    public function appliedTaxes()
    {
        return $this->hasMany(InvoiceProductTax::class, 'invoice_product_id');
    }
}
