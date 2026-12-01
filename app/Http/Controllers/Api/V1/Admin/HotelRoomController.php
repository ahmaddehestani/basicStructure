<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\RoomRequest;
use App\Http\Resources\RoomResource;
use App\Models\Hotel;
use App\Models\Room;
use Illuminate\Http\JsonResponse;

class HotelRoomController extends ApiBaseController
{
    public function index(Hotel $hotel): JsonResponse
    {
        $rooms = $hotel->rooms()->with(['amenities.category', 'mealPlans'])->orderBy('id')->paginate(20);
        return $this->paginatedResponse(RoomResource::collection($rooms), 'Rooms retrieved successfully.');
    }

    public function store(RoomRequest $request, Hotel $hotel): JsonResponse
    {
        $data = $request->validated();
        $amenityIds = $data['amenity_ids'] ?? [];
        unset($data['hotel_id'], $data['amenity_ids']);
        $room = $hotel->rooms()->create($data);
        $room->amenities()->sync($amenityIds);
        return $this->successResponse(RoomResource::make($room->load(['amenities.category', 'mealPlans'])), 'Room created successfully.', 201);
    }

    public function show(Hotel $hotel, Room $room): JsonResponse
    {
        $room = $hotel->rooms()->whereKey($room->getKey())->with(['amenities.category', 'mealPlans'])->firstOrFail();
        return $this->successResponse(RoomResource::make($room), 'Room retrieved successfully.');
    }

    public function update(RoomRequest $request, Hotel $hotel, Room $room): JsonResponse
    {
        $room = $hotel->rooms()->whereKey($room->getKey())->firstOrFail();
        $data = $request->validated();
        $amenityIds = $data['amenity_ids'] ?? null;
        unset($data['hotel_id'], $data['amenity_ids']);
        $room->update($data);
        if ($amenityIds !== null) $room->amenities()->sync($amenityIds);
        return $this->successResponse(RoomResource::make($room->refresh()->load(['amenities.category', 'mealPlans'])), 'Room updated successfully.');
    }

    public function destroy(Hotel $hotel, Room $room): JsonResponse
    {
        $hotel->rooms()->whereKey($room->getKey())->firstOrFail()->delete();
        return $this->successResponse([], 'Room deleted successfully.');
    }
}
