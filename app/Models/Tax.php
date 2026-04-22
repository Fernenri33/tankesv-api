<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tax extends Model
{
    use SoftDeletes;

    protected $table = 'taxes';

    protected $fillable = [
        'name',
        'type',
        'rate',
        'description',
        'is_active',
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_taxes');
    }
    
    public function productTaxes(): HasMany
    {
        return $this->hasMany(ProductTax::class, 'tax_id');
    }

    public function poProductTaxes(): HasMany
    {
        return $this->hasMany(PoProductTax::class, 'tax_id');
    }

    public function soProductTaxes(): HasMany
    {
        return $this->hasMany(SoProductTax::class, 'tax_id');
    }

    public function invoiceProductTaxes(): HasMany
    {
        return $this->hasMany(InvoiceProductTax::class, 'tax_id');
    }

    public function billProductTaxes(): HasMany
    {
        return $this->hasMany(BillProductTax::class, 'tax_id');
    }
}