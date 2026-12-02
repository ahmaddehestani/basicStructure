<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\HotelTypeRequest;
use App\Http\Requests\PublicIndexRequest;
use App\Http\Resources\AdminHotelTypeResource;
use App\Models\HotelType;
use Illuminate\Http\JsonResponse;

class HotelTypeController extends ApiBaseController
{
    public function index(PublicIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = HotelType::query()->orderBy('sort_order')->orderBy('name');
        if (isset($filters['q'])) $query->where('name', 'like', '%'.$filters['q'].'%');
        return $this->paginatedResponse(AdminHotelTypeResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Hotel types retrieved successfully.');
    }

    public function store(HotelTypeRequest $request): JsonResponse
    {
        return $this->successResponse(AdminHotelTypeResource::make(HotelType::query()->create($request->validated())), 'Hotel type created successfully.', 201);
    }

    public function show(HotelType $hotelType): JsonResponse
    {
        return $this->successResponse(AdminHotelTypeResource::make($hotelType), 'Hotel type retrieved successfully.');
    }

    public function update(HotelTypeRequest $request, HotelType $hotelType): JsonResponse
    {
        $hotelType->update($request->validated());
        return $this->successResponse(AdminHotelTypeResource::make($hotelType->refresh()), 'Hotel type updated successfully.');
    }

    public function destroy(HotelType $hotelType): JsonResponse
    {
        if ($hotelType->hotels()->exists()) return $this->errorResponse('Hotel type is in use; deactivate it instead of deleting it.', 409);
        $hotelType->delete();
        return $this->successResponse([], 'Hotel type deleted successfully.');
    }
}
