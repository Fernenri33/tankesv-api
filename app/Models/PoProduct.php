<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoProduct extends Model
{
    protected $fillable = [
        'product_id',
        'po_id',
        'product_name_snapshot',
        'product_sku_snapshot',
        'qty',
        'case_type',
        'unit_price',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'total',
    ];

    protected $casts = [
        'qty' => 'decimal:2',
        'case_type' => 'boolean',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id');
    }

    public function appliedTaxes()
    {
        return $this->hasMany(PoProductTax::class, 'po_product_id');
    }
}
