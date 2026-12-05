<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class AttractionTypeRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => [...$this->requiredForCreate(), 'string', 'max:150'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:180', Rule::unique('attraction_types', 'slug')->ignore($this->routeValue('attraction_type'))],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
