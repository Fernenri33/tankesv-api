<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;
use App\Enums\BillStatus;

trait HasBillRules
{
    protected function billRules(bool $isUpdate = false): array
    {
        $required = $isUpdate ? ['sometimes', 'required'] : ['required'];

        return [
            'supplier_id' => [
                ...$required,
                'integer',
                'exists:suppliers,id',
            ],

            'po_id' => [
                ...$required,
                'integer',
                'exists:purchase_orders,id',
            ],

            'currency' => [
                ...$required,
                Rule::in(['USD','MXN','COP','PEN','CLP','ARS']), // ajusta según tu enum real
            ],

            'subtotal' => [
                ...$required,
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'delivery_amount' => [
                $isUpdate ? 'sometimes' : 'nullable',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'tax_amount' => [
                ...$required,
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'discount_amount' => [
                ...$required,
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'total' => [
                ...$required,
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'status' => [
                ...$required,
                Rule::enum(BillStatus::class),
            ],
        ];
    }
}