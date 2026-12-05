<?php

namespace App\Http\Requests;

class HotelAttractionRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'distance_meters' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:4294967295'],
            'drive_minutes' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:4294967295'],
            'walk_minutes' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:4294967295'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
