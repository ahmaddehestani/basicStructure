<?php

namespace App\Http\Requests;

use App\Rules\ValidMediaUpload;

class AdminGalleryUploadRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gallery_category_id' => ['required', 'integer', 'exists:gallery_categories,id'],
            'file' => ['required', 'file', new ValidMediaUpload],
        ];
    }

    public function messages(): array
    {
        return [
            'file.valid_media_upload' => 'فایل باید رسانهٔ معتبر و مجاز با پسوند سازگار باشد و از سقف حجم همان نوع بیشتر نباشد.',
        ];
    }
}
