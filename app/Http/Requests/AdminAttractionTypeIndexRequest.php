<?php

namespace App\Http\Requests;

class AdminAttractionTypeIndexRequest extends PublicIndexRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), ['is_active' => ['sometimes', 'boolean']]);
    }
}
