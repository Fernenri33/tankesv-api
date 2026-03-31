<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillProduct extends Model
{
    use SoftDeletes;

    protected $table = 'bills_products';

    protected $fillable = [
        'product_id',
        'bill_id',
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
        'qty' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class, 'bill_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function billProductTaxes(): HasMany
    {
        return $this->hasMany(BillProductTax::class, 'bill_product_id');
    }

    public function taxes(): BelongsToMany
    {
        return $this->belongsToMany(
            Tax::class,
            'bill_product_taxes',
            'bill_product_id',
            'tax_id'
        )->withPivot('applied_amount')
         ->withTimestamps();
    }
}