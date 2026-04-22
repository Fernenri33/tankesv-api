<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasAddressRules;

class UpdateAddressRequest extends ApiFormRequest
{
    use HasAddressRules;

    public function rules(): array
    {
        return $this->addressRules(true);
    }
}