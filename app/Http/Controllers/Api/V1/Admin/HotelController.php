<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminHotelIndexRequest;
use App\Http\Requests\HotelRequest;
use App\Http\Resources\AdminHotelResource;
use App\Models\Hotel;
use Illuminate\Http\JsonResponse;

class HotelController extends ApiBaseController
{
    public function index(AdminHotelIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Hotel::query()->with(['city.featuredImageMedia', 'city.province.featuredImageMedia', 'hotelType', 'featuredImageMedia', 'introVideoMedia'])->withAvg('approvedReviews', 'rating')->orderBy('name');

        if (isset($filters['q'])) {
            $query->where(function ($query) use ($filters) {
                $query->where('name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('description', 'like', '%'.$filters['q'].'%');
            });
        }

        foreach (['city_id', 'is_hunt', 'is_active', 'is_published'] as $filter) {
            if (array_key_exists($filter, $filters)) {
                $query->where($filter, $filter === 'city_id' ? $filters[$filter] : (bool) $filters[$filter]);
            }
        }

        $hotels = $query->paginate($filters['per_page'] ?? 20);

        return $this->paginatedResponse(AdminHotelResource::collection($hotels), 'Hotels retrieved successfully.');
    }

    public function store(HotelRequest $request): JsonResponse
    {
        $data = $request->validated();
        $amenityIds = $data['amenity_ids'] ?? null;
        unset($data['amenity_ids']);

        $hotel = Hotel::query()->create($data);

        if ($amenityIds !== null) {
            $hotel->amenities()->sync($amenityIds);
        }

        $hotel->load(['city.featuredImageMedia', 'city.province.featuredImageMedia', 'hotelType', 'street', 'featuredImageMedia', 'introVideoMedia'])->loadAvg('approvedReviews', 'rating');

        return $this->successResponse(AdminHotelResource::make($hotel), 'Hotel created successfully.', 201);
    }

    public function show(Hotel $hotel): JsonResponse
    {
        $hotel->load(['city.featuredImageMedia', 'city.province.featuredImageMedia', 'hotelType', 'street', 'featuredImageMedia', 'introVideoMedia'])->loadAvg('approvedReviews', 'rating');

        return $this->successResponse(AdminHotelResource::make($hotel), 'Hotel retrieved successfully.');
    }

    public function update(HotelRequest $request, Hotel $hotel): JsonResponse
    {
        $data = $request->validated();
        $amenityIds = $data['amenity_ids'] ?? null;
        unset($data['amenity_ids']);

        $hotel->update($data);

        if ($amenityIds !== null) {
            $hotel->amenities()->sync($amenityIds);
        }

        $hotel->refresh()->load(['city.featuredImageMedia', 'city.province.featuredImageMedia', 'hotelType', 'street', 'featuredImageMedia', 'introVideoMedia'])->loadAvg('approvedReviews', 'rating');

        return $this->successResponse(AdminHotelResource::make($hotel), 'Hotel updated successfully.');
    }
}
