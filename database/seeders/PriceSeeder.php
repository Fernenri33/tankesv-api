<?php

namespace Database\Seeders;

use App\Models\Price;
use App\Models\Product;
use Illuminate\Database\Seeder;

class PriceSeeder extends Seeder
{
    public function run(): void
    {
        // Precios para Refresco Cola 2L
        Price::create([
            'product_id' => 1,
            'discount_id' => null,
            'price' => 2.50,
            'qty' => 1,
            'case_type' => false,
        ]);

        Price::create([
            'product_id' => 1,
            'discount_id' => null,
            'price' => 13.50,
            'qty' => 6,
            'case_type' => true,
        ]);

        // Precios para Refresco Naranja 1L
        Price::create([
            'product_id' => 2,
            'discount_id' => null,
            'price' => 1.80,
            'qty' => 1,
            'case_type' => false,
        ]);

        Price::create([
            'product_id' => 2,
            'discount_id' => null,
            'price' => 18.00,
            'qty' => 12,
            'case_type' => true,
        ]);

        // Precios para Jugo Natural Naranja
        Price::create([
            'product_id' => 3,
            'discount_id' => null,
            'price' => 3.50,
            'qty' => 1,
            'case_type' => false,
        ]);

        // Precios para Pechuga de Pollo
        Price::create([
            'product_id' => 4,
            'discount_id' => null,
            'price' => 8.99,
            'qty' => 1,
            'case_type' => false,
        ]);

        Price::create([
            'product_id' => 4,
            'discount_id' => null,
            'price' => 79.90,
            'qty' => 10,
            'case_type' => true,
        ]);

        // Precios para Arroz Blanco
        Price::create([
            'product_id' => 5,
            'discount_id' => null,
            'price' => 3.50,
            'qty' => 1,
            'case_type' => false,
        ]);

        Price::create([
            'product_id' => 5,
            'discount_id' => null,
            'price' => 16.50,
            'qty' => 5,
            'case_type' => true,
        ]);

        // Precios para Queso Fresco
        Price::create([
            'product_id' => 6,
            'discount_id' => null,
            'price' => 6.50,
            'qty' => 1,
            'case_type' => false,
        ]);

        // Precios para Yogur Natural
        Price::create([
            'product_id' => 7,
            'discount_id' => null,
            'price' => 5.00,
            'qty' => 1,
            'case_type' => false,
        ]);

        Price::create([
            'product_id' => 7,
            'discount_id' => null,
            'price' => 54.00,
            'qty' => 12,
            'case_type' => true,
        ]);

        // Precios para Laptop Dell
        Price::create([
            'product_id' => 8,
            'discount_id' => null,
            'price' => 699.99,
            'qty' => 1,
            'case_type' => false,
        ]);

        // Precios para Mouse Inalámbrico
        Price::create([
            'product_id' => 9,
            'discount_id' => null,
            'price' => 12.99,
            'qty' => 1,
            'case_type' => false,
        ]);

        Price::create([
            'product_id' => 9,
            'discount_id' => null,
            'price' => 599.99,
            'qty' => 50,
            'case_type' => true,
        ]);
    }
}
