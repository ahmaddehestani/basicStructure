<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class StreetRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $cityId = $this->input('city_id') ?? $this->routeValue('street', 'city_id');

        return [
            'city_id' => [...$this->requiredForCreate(), 'integer', 'exists:cities,id'],
            'name' => [
                ...$this->requiredForCreate(),
                'string',
                'max:180',
                Rule::unique('streets', 'name')->where('city_id', $cityId)->ignore($this->routeValue('street')),
            ],
        ];
    }
}
