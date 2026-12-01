<?php

namespace App\Http\Requests;

class PublicHotelIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'city_id' => ['sometimes', 'integer', 'exists:cities,id'],
            'is_hunt' => ['sometimes', 'boolean'],
            'meal_plan' => ['sometimes', 'string', 'max:150'],
        ]);
    }
}
