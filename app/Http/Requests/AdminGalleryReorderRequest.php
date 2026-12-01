<?php

namespace App\Http\Requests;

class AdminGalleryReorderRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'media' => ['required', 'array', 'min:1'],
            'media.*.id' => ['required', 'integer', 'distinct'],
            'media.*.sort_order' => ['required', 'integer', 'min:0', 'max:4294967295'],
        ];
    }
}
