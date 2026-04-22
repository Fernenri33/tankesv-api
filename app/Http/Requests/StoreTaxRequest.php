<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasTaxRules;
use Illuminate\Contracts\Validation\Validator;

class StoreTaxRequest extends ApiFormRequest
{
    use HasTaxRules;

    public function rules(): array
    {
        return $this->taxRules();
    }

    public function withValidator(Validator $validator): void
    {
        $validator->sometimes('rate', ['max:100'], function ($input) {
            return $input->type === 'percentage';
        });
    }
}