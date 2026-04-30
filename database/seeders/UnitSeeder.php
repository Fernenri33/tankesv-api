<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        Unit::create([
            'name' => 'Kilogramo',
            'description' => 'Unidad de peso en kilogramos',
        ]);

        Unit::create([
            'name' => 'Litro',
            'description' => 'Unidad de volumen en litros',
        ]);

        Unit::create([
            'name' => 'Pieza',
            'description' => 'Unidad de cantidad por pieza',
        ]);

        Unit::create([
            'name' => 'Caja',
            'description' => 'Unidad de cantidad por caja',
        ]);

        Unit::create([
            'name' => 'Metro',
            'description' => 'Unidad de longitud en metros',
        ]);
    }
}
