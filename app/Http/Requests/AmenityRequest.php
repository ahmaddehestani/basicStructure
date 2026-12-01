<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class AmenityRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amenity_category_id' => [...$this->requiredForCreate(), 'integer', 'exists:amenity_categories,id'],
            'name' => [...$this->requiredForCreate(), 'string', 'max:150'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:180', Rule::unique('amenities', 'slug')->ignore($this->routeValue('amenity'))],
        ];
    }
}
