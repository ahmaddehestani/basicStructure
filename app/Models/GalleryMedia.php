<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Support\Facades\DB;

class GalleryMedia extends Media
{
    public function delete()
    {
        return DB::transaction(function () {
            $locked = static::query()->whereKey($this->getKey())->lockForUpdate()->first();
            if ($locked === null) return false;
            if ($locked->model_type === (new SharedMediaOwner)->getMorphClass()) {
                abort_if($locked->galleryHotels()->exists(), 409, 'Media is in use.');
            }
            return parent::delete();
        });
    }

    public function galleryCategory(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class);
    }

    public function galleryHotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class, 'hotel_gallery_media', 'media_id', 'hotel_id')
            ->withPivot(['gallery_category_id', 'is_active', 'sort_order'])
            ->withTimestamps();
    }
}
