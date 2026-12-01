<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AmenityRequest;
use App\Http\Requests\PublicAmenityIndexRequest;
use App\Http\Resources\AmenityResource;
use App\Models\Amenity;
use Illuminate\Http\JsonResponse;

class AmenityController extends ApiBaseController
{
    public function index(PublicAmenityIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Amenity::query()->with('category')->orderBy('name');

        if (isset($filters['category_id'])) {
            $query->where('amenity_category_id', $filters['category_id']);
        }

        if (isset($filters['q'])) {
            $query->where('name', 'like', '%'.$filters['q'].'%');
        }

        $amenities = $query->paginate($filters['per_page'] ?? 20);

        return $this->paginatedResponse(AmenityResource::collection($amenities), 'Amenities retrieved successfully.');
    }

    public function store(AmenityRequest $request): JsonResponse
    {
        $amenity = Amenity::query()->create($request->validated())->load('category');

        return $this->successResponse(AmenityResource::make($amenity), 'Amenity created successfully.', 201);
    }

    public function show(Amenity $amenity): JsonResponse
    {
        return $this->successResponse(AmenityResource::make($amenity->load('category')), 'Amenity retrieved successfully.');
    }

    public function update(AmenityRequest $request, Amenity $amenity): JsonResponse
    {
        $amenity->update($request->validated());

        return $this->successResponse(AmenityResource::make($amenity->refresh()->load('category')), 'Amenity updated successfully.');
    }

    public function destroy(Amenity $amenity): JsonResponse
    {
        $amenity->delete();

        return $this->successResponse([], 'Amenity deleted successfully.');
    }
}
