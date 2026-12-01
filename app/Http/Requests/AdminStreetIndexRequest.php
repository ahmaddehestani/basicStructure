<?php

namespace App\Http\Requests;

class AdminStreetIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'city_id' => ['sometimes', 'integer', 'exists:cities,id'],
        ]);
    }
}
