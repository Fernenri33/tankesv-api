<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasCustomerRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    use HasCustomerRules;

    public function rules (): array{
        return $this->customerRules();
    }
}
