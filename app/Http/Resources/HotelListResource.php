<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $rating = $this->approved_reviews_avg_rating;
        return [
            'id' => $this->id, 'name' => $this->name, 'slug' => $this->slug,
            'city' => CityResource::make($this->whenLoaded('city')),
            'province' => ProvinceResource::make($this->whenLoaded('city', fn () => $this->city->province)),
            'hotel_type' => HotelTypeResource::make($this->whenLoaded('hotelType')),
            'star_rating' => $this->star_rating, 'address' => $this->address,
            'short_description' => $this->short_description,
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'is_hunt' => (bool) $this->is_hunt,
            'average_rating' => $rating === null ? null : round((float) $rating, 2),
            'reviews_count' => $this->approved_reviews_count,
        ];
    }
}
