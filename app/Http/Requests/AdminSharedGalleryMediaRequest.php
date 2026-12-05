<?php

namespace App\Http\Requests;

class AdminSharedGalleryMediaRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'gallery_category_id' => ['sometimes', 'nullable', 'integer', 'exists:gallery_categories,id'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
