<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicPaginationRequest;
use App\Http\Resources\HotelReviewResource;
use App\Models\Hotel;
use Illuminate\Http\JsonResponse;

class HotelReviewController extends ApiBaseController
{
    public function index(PublicPaginationRequest $request, Hotel $hotel): JsonResponse
    {
        abort_unless($hotel->is_active && $hotel->is_published, 404);

        $reviews = $hotel->approvedReviews()
            ->latest('created_at')
            ->paginate($request->validated('per_page', 20));

        return $this->paginatedResponse(HotelReviewResource::collection($reviews), 'Hotel reviews retrieved successfully.');
    }
}
