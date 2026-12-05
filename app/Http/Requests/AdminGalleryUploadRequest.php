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
            'file' => ['required_without:files', 'prohibited_with:files', 'file', new ValidMediaUpload('image')],
            'files' => ['required_without:file', 'prohibited_with:file', 'array', 'min:1'],
            'files.*' => ['file', new ValidMediaUpload('image')],
        ];
    }

    public function messages(): array
    {
        return [
            'file.valid_media_upload' => 'فایل باید رسانهٔ معتبر و مجاز با پسوند سازگار باشد و از سقف حجم همان نوع بیشتر نباشد.',
            'files.*.valid_media_upload' => 'هر تصویر باید محتوای معتبر، فرمت مجاز و پسوند سازگار داشته باشد و از سقف حجم تصویر بیشتر نباشد.',
        ];
    }
}
