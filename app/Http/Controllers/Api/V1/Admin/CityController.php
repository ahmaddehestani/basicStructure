<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\CityRequest;
use App\Http\Requests\PublicIndexRequest;
use App\Http\Resources\CityResource;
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

    public function store(CityRequest $request): JsonResponse
    {
        $city = City::query()->create($request->validated());

        return $this->successResponse(CityResource::make($city), 'City created successfully.', 201);
    }

    public function show(City $city): JsonResponse
    {
        return $this->successResponse(CityResource::make($city), 'City retrieved successfully.');
    }

    public function update(CityRequest $request, City $city): JsonResponse
    {
        $city->update($request->validated());

        return $this->successResponse(CityResource::make($city->refresh()), 'City updated successfully.');
    }

    public function destroy(City $city): JsonResponse
    {
        if ($city->streets()->exists() || $city->hotels()->exists()) {
            return $this->errorResponse('City is in use and cannot be deleted.', 409);
        }

        $city->delete();

        return $this->successResponse([], 'City deleted successfully.');
    }
}
