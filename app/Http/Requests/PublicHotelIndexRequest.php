<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class PublicHotelIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'city_id' => ['sometimes', 'integer', 'exists:cities,id'],
            'hotel_type_id' => ['sometimes', 'integer', Rule::exists('hotel_types', 'id')->where('is_active', true)],
            'is_hunt' => ['sometimes', 'boolean'],
            'meal_plan' => ['sometimes', 'string', 'max:150'],
        ]);
    }
}
