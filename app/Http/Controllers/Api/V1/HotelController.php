<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicHotelIndexRequest;
use App\Http\Resources\HotelListResource;
use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use Illuminate\Http\JsonResponse;

class HotelController extends ApiBaseController
{
    public function index(PublicHotelIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();

        $query = Hotel::query()
            ->where('is_active', true)
            ->where('is_published', true)
            ->with(['city.featuredImageMedia', 'city.province.featuredImageMedia', 'hotelType' => fn ($query) => $query->where('is_active', true), 'featuredImageMedia'])
            ->withAvg('approvedReviews', 'rating')
            ->withCount('approvedReviews')
            ->orderByDesc('is_hunt')->orderBy('sort_order')->orderBy('name');

        if (isset($filters['q'])) {
            $query->where(function ($query) use ($filters) {
                $query->where('name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('full_name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('description', 'like', '%'.$filters['q'].'%')
                    ->orWhere('short_description', 'like', '%'.$filters['q'].'%');
            });
        }

        if (isset($filters['city_id'])) {
            $query->where('city_id', $filters['city_id']);
        }

        foreach (['hotel_type_id'] as $filter) {
            if (isset($filters[$filter])) $query->where($filter, $filters[$filter]);
        }

        if (array_key_exists('is_hunt', $filters)) {
            $query->where('is_hunt', (bool) $filters['is_hunt']);
        }

        if (isset($filters['meal_plan'])) {
            $query->whereHas('rooms.mealPlans', function ($query) use ($filters) {
                $query->where('name', $filters['meal_plan']);
            });
        }

        $hotels = $query->paginate($filters['per_page'] ?? 20);

        return $this->paginatedResponse(HotelListResource::collection($hotels), 'Hotels retrieved successfully.');
    }

    public function show(Hotel $hotel): JsonResponse
    {
        abort_unless($hotel->is_active && $hotel->is_published, 404);

        $hotel->load([
            'city.featuredImageMedia',
            'city.province.featuredImageMedia',
            'hotelType' => fn ($query) => $query->where('is_active', true),
            'featuredImageMedia',
            'introVideoMedia',
            'street',
            'amenities.category',
            'rooms.amenities.category',
            'rooms.mealPlans',
            'galleryMedia.galleryCategory',
            'policies' => fn ($query) => $query->orderBy('sort_order'),
        ])->loadAvg('approvedReviews', 'rating');

        return $this->successResponse(HotelResource::make($hotel), 'Hotel retrieved successfully.');
    }
}
