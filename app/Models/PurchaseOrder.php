<?php

namespace App\Models;

use App\Enums\PurchaseOrderStatus;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'supplier_id',
        'status',
        'currency',
        'subtotal',
        'delivery_amount',
        'tax_amount',
        'discount_amount',
        'total',
    ];

    protected $casts = [
        'status' => PurchaseOrderStatus::class,
        'currency' => Currency::class,
        'subtotal' => 'decimal:2',
        'delivery_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function products()
    {
        return $this->hasMany(PoProduct::class, 'po_id');
    }

    public function bills()
    {
        return $this->hasMany(Bill::class, 'po_id');
    }
}
