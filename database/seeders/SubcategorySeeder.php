<?php

namespace Database\Seeders;

use App\Models\Subcategory;
use Illuminate\Database\Seeder;

class SubcategorySeeder extends Seeder
{
    public function run(): void
    {
        // Subcategorías para Bebidas (ID 1)
        Subcategory::create([
            'name' => 'Refrescos',
            'description' => 'Bebidas refrescantes',
            'img' => 'https://via.placeholder.com/300x300?text=Refrescos',
            'category_id' => 1,
        ]);

        Subcategory::create([
            'name' => 'Jugos Naturales',
            'description' => 'Jugos exprimidos',
            'img' => 'https://via.placeholder.com/300x300?text=Jugos',
            'category_id' => 1,
        ]);

        // Subcategorías para Alimentos (ID 2)
        Subcategory::create([
            'name' => 'Proteínas',
            'description' => 'Alimentos ricos en proteína',
            'img' => 'https://via.placeholder.com/300x300?text=Proteínas',
            'category_id' => 2,
        ]);

        Subcategory::create([
            'name' => 'Granos',
            'description' => 'Arroz, maíz y otros granos',
            'img' => 'https://via.placeholder.com/300x300?text=Granos',
            'category_id' => 2,
        ]);

        // Subcategorías para Lácteos (ID 3)
        Subcategory::create([
            'name' => 'Quesos',
            'description' => 'Variedad de quesos',
            'img' => 'https://via.placeholder.com/300x300?text=Quesos',
            'category_id' => 3,
        ]);

        Subcategory::create([
            'name' => 'Yogures',
            'description' => 'Yogures y derivados',
            'img' => 'https://via.placeholder.com/300x300?text=Yogures',
            'category_id' => 3,
        ]);

        // Subcategorías para Electrónica (ID 4)
        Subcategory::create([
            'name' => 'Computadoras',
            'description' => 'Laptops y computadoras de escritorio',
            'img' => 'https://via.placeholder.com/300x300?text=Computadoras',
            'category_id' => 4,
        ]);

        Subcategory::create([
            'name' => 'Accesorios',
            'description' => 'Accesorios electrónicos varios',
            'img' => 'https://via.placeholder.com/300x300?text=Accesorios',
            'category_id' => 4,
        ]);
    }
}
