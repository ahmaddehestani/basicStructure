<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicIndexRequest;
use App\Http\Resources\CityResource;
use App\Http\Resources\ProvinceResource;
use App\Models\Province;
use Illuminate\Http\JsonResponse;

class ProvinceController extends ApiBaseController
{
    public function index(PublicIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = Province::query()->with('featuredImageMedia')->orderBy('sort_order')->orderBy('name');

        if (isset($filters['q'])) {
            $query->where('name', 'like', '%'.$filters['q'].'%');
        }

        return $this->paginatedResponse(ProvinceResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Provinces retrieved successfully.');
    }

    public function cities(PublicIndexRequest $request, Province $province): JsonResponse
    {
        $filters = $request->validated();
        $query = $province->cities()->with(['province.featuredImageMedia', 'featuredImageMedia'])->orderBy('name');

        if (isset($filters['q'])) {
            $query->where('name', 'like', '%'.$filters['q'].'%');
        }

        return $this->paginatedResponse(CityResource::collection($query->paginate($filters['per_page'] ?? 20)), 'Province cities retrieved successfully.');
    }
}
