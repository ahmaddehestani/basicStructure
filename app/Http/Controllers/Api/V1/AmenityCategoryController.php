<?php

namespace App\Http\Controllers\Api\V1;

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
}
