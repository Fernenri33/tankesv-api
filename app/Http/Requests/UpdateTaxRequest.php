<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasTaxRules;
use Illuminate\Contracts\Validation\Validator;

class UpdateTaxRequest extends ApiFormRequest
{
    use HasTaxRules;

    public function rules(): array
    {
        return $this->taxRules(true);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->sometimes('rate', ['max:100'], function ($input) {
            $tax = $this->route('tax');
            $type = $input->type ?? $tax?->type;

            return $type === 'percentage';
        });
    }
}