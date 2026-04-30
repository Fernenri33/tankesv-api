<?php

namespace App\Http\Requests\Concerns;

trait HasCustomerRules
{
    protected function customerRules(bool $isUpdate = false): array
    {
        return [
            'user_id' => $isUpdate
                ? ['sometimes', 'required', 'integer', 'exists:users,id']
                : ['required', 'integer', 'exists:users,id'],

            'given_name' => $isUpdate
                ? ['sometimes', 'required', 'string', 'max:255']
                : ['required', 'string', 'max:255'],

            'family_name' => $isUpdate
                ? ['sometimes', 'required', 'string', 'max:255']
                : ['required', 'string', 'max:255'],
            'display_name' => $isUpdate
                ? ['sometimes', 'required', 'string', 'max:255']
                : ['required', 'string', 'max:255'],
            'company_name' => $isUpdate
                ? ['sometimes', 'required', 'string', 'max:255']
                : ['required', 'string', 'max:255'],
            'email' => $isUpdate
                ? ['sometimes', 'required', 'email', 'max:255']
                : ['required', 'email', 'max:255'],
            'phone' => $isUpdate
                ? ['sometimes', 'required', 'string', 'max:255']
                : ['required', 'string', 'max:255'],
        ];
    }
}
