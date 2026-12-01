<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $averageRating = $this->approved_reviews_avg_rating;

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'average_rating' => $averageRating === null ? null : round((float) $averageRating, 2),
            'city' => CityResource::make($this->whenLoaded('city')),
            'street' => StreetResource::make($this->whenLoaded('street')),
            'amenities' => AmenityResource::collection($this->whenLoaded('amenities')),
            'rooms' => RoomResource::collection($this->whenLoaded('rooms')),
            'gallery' => GalleryMediaResource::collection($this->whenLoaded('galleryMedia')),
            'policies' => HotelPolicyResource::collection($this->whenLoaded('policies')),
        ];
    }
}
