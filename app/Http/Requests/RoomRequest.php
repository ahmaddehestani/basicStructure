<?php

namespace App\Http\Requests;

use App\Models\Hotel;

class RoomRequest extends ApiFormRequest
{
    protected function prepareForValidation(): void
    {
        $hotel = $this->route('hotel');
        if ($hotel instanceof Hotel) {
            $this->merge(['hotel_id' => $hotel->getKey()]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hotel_id' => [...$this->requiredForCreate(), 'integer', 'exists:hotels,id'],
            'name' => [...$this->requiredForCreate(), 'string', 'max:150'],
            'description' => ['sometimes', 'nullable', 'string', 'max:10000'],
            'base_capacity' => [...$this->requiredForCreate(), 'integer', 'min:1', 'max:65535'],
            'extra_capacity' => ['sometimes', 'integer', 'min:0', 'max:65535'],
            'amenity_ids' => ['sometimes', 'array'],
            'amenity_ids.*' => ['integer', 'distinct', 'exists:amenities,id'],
        ];
    }
}
