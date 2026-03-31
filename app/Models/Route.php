<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
        'name',
    ];
    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'route_id');
    }
}
