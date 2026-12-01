<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AmenityCategoryRequest;
use App\Http\Requests\PublicIndexRequest;
use App\Http\Resources\AmenityCategoryResource;
use App\Models\AmenityCategory;
use Illuminate\Http\JsonResponse;

class AmenityCategoryController extends ApiBaseController
{
    public function index(PublicIndexRequest $request): JsonResponse
    {
        $query = AmenityCategory::query()->orderBy('sort_order')->orderBy('name');

        if ($search = $request->validated('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $categories = $query->paginate($request->validated('per_page', 20));

        return $this->paginatedResponse(AmenityCategoryResource::collection($categories), 'Amenity categories retrieved successfully.');
    }

    public function store(AmenityCategoryRequest $request): JsonResponse
    {
        $category = AmenityCategory::query()->create($request->validated());

        return $this->successResponse(AmenityCategoryResource::make($category), 'Amenity category created successfully.', 201);
    }

    public function show(AmenityCategory $amenityCategory): JsonResponse
    {
        return $this->successResponse(AmenityCategoryResource::make($amenityCategory), 'Amenity category retrieved successfully.');
    }

    public function update(AmenityCategoryRequest $request, AmenityCategory $amenityCategory): JsonResponse
    {
        $amenityCategory->update($request->validated());

        return $this->successResponse(AmenityCategoryResource::make($amenityCategory->refresh()), 'Amenity category updated successfully.');
    }

    public function destroy(AmenityCategory $amenityCategory): JsonResponse
    {
        if ($amenityCategory->amenities()->exists()) {
            return $this->errorResponse('Amenity category is in use and cannot be deleted.', 409);
        }

        $amenityCategory->delete();

        return $this->successResponse([], 'Amenity category deleted successfully.');
    }
}
