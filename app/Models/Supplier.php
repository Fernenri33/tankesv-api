<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'given_name',
        'family_name',
        'display_name',
        'company_name',
        'email',
        'phone',
    ];

    protected $casts = [
        'name' => 'string',
    ];

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'supplier_id', 'id');
    }

    public function bills()
    {
        return $this->hasMany(Bill::class, 'supplier_id', 'id');
    }
}
