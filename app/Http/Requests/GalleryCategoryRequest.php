<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class GalleryCategoryRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [...$this->requiredForCreate(), 'string', 'max:150'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:180', Rule::unique('gallery_categories', 'slug')->ignore($this->routeValue('category') ?? $this->routeValue('gallery_category'))],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
