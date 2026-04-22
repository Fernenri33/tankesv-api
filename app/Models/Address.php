<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'customer_id',
        'place_id',
        'url_google_maps',
        'formatted_address',
        'name_restaurant',
        'street_number',
        'neighborhood',
        'locality',
        'state',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
