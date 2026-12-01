<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class HotelRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $cityId = $this->input('city_id') ?? $this->routeValue('hotel', 'city_id');

        return [
            'city_id' => [...$this->requiredForCreate(), 'integer', 'exists:cities,id'],
            'street_id' => [
                'sometimes',
                'nullable',
                'integer',
                Rule::exists('streets', 'id')->where('city_id', $cityId),
            ],
            'name' => [...$this->requiredForCreate(), 'string', 'max:180'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:200', Rule::unique('hotels', 'slug')->ignore($this->routeValue('hotel'))],
            'description' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'is_hunt' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'amenity_ids' => ['sometimes', 'array'],
            'amenity_ids.*' => ['integer', 'distinct', 'exists:amenities,id'],
        ];
    }
}
