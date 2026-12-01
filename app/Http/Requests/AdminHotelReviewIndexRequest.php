<?php

namespace App\Http\Requests;

class AdminHotelReviewIndexRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'is_approved' => ['sometimes', 'boolean'],
        ];
    }
}
