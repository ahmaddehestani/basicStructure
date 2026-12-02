<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\ProvinceRequest;
use App\Http\Resources\AdminProvinceResource;
use App\Models\Province;
use App\Http\Requests\PublicIndexRequest;
use Illuminate\Http\JsonResponse;

class ProvinceController extends ApiBaseController
{
    public function index(PublicIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Province::query()->with('featuredImageMedia')->orderBy('sort_order')->orderBy('name');
        if (isset($filters['q'])) $query->where('name', 'like', '%'.$filters['q'].'%');
        return $this->paginatedResponse(AdminProvinceResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Provinces retrieved successfully.');
    }

    public function store(ProvinceRequest $request): JsonResponse
    {
        $province = Province::query()->create($request->validated());
        $province->load('featuredImageMedia');

        return $this->successResponse(AdminProvinceResource::make($province), 'Province created successfully.', 201);
    }

    public function show(Province $province): JsonResponse
    {
        return $this->successResponse(AdminProvinceResource::make($province->load('featuredImageMedia')), 'Province retrieved successfully.');
    }

    public function update(ProvinceRequest $request, Province $province): JsonResponse
    {
        $province->update($request->validated());
        return $this->successResponse(AdminProvinceResource::make($province->refresh()->load('featuredImageMedia')), 'Province updated successfully.');
    }

    public function destroy(Province $province): JsonResponse
    {
        if ($province->cities()->exists()) return $this->errorResponse('Province is in use and cannot be deleted.', 409);
        $province->delete();
        return $this->successResponse([], 'Province deleted successfully.');
    }
}
