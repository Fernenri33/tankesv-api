<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Tax;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Productos de Refrescos
        $product1 = Product::create([
            'name' => 'Refresco Cola 2L',
            'sku' => 'COLA-2L-001',
            'description' => 'Refresco cola sabor clásico',
            'img' => 'https://via.placeholder.com/300x300?text=Cola+2L',
            'subcategory_id' => 1,
            'unit_id' => 2, // Litro
            'is_active' => true,
            'qty_hand' => 100,
            'qty_reserved' => 10,
            //'case_unit' => 6,
        ]);

        $product2 = Product::create([
            'name' => 'Refresco Naranja 1L',
            'sku' => 'NARA-1L-001',
            'description' => 'Refresco sabor naranja',
            'img' => 'https://via.placeholder.com/300x300?text=Naranja+1L',
            'subcategory_id' => 1,
            'unit_id' => 2, // Litro
            'is_active' => true,
            'qty_hand' => 80,
            'qty_reserved' => 5,
            //'case_unit' => 12,
        ]);

        // Productos de Jugos
        $product3 = Product::create([
            'name' => 'Jugo Natural Naranja 500ml',
            'sku' => 'JUGO-NAR-500',
            'description' => 'Jugo recién exprimido de naranja',
            'img' => 'https://via.placeholder.com/300x300?text=Jugo+Naranja',
            'subcategory_id' => 2,
            'unit_id' => 2, // Litro
            'is_active' => true,
            'qty_hand' => 50,
            'qty_reserved' => 0,
            //'case_unit' => 20,
        ]);

        // Productos de Proteínas
        $product4 = Product::create([
            'name' => 'Pechuga de Pollo 1kg',
            'sku' => 'PECH-POL-1KG',
            'description' => 'Pechuga de pollo fresca',
            'img' => 'https://via.placeholder.com/300x300?text=Pechuga',
            'subcategory_id' => 3,
            'unit_id' => 1, // Kilogramo
            'is_active' => true,
            'qty_hand' => 30,
            'qty_reserved' => 5,
            //'case_unit' => 10,
        ]);

        // Productos de Granos
        $product5 = Product::create([
            'name' => 'Arroz Blanco 5kg',
            'sku' => 'ARR-BLA-5KG',
            'description' => 'Arroz blanco de buena calidad',
            'img' => 'https://via.placeholder.com/300x300?text=Arroz',
            'subcategory_id' => 4,
            'unit_id' => 1, // Kilogramo
            'is_active' => true,
            'qty_hand' => 200,
            'qty_reserved' => 20,
            //'case_unit' => 5,
        ]);

        // Productos de Quesos
        $product6 = Product::create([
            'name' => 'Queso Fresco 500g',
            'sku' => 'QUES-FRE-500',
            'description' => 'Queso fresco tierno',
            'img' => 'https://via.placeholder.com/300x300?text=Queso+Fresco',
            'subcategory_id' => 5,
            'unit_id' => 1, // Kilogramo
            'is_active' => true,
            'qty_hand' => 40,
            'qty_reserved' => 10,
            //'case_unit' => 20,
        ]);

        // Productos de Yogures
        $product7 = Product::create([
            'name' => 'Yogur Natural 1kg',
            'sku' => 'YOGO-NAT-1KG',
            'description' => 'Yogur natural sin azúcar',
            'img' => 'https://via.placeholder.com/300x300?text=Yogur',
            'subcategory_id' => 6,
            'unit_id' => 1, // Kilogramo
            'is_active' => true,
            'qty_hand' => 60,
            'qty_reserved' => 8,
            //'case_unit' => 12,
        ]);

        // Productos de Computadoras
        $product8 = Product::create([
            'name' => 'Laptop Dell Inspiron 15',
            'sku' => 'DELL-INS-15',
            'description' => 'Laptop Dell Inspiron 15 con procesador Intel i5',
            'img' => 'https://via.placeholder.com/300x300?text=Laptop+Dell',
            'subcategory_id' => 7,
            'unit_id' => 3, // Pieza
            'is_active' => true,
            'qty_hand' => 10,
            'qty_reserved' => 2,
            // 'case_unit' => 1,
        ]);

        // Productos de Accesorios
        $product9 = Product::create([
            'name' => 'Mouse Inalámbrico',
            'sku' => 'MOUS-INA-001',
            'description' => 'Mouse inalámbrico USB 2.4GHz',
            'img' => 'https://via.placeholder.com/300x300?text=Mouse',
            'subcategory_id' => 8,
            'unit_id' => 3, // Pieza
            'is_active' => true,
            'qty_hand' => 150,
            'qty_reserved' => 20,
            // 'case_unit' => 50,
        ]);

        // Asignar impuestos a los productos
        $iva10 = Tax::where('rate', 10.00)->first();
        $iva21 = Tax::where('rate', 21.00)->first();

        $product1->taxes()->attach($iva10);
        $product2->taxes()->attach($iva10);
        $product3->taxes()->attach($iva10);
        $product4->taxes()->attach($iva21);
        $product5->taxes()->attach($iva10);
        $product6->taxes()->attach($iva21);
        $product7->taxes()->attach($iva10);
        $product8->taxes()->attach($iva21);
        $product9->taxes()->attach($iva21);
    }
}
