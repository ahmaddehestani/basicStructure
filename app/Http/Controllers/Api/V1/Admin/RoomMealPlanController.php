<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\RoomMealPlanRequest;
use App\Http\Resources\AdminRoomMealPlanResource;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomMealPlan;
use Illuminate\Http\JsonResponse;

class RoomMealPlanController extends ApiBaseController
{
    private function scopedRoom(Hotel $hotel, Room $room): Room
    {
        return $hotel->rooms()->whereKey($room->getKey())->firstOrFail();
    }

    public function index(Hotel $hotel, Room $room): JsonResponse
    {
        $plans = $this->scopedRoom($hotel, $room)->mealPlans()->orderBy('id')->paginate(20);
        return $this->paginatedResponse(AdminRoomMealPlanResource::collection($plans), 'Meal plans retrieved successfully.');
    }

    public function store(RoomMealPlanRequest $request, Hotel $hotel, Room $room): JsonResponse
    {
        $plan = $this->scopedRoom($hotel, $room)->mealPlans()->create($request->safe()->only(['name', 'description']));
        return $this->successResponse(AdminRoomMealPlanResource::make($plan), 'Meal plan created successfully.', 201);
    }

    public function show(Hotel $hotel, Room $room, RoomMealPlan $mealPlan): JsonResponse
    {
        $plan = $this->scopedRoom($hotel, $room)->mealPlans()->whereKey($mealPlan->getKey())->firstOrFail();
        return $this->successResponse(AdminRoomMealPlanResource::make($plan), 'Meal plan retrieved successfully.');
    }

    public function update(RoomMealPlanRequest $request, Hotel $hotel, Room $room, RoomMealPlan $mealPlan): JsonResponse
    {
        $plan = $this->scopedRoom($hotel, $room)->mealPlans()->whereKey($mealPlan->getKey())->firstOrFail();
        $plan->update($request->safe()->only(['name', 'description']));
        return $this->successResponse(AdminRoomMealPlanResource::make($plan->refresh()), 'Meal plan updated successfully.');
    }

    public function destroy(Hotel $hotel, Room $room, RoomMealPlan $mealPlan): JsonResponse
    {
        $this->scopedRoom($hotel, $room)->mealPlans()->whereKey($mealPlan->getKey())->firstOrFail()->delete();
        return $this->successResponse([], 'Meal plan deleted successfully.');
    }
}
