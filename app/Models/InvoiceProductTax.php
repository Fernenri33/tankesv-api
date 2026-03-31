<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceProductTax extends Model
{
    protected $fillable = [
        'invoice_product_id',
        'tax_id',
        'applied_amount',
    ];

    protected $casts = [
        'applied_amount' => 'decimal:2',
    ];

    public function invoiceProduct()
    {
        return $this->belongsTo(InvoiceProduct::class, 'invoice_product_id');
    }

    public function tax()
    {
        return $this->belongsTo(Tax::class, 'tax_id');
    }
}
