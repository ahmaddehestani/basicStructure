<?php

namespace App\Http\Requests;

use App\Rules\ValidMediaUpload;

class AdminPresentationMediaRequest extends ApiFormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $type = $this->routeIs('api.v1.admin.hotels.intro-video.store') ? 'video' : 'image';

        return ['file' => ['required', 'file', new ValidMediaUpload($type)]];
    }
}
