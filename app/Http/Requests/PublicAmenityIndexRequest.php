<?php

namespace App\Http\Requests;

class PublicAmenityIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'category_id' => ['sometimes', 'integer', 'exists:amenity_categories,id'],
        ]);
    }
}
