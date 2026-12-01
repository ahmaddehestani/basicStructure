<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminStreetIndexRequest;
use App\Http\Requests\StreetRequest;
use App\Http\Resources\AdminStreetResource;
use App\Models\Street;
use Illuminate\Http\JsonResponse;

class StreetController extends ApiBaseController
{
    public function index(AdminStreetIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Street::query()->with('city')->orderBy('name');

        if (isset($filters['city_id'])) {
            $query->where('city_id', $filters['city_id']);
        }

        if (isset($filters['q'])) {
            $query->where('name', 'like', '%'.$filters['q'].'%');
        }

        $streets = $query->paginate($filters['per_page'] ?? 20);

        return $this->paginatedResponse(AdminStreetResource::collection($streets), 'Streets retrieved successfully.');
    }

    public function store(StreetRequest $request): JsonResponse
    {
        $street = Street::query()->create($request->validated())->load('city');

        return $this->successResponse(AdminStreetResource::make($street), 'Street created successfully.', 201);
    }

    public function show(Street $street): JsonResponse
    {
        return $this->successResponse(AdminStreetResource::make($street->load('city')), 'Street retrieved successfully.');
    }

    public function update(StreetRequest $request, Street $street): JsonResponse
    {
        $street->update($request->validated());

        return $this->successResponse(AdminStreetResource::make($street->refresh()->load('city')), 'Street updated successfully.');
    }

    public function destroy(Street $street): JsonResponse
    {
        if ($street->hotels()->exists()) {
            return $this->errorResponse('Street is in use and cannot be deleted.', 409);
        }

        $street->delete();

        return $this->successResponse([], 'Street deleted successfully.');
    }
}
