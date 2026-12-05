<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminAttractionTypeIndexRequest;
use App\Http\Requests\AttractionTypeRequest;
use App\Http\Resources\AdminAttractionTypeResource;
use App\Models\AttractionType;
use App\Services\AttractionService;
use Illuminate\Http\JsonResponse;

class AttractionTypeController extends ApiBaseController
{
    public function index(AdminAttractionTypeIndexRequest $request, AttractionService $service): JsonResponse
    {
        $filters = $request->validated();
        return $this->paginatedResponse(AdminAttractionTypeResource::collection($service->types($filters)->paginate($filters['per_page'] ?? 20)), 'Attraction types retrieved successfully.');
    }

    public function store(AttractionTypeRequest $request): JsonResponse
    {
        return $this->successResponse(AdminAttractionTypeResource::make(AttractionType::query()->create($request->validated())), 'Attraction type created successfully.', 201);
    }

    public function show(AttractionType $attractionType): JsonResponse
    {
        return $this->successResponse(AdminAttractionTypeResource::make($attractionType), 'Attraction type retrieved successfully.');
    }

    public function update(AttractionTypeRequest $request, AttractionType $attractionType): JsonResponse
    {
        $attractionType->update($request->validated());
        return $this->successResponse(AdminAttractionTypeResource::make($attractionType->refresh()), 'Attraction type updated successfully.');
    }

    public function destroy(AttractionType $attractionType): JsonResponse
    {
        if ($attractionType->attractions()->exists()) return $this->errorResponse('Attraction type is in use and cannot be deleted.', 409);
        $attractionType->delete();
        return $this->successResponse([], 'Attraction type deleted successfully.');
    }
}
