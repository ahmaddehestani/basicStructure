<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminAttractionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id, 'name' => $this->name, 'city_id' => $this->city_id,
            'attraction_type_id' => $this->attraction_type_id, 'address' => $this->address,
            'description' => $this->description, 'is_active' => $this->is_active,
            'sort_order' => $this->sort_order, 'created_at' => $this->created_at, 'updated_at' => $this->updated_at,
            'city' => CityResource::make($this->whenLoaded('city')),
            'type' => AdminAttractionTypeResource::make($this->whenLoaded('type')),
        ];
    }
}
