<?php

namespace App\Http\Requests;

class AttractionRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => [...$this->requiredForCreate(), 'string', 'max:255'],
            'city_id' => [...$this->requiredForCreate(), 'integer', 'exists:cities,id'],
            'attraction_type_id' => [...$this->requiredForCreate(), 'integer', 'exists:attraction_types,id'],
            'address' => ['sometimes', 'nullable', 'string'],
            'description' => ['sometimes', 'nullable', 'string'],
            'is_active' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
