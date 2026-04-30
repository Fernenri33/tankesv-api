<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\HasBillRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBillRequest extends FormRequest
{
    use HasBillRules;

    public function rules():array{
        return $this->billRules();
    }
}
