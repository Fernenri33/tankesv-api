<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'sku' => $this->sku,
            'description' => $this->description,
            'img' => $this->img,
            'is_active' => $this->is_active,
            'qty_hand' => $this->qty_hand,
            'qty_reserved' => $this->qty_reserved,
            // 'case_unit' => $this->case_unit,

            'unit' => [
                'id' => $this->unit?->id,
                'name' => $this->unit?->name,
            ],

            'subcategory' => [
                'id' => $this->subcategory?->id,
                'name' => $this->subcategory?->name,
            ],

            'taxes' => $this->taxes->map(fn ($tax) => [
                'id' => $tax->id,
                'name' => $tax->name,
                'rate' => $tax->rate,
            ]),
        ];
    }
}