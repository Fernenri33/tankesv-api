<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Rule;

trait HasTaxRules
{
    protected function taxRules(bool $isUpdate = false): array
    {
        return [
            'name' => $isUpdate
                ? ['sometimes', 'required', 'string', 'max:255']
                : ['required', 'string', 'max:255'],

            'type' => $isUpdate
                ? ['sometimes', 'required', Rule::in(['percentage', 'fixed'])]
                : ['required', Rule::in(['percentage', 'fixed'])],

            'rate' => $isUpdate
                ? ['sometimes', 'required', 'numeric', 'min:0']
                : ['required', 'numeric', 'min:0'],

            'description' => $isUpdate
                ? ['sometimes', 'nullable', 'string']
                : ['nullable', 'string'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}