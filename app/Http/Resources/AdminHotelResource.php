<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminHotelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $averageRating = $this->approved_reviews_avg_rating;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'is_hunt' => $this->is_hunt,
            'is_active' => $this->is_active,
            'is_published' => $this->is_published,
            'average_rating' => $averageRating === null ? null : round((float) $averageRating, 2),
            'city' => CityResource::make($this->whenLoaded('city')),
            'street' => AdminStreetResource::make($this->whenLoaded('street')),
        ];
    }
}
