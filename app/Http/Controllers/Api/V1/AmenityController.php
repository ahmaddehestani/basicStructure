<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicAmenityIndexRequest;
use App\Http\Resources\AmenityResource;
use App\Models\Amenity;
use Illuminate\Http\JsonResponse;

class AmenityController extends ApiBaseController
{
    public function index(PublicAmenityIndexRequest $request): JsonResponse
    {
        $query = Amenity::query()->with('category')->orderBy('name');

        if ($categoryId = $request->validated('category_id')) {
            $query->where('amenity_category_id', $categoryId);
        }

        if ($search = $request->validated('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $amenities = $query->paginate($request->validated('per_page', 20));

        return $this->paginatedResponse(AmenityResource::collection($amenities), 'Amenities retrieved successfully.');
    }
}
