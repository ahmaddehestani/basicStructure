<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class CityRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [...$this->requiredForCreate(), 'string', 'max:150'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:180', Rule::unique('cities', 'slug')->ignore($this->routeValue('city'))],
        ];
    }
}
