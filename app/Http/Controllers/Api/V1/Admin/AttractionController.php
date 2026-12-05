<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminAttractionIndexRequest;
use App\Http\Requests\AttractionRequest;
use App\Http\Resources\AdminAttractionResource;
use App\Models\Attraction;
use App\Services\AttractionService;
use Illuminate\Http\JsonResponse;

class AttractionController extends ApiBaseController
{
    public function index(AdminAttractionIndexRequest $request, AttractionService $service): JsonResponse
    {
        $filters = $request->validated();
        return $this->paginatedResponse(AdminAttractionResource::collection($service->attractions($filters)->paginate($filters['per_page'] ?? 20)), 'Attractions retrieved successfully.');
    }

    public function store(AttractionRequest $request): JsonResponse
    {
        $attraction = Attraction::query()->create($request->validated())->load(['city', 'type']);
        return $this->successResponse(AdminAttractionResource::make($attraction), 'Attraction created successfully.', 201);
    }

    public function show(Attraction $attraction): JsonResponse
    {
        return $this->successResponse(AdminAttractionResource::make($attraction->load(['city', 'type'])), 'Attraction retrieved successfully.');
    }

    public function update(AttractionRequest $request, Attraction $attraction): JsonResponse
    {
        $attraction->update($request->validated());
        return $this->successResponse(AdminAttractionResource::make($attraction->refresh()->load(['city', 'type'])), 'Attraction updated successfully.');
    }

    public function destroy(Attraction $attraction): JsonResponse
    {
        $attraction->delete();
        return $this->successResponse([], 'Attraction deleted successfully.');
    }
}
