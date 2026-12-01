<?php

namespace App\Http\Requests;

class UpdateHotelReviewRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_approved' => ['sometimes', 'boolean'],
            'manager_reply' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ];
    }
}
