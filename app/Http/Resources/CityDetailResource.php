<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CityDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return CityResource::make($this->resource)->toArray($request) + ['description' => $this->description];
    }
}
