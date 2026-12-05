<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class AdminGalleryMediaCategoryRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gallery_category_id' => ['required', 'nullable', 'integer', Rule::exists('gallery_categories', 'id')],
        ];
    }
}
