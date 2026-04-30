<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create([
            'name' => 'Bebidas',
            'description' => 'Bebidas varias',
            'img' => 'https://via.placeholder.com/300x300?text=Bebidas',
        ]);

        Category::create([
            'name' => 'Alimentos',
            'description' => 'Productos alimenticios',
            'img' => 'https://via.placeholder.com/300x300?text=Alimentos',
        ]);

        Category::create([
            'name' => 'Lácteos',
            'description' => 'Productos lácteos',
            'img' => 'https://via.placeholder.com/300x300?text=Lácteos',
        ]);

        Category::create([
            'name' => 'Electrónica',
            'description' => 'Artículos electrónicos',
            'img' => 'https://via.placeholder.com/300x300?text=Electrónica',
        ]);
    }
}
