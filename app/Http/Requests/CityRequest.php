<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class CityRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'province_id' => [...$this->requiredForCreate(), 'integer', 'exists:provinces,id'],
            'name' => [...$this->requiredForCreate(), 'string', 'max:150'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:180', Rule::unique('cities', 'slug')->ignore($this->routeValue('city'))],
            'description' => ['sometimes', 'nullable', 'string'],
            'short_description' => ['sometimes', 'nullable', 'string', 'max:500'],
            'is_featured_homepage' => ['sometimes', 'boolean'],
            'is_featured_blog' => ['sometimes', 'boolean'],
            'homepage_sort_order' => ['sometimes', 'integer', 'min:0'],
            'blog_sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
