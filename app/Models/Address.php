<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'customer_id',
        'place_id',
        'url_google_maps',
        'formatted_address',
        'name_restarant',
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
