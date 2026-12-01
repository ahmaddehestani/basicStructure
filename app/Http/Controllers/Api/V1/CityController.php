<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicIndexRequest;
use App\Http\Resources\CityResource;
use App\Http\Resources\StreetResource;
use App\Models\City;
use Illuminate\Http\JsonResponse;

class CityController extends ApiBaseController
{
    public function index(PublicIndexRequest $request): JsonResponse
    {
        $query = City::query()->orderBy('name');

        if ($search = $request->validated('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $cities = $query->paginate($request->validated('per_page', 20));

        return $this->paginatedResponse(CityResource::collection($cities), 'Cities retrieved successfully.');
    }

    public function streets(PublicIndexRequest $request, City $city): JsonResponse
    {
        $query = $city->streets()->orderBy('name');

        if ($search = $request->validated('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $streets = $query->paginate($request->validated('per_page', 20));

        return $this->paginatedResponse(StreetResource::collection($streets), 'Streets retrieved successfully.');
    }
}
