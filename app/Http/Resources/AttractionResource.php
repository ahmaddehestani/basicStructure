<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttractionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address' => $this->address,
            'description' => $this->description,
            'city' => CityResource::make($this->whenLoaded('city')),
            'type' => AttractionTypeResource::make($this->whenLoaded('type')),
            'distance_meters' => $this->whenPivotLoaded('attraction_hotel', fn () => $this->pivot->distance_meters),
            'distance_kilometers' => $this->whenPivotLoaded('attraction_hotel', fn () => $this->pivot->distance_meters === null ? null : $this->pivot->distance_meters / 1000),
            'drive_minutes' => $this->whenPivotLoaded('attraction_hotel', fn () => $this->pivot->drive_minutes),
            'walk_minutes' => $this->whenPivotLoaded('attraction_hotel', fn () => $this->pivot->walk_minutes),
            'sort_order' => $this->whenPivotLoaded('attraction_hotel', fn () => $this->pivot->sort_order),
        ];
    }
}
