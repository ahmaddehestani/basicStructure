<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Resources\AmenityResource;
use App\Models\Amenity;
use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Http\JsonResponse;

class HotelAmenityController extends ApiBaseController
{
    public function attachHotel(Hotel $hotel, Amenity $amenity): JsonResponse
    {
        $hotel->amenities()->syncWithoutDetaching([$amenity->getKey()]);
        return $this->successResponse(AmenityResource::make($amenity->load('category')), 'Amenity attached to hotel.');
    }

    public function detachHotel(Hotel $hotel, Amenity $amenity): JsonResponse
    {
        $hotel->amenities()->detach($amenity->getKey());
        return $this->successResponse([], 'Amenity detached from hotel.');
    }

    public function attachRoom(Hotel $hotel, Room $room, Amenity $amenity): JsonResponse
    {
        $room = $hotel->rooms()->whereKey($room->getKey())->firstOrFail();
        $room->amenities()->syncWithoutDetaching([$amenity->getKey()]);
        return $this->successResponse(AmenityResource::make($amenity->load('category')), 'Amenity attached to room.');
    }

    public function detachRoom(Hotel $hotel, Room $room, Amenity $amenity): JsonResponse
    {
        $room = $hotel->rooms()->whereKey($room->getKey())->firstOrFail();
        $room->amenities()->detach($amenity->getKey());
        return $this->successResponse([], 'Amenity detached from room.');
    }
}
