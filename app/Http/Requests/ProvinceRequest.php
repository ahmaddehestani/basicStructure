<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class ProvinceRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => [...$this->requiredForCreate(), 'string', 'max:150'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:180', Rule::unique('provinces', 'slug')->ignore($this->routeValue('province'))],
            'description' => ['sometimes', 'nullable', 'string'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
