<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'sku',
        'description',
        'img',
        'subcategory_id',
        'unit_id',
        'is_active',
        'qty_hand',
        'qty_reserved',
        'case_unit',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'qty_hand' => 'integer',
        'qty_reserved' => 'integer',
        'case_unit' => 'integer',
    ];
 
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class, 'subcategory_id', 'id');
    }

    public function prices()
    {
        return $this->hasMany(Price::class, 'product_id');
    }

    public function taxes()
    {
        return $this->belongsToMany(Tax::class, 'product_taxes');
    }
}
