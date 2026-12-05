<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\HotelAttractionRequest;
use App\Http\Requests\PublicPaginationRequest;
use App\Http\Resources\AttractionResource;
use App\Models\Attraction;
use App\Models\Hotel;
use App\Services\HotelAttractionService;
use Illuminate\Http\JsonResponse;

class HotelAttractionController extends ApiBaseController
{
    public function index(PublicPaginationRequest $request, Hotel $hotel): JsonResponse
    {
        $items = $hotel->attractions()->with(['city', 'type'])->orderBy('attraction_hotel.sort_order')->orderBy('attractions.id')->paginate($request->validated('per_page', 20));
        return $this->paginatedResponse(AttractionResource::collection($items), 'Hotel attractions retrieved successfully.');
    }

    public function store(HotelAttractionRequest $request, Hotel $hotel, Attraction $attraction, HotelAttractionService $service): JsonResponse
    {
        $service->attach($hotel, $attraction, $request->validated());
        return $this->successResponse(AttractionResource::make($service->find($hotel, $attraction)), 'Attraction attached successfully.', 201);
    }

    public function update(HotelAttractionRequest $request, Hotel $hotel, Attraction $attraction, HotelAttractionService $service): JsonResponse
    {
        return $this->successResponse(AttractionResource::make($service->update($hotel, $attraction, $request->validated())), 'Hotel attraction updated successfully.');
    }

    public function destroy(Hotel $hotel, Attraction $attraction, HotelAttractionService $service): JsonResponse
    {
        $service->detach($hotel, $attraction);
        return $this->successResponse([], 'Attraction detached successfully.');
    }
}
