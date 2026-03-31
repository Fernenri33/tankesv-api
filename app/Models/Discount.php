<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = [
        'name',
        'is_active',
        'type',
        'value',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'value' => 'decimal:2',
    ];

    // Scope para discounts activos
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Método para calcular descuento
    public function calculateDiscount($amount)
    {
        if (!$this->is_active) {
            return 0;
        }

        if ($this->type === 'percentage') {
            return ($amount * $this->value) / 100;
        } elseif ($this->type === 'fixed') {
            return min($this->value, $amount); // No más que el amount
        }

        return 0;
    }
}
