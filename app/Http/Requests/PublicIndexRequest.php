<?php

namespace App\Http\Requests;

class PublicIndexRequest extends PublicPaginationRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'q' => ['sometimes', 'string', 'max:150'],
        ]);
    }
}
