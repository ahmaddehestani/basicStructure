<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\PublicIndexRequest;
use App\Http\Requests\PublicCityIndexRequest;
use App\Http\Resources\CityResource;
use App\Http\Resources\StreetResource;
use App\Models\City;
use Illuminate\Http\JsonResponse;

class CityController extends ApiBaseController
{
    public function index(PublicCityIndexRequest $request): JsonResponse
    {
        $filters = $request->validated();
        $query = City::query()->with(['province.featuredImageMedia', 'featuredImageMedia']);

        if ($search = $request->validated('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        if (! empty($filters['is_featured_homepage'])) {
            $query->where('is_featured_homepage', true)->orderBy('homepage_sort_order')->orderBy('name');
        } elseif (! empty($filters['is_featured_blog'])) {
            $query->where('is_featured_blog', true)->orderBy('blog_sort_order')->orderBy('name');
        } else {
            $query->orderBy('name');
        }

        $cities = $query->paginate($request->validated('per_page', 20));

        return $this->paginatedResponse(CityResource::collection($cities), 'Cities retrieved successfully.');
    }

    public function show(City $city): JsonResponse
    {
        $city->load(['province.featuredImageMedia', 'featuredImageMedia']);
        return $this->successResponse(\App\Http\Resources\CityDetailResource::make($city), 'City retrieved successfully.');
    }

    public function streets(PublicIndexRequest $request, City $city): JsonResponse
    {
        $query = $city->streets()->orderBy('name');

        if ($search = $request->validated('q')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $streets = $query->paginate($request->validated('per_page', 20));

        return $this->paginatedResponse(StreetResource::collection($streets), 'Streets retrieved successfully.');
    }
}
