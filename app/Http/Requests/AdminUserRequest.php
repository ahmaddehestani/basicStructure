<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class AdminUserRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->routeValue('user');

        return [
            'name' => array_merge($this->requiredForCreate(), ['string', 'max:255']),
            'email' => array_merge($this->requiredForCreate(), [
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ]),
            'password' => $this->isMethod('POST')
                ? ['required', 'string', 'min:12', 'confirmed']
                : ['prohibited'],
            'role' => ['prohibited'],
            'roles' => ['prohibited'],
            'permissions' => ['prohibited'],
        ];
    }
}
