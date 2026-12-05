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
            'full_name' => $this->full_name,
            'short_description' => $this->short_description,
            'star_rating' => $this->star_rating,
            'address' => $this->address,
            'year_built' => $this->year_built,
            'year_renovated' => $this->year_renovated,
            'floor_count' => $this->floor_count,
            'total_rooms' => $this->total_rooms,
            'check_in_time' => $this->check_in_time ? substr((string) $this->check_in_time, 0, 5) : null,
            'check_out_time' => $this->check_out_time ? substr((string) $this->check_out_time, 0, 5) : null,
            'is_hunt' => (bool) $this->is_hunt,
            'average_rating' => $averageRating === null ? null : round((float) $averageRating, 2),
            'city' => CityResource::make($this->whenLoaded('city')),
            'province' => ProvinceResource::make($this->whenLoaded('city', fn () => $this->city->province)),
            'hotel_type' => HotelTypeResource::make($this->whenLoaded('hotelType')),
            'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia')),
            'intro_video' => MediaResource::make($this->whenLoaded('introVideoMedia')),
            'street' => StreetResource::make($this->whenLoaded('street')),
            'amenities' => AmenityResource::collection($this->whenLoaded('amenities')),
            'rooms' => RoomResource::collection($this->whenLoaded('rooms')),
            'gallery' => GalleryMediaResource::collection($this->whenLoaded('sharedGalleryMedia')),
            'policies' => HotelPolicyResource::collection($this->whenLoaded('policies')),
            'attractions' => AttractionResource::collection($this->whenLoaded('attractions')),
        ];
    }
}
