<?php

namespace App\Models;

use App\Enums\BillStatus;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'supplier_id',
        'po_id',
        'currency',
        'subtotal',
        'delivery_amount',
        'tax_amount',
        'discount_amount',
        'total',
        'status',
    ];

    protected $casts = [
        'status' => BillStatus::class,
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

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id');
    }

    public function products()
    {
        return $this->hasMany(BillsProducts::class, 'bill_id');
    }
}
