<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminHotelReviewIndexRequest;
use App\Http\Requests\UpdateHotelReviewRequest;
use App\Http\Resources\AdminHotelReviewResource;
use App\Models\Hotel;
use App\Models\HotelReview;
use Illuminate\Http\JsonResponse;

class HotelReviewController extends ApiBaseController
{
    public function index(AdminHotelReviewIndexRequest $request, Hotel $hotel): JsonResponse
    {
        $filters = $request->validated();
        $query = $hotel->reviews()->orderByDesc('created_at')->orderByDesc('id');
        if (array_key_exists('is_approved', $filters)) {
            $query->where('is_approved', (bool) $filters['is_approved']);
        }
        return $this->paginatedResponse(AdminHotelReviewResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Hotel reviews retrieved successfully.');
    }

    public function update(UpdateHotelReviewRequest $request, Hotel $hotel, HotelReview $review): JsonResponse
    {
        $review = $hotel->reviews()->whereKey($review->getKey())->firstOrFail();
        $data = $request->validated();
        if (array_key_exists('manager_reply', $data)) {
            $data['manager_replied_at'] = filled($data['manager_reply']) ? now() : null;
        }
        $review->update($data);
        return $this->successResponse(AdminHotelReviewResource::make($review->refresh()), 'Hotel review updated successfully.');
    }
}
