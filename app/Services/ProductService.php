<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function create(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $taxes = $data['taxes'] ?? [];
            unset($data['taxes']);

            $product = Product::create($data);

            if (! empty($taxes)) {
                $product->taxes()->sync($taxes);
            }

            return $product->load(['unit', 'subcategory', 'taxes']);
        });
    }

    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $taxes = $data['taxes'] ?? null;
            unset($data['taxes']);

            $product->update($data);

            if ($taxes !== null) {
                $product->taxes()->sync($taxes);
            }

            return $product->load(['unit', 'subcategory', 'taxes']);
        });
    }

    public function delete(Product $product): void
    {
        DB::transaction(function () use ($product) {
            $product->taxes()->detach();
            $product->delete();
        });
    }
}