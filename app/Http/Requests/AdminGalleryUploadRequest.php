<?php

namespace App\Http\Requests;

class AdminGalleryUploadRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $extension = strtolower((string) $this->file('file')?->getClientOriginalExtension());
        $maxSize = in_array($extension, ['mp4', 'webm', 'ogg'], true) ? 20480 : 4096;

        return [
            'gallery_category_id' => ['required', 'integer', 'exists:gallery_categories,id'],
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,mp4,webm,ogg', 'max:'.$maxSize],
        ];
    }
}
