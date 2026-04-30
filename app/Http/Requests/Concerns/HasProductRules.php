<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait HasProductRules
{
    protected function productRules(bool $isUpdate = false): array
    {
        $required = $isUpdate ? ['sometimes', 'required'] : ['required'];

        return [
            'name' => [
                ...$required,
                'string',
                'max:255',
            ],

            'sku' => [
                ...$required,
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($this->route('product')),
            ],

            'description' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'string',
            ],

            'img' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'string', // o 'url' si aplica
                'max:255',
            ],

            'subcategory_id' => [
                ...$required,
                'integer',
                'exists:subcategories,id',
            ],

            'unit_id' => [
                ...$required,
                'integer',
                'exists:units,id',
            ],

            'is_active' => [
                $isUpdate ? 'sometimes' : 'boolean',
                'boolean',
            ],

            'qty_hand' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'integer',
                'min:0',
            ],

            'qty_reserved' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'integer',
                'min:0',
            ],

            'case_unit' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'integer',
                'min:1',
            ],

            // Para relación many-to-many (opcional)
            'taxes' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'array',
            ],

            'taxes.*' => [
                'integer',
                'exists:taxes,id',
            ],
        ];
    }
}
