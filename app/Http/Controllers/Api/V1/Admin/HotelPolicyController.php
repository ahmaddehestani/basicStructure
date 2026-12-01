<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\HotelPolicyRequest;
use App\Http\Resources\AdminHotelPolicyResource;
use App\Models\Hotel;
use App\Models\HotelPolicy;
use Illuminate\Http\JsonResponse;

class HotelPolicyController extends ApiBaseController
{
    public function index(Hotel $hotel): JsonResponse
    {
        $policies = $hotel->policies()->orderBy('sort_order')->orderBy('id')->paginate(50);
        return $this->paginatedResponse(AdminHotelPolicyResource::collection($policies), 'Hotel policies retrieved successfully.');
    }

    public function store(HotelPolicyRequest $request, Hotel $hotel): JsonResponse
    {
        $policy = $hotel->policies()->create($request->safe()->only(['title', 'body', 'sort_order']));
        return $this->successResponse(AdminHotelPolicyResource::make($policy), 'Hotel policy created successfully.', 201);
    }

    public function show(Hotel $hotel, HotelPolicy $policy): JsonResponse
    {
        $policy = $hotel->policies()->whereKey($policy->getKey())->firstOrFail();
        return $this->successResponse(AdminHotelPolicyResource::make($policy), 'Hotel policy retrieved successfully.');
    }

    public function update(HotelPolicyRequest $request, Hotel $hotel, HotelPolicy $policy): JsonResponse
    {
        $policy = $hotel->policies()->whereKey($policy->getKey())->firstOrFail();
        $policy->update($request->safe()->only(['title', 'body', 'sort_order']));
        return $this->successResponse(AdminHotelPolicyResource::make($policy->refresh()), 'Hotel policy updated successfully.');
    }

    public function destroy(Hotel $hotel, HotelPolicy $policy): JsonResponse
    {
        $hotel->policies()->whereKey($policy->getKey())->firstOrFail()->delete();
        return $this->successResponse([], 'Hotel policy deleted successfully.');
    }
}
