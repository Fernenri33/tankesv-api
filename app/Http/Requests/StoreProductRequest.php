<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasProductRules;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    use HasProductRules;
    public function rules(): array
    {
        return $this->productRules();
    }
}
