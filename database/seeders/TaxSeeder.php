<?php

namespace Database\Seeders;

use App\Models\Tax;
use Illuminate\Database\Seeder;

class TaxSeeder extends Seeder
{
    public function run(): void
    {
        Tax::create([
            'name' => 'IVA 5%',
            'type' => 'percentage',
            'rate' => 5.00,
            'description' => 'Impuesto al Valor Agregado 5%',
            'is_active' => true,
        ]);

        Tax::create([
            'name' => 'IVA 10%',
            'type' => 'percentage',
            'rate' => 10.00,
            'description' => 'Impuesto al Valor Agregado 10%',
            'is_active' => true,
        ]);

        Tax::create([
            'name' => 'IVA 21%',
            'type' => 'percentage',
            'rate' => 21.00,
            'description' => 'Impuesto al Valor Agregado 21%',
            'is_active' => true,
        ]);

        Tax::create([
            'name' => 'Sin Impuesto',
            'type' => 'percentage',
            'rate' => 0.00,
            'description' => 'Producto sin impuesto aplicado',
            'is_active' => true,
        ]);
    }
}
