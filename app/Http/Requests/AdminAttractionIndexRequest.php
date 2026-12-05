<?php

namespace App\Http\Requests;

class AdminAttractionIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'city_id' => ['sometimes', 'integer', 'min:1'],
            'attraction_type_id' => ['sometimes', 'integer', 'min:1'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
