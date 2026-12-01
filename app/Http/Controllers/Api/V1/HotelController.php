<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicHotelIndexRequest;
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
            ->with('city')
            ->withAvg('approvedReviews', 'rating')
            ->orderBy('name');

        if (isset($filters['q'])) {
            $query->where(function ($query) use ($filters) {
                $query->where('name', 'like', '%'.$filters['q'].'%')
                    ->orWhere('description', 'like', '%'.$filters['q'].'%');
            });
        }

        if (isset($filters['city_id'])) {
            $query->where('city_id', $filters['city_id']);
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

        return $this->paginatedResponse(HotelResource::collection($hotels), 'Hotels retrieved successfully.');
    }

    public function show(Hotel $hotel): JsonResponse
    {
        abort_unless($hotel->is_active && $hotel->is_published, 404);

        $hotel->load([
            'city',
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
