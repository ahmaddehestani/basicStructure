<?php

namespace App\Http\Requests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

abstract class ApiFormRequest extends FormRequest
{
    protected function requiredForCreate(): array
    {
        return $this->isMethod('POST') ? ['required'] : ['sometimes', 'required'];
    }

    protected function routeValue(string $parameter, ?string $attribute = null): mixed
    {
        $value = $this->route($parameter);

        if ($value instanceof Model) {
            return $attribute === null ? $value->getKey() : $value->getAttribute($attribute);
        }

        return $attribute === null ? $value : null;
    }
}
