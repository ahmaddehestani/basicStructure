<?php

namespace App\Services;

use App\Models\Attraction;
use App\Models\AttractionType;
use Illuminate\Database\Eloquent\Builder;

class AttractionService
{
    public function types(array $filters): Builder
    {
        $query = AttractionType::query()->orderBy('sort_order')->orderBy('name')->orderBy('id');
        if (isset($filters['q'])) $query->where('name', 'like', '%'.$filters['q'].'%');
        if (array_key_exists('is_active', $filters)) $query->where('is_active', (bool) $filters['is_active']);
        return $query;
    }

    public function attractions(array $filters): Builder
    {
        $query = Attraction::query()->with(['city', 'type'])->orderBy('sort_order')->orderBy('name')->orderBy('id');
        if (isset($filters['q'])) $query->where('name', 'like', '%'.$filters['q'].'%');
        foreach (['city_id', 'attraction_type_id', 'is_active'] as $key) {
            if (array_key_exists($key, $filters)) $query->where($key, $key === 'is_active' ? (bool) $filters[$key] : $filters[$key]);
        }
        return $query;
    }
}
