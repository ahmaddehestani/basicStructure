<?php

namespace App\Http\Requests;

class AdminHotelIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'city_id' => ['sometimes', 'integer', 'exists:cities,id'],
            'is_hunt' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
        ]);
    }
}
