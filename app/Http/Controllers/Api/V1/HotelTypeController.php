<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicIndexRequest;
use App\Http\Resources\HotelTypeResource;
use App\Models\HotelType;
use Illuminate\Http\JsonResponse;

class HotelTypeController extends ApiBaseController
{
    public function index(PublicIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = HotelType::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name');

        if (isset($filters['q'])) {
            $query->where('name', 'like', '%'.$filters['q'].'%');
        }

        return $this->paginatedResponse(HotelTypeResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Hotel types retrieved successfully.');
    }
}
