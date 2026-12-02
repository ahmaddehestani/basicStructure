<?php

namespace App\Http\Requests;

class PublicCityIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'is_featured_homepage' => ['sometimes', 'boolean'],
            'is_featured_blog' => ['sometimes', 'boolean'],
        ]);
    }
}
