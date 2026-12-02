<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class HotelTypeRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => [...$this->requiredForCreate(), 'string', 'max:150'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:180', Rule::unique('hotel_types', 'slug')->ignore($this->routeValue('hotelType'))],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
