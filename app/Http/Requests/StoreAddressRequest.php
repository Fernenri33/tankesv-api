<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasAddressRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreAddressRequest extends FormRequest
{
    use HasAddressRules;

    public function rules(): array
    {
        return $this->addressRules();
    }
}
