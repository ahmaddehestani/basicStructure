<?php

namespace App\Http\Requests;

use App\Models\Hotel;
class HotelPolicyRequest extends ApiFormRequest
{
    protected function prepareForValidation(): void
    {
        $hotel = $this->route('hotel');
        if ($hotel instanceof Hotel) {
            $this->merge(['hotel_id' => $hotel->getKey()]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hotel_id' => [...$this->requiredForCreate(), 'integer', 'exists:hotels,id'],
            'title' => [...$this->requiredForCreate(), 'string', 'max:180'],
            'body' => [...$this->requiredForCreate(), 'string', 'max:10000'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:65535'],
        ];
    }
}
