<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CouponCode extends Model
{
    protected $fillable = [
        'code',
        'name',
        'is_active',
        'type',
        'value',
        'min_subtotal',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'value' => 'decimal:2',
        'min_subtotal' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    // Relación con carts que usan este coupon
    public function carts()
    {
        return $this->hasMany(Cart::class, 'coupon_code');
    }

    // Scope para coupons activos
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where(function ($q) {
                         $q->whereNull('starts_at')
                           ->orWhere('starts_at', '<=', now());
                     })
                     ->where(function ($q) {
                         $q->whereNull('ends_at')
                           ->orWhere('ends_at', '>=', now());
                     });
    }

    // Método para calcular descuento
    public function calculateDiscount($subtotal)
    {
        if (!$this->isApplicable($subtotal)) {
            return 0;
        }

        if ($this->type === 'percentage') {
            return ($subtotal * $this->value) / 100;
        } elseif ($this->type === 'fixed') {
            return min($this->value, $subtotal); // No más que el subtotal
        }

        return 0;
    }

    // Verificar si el coupon es aplicable
    public function isApplicable($subtotal)
    {
        return $this->is_active &&
               ($this->min_subtotal === null || $subtotal >= $this->min_subtotal) &&
               ($this->starts_at === null || $this->starts_at <= now()) &&
               ($this->ends_at === null || $this->ends_at >= now());
    }
}
