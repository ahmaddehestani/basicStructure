<?php

namespace App\Services;

use App\Models\GalleryMedia;
use App\Models\Hotel;
use App\Models\SharedMediaOwner;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use App\Models\GalleryCategory;
use Illuminate\Support\Collection;

class SharedGalleryMediaService
{
    public function loadCategories(Collection $media): void
    {
        $categories = GalleryCategory::query()->whereIn('id', $media->pluck('pivot.gallery_category_id')->filter()->unique())->get()->keyBy('id');
        foreach ($media as $item) {
            $item->pivot->setRelation('category', $categories->get($item->pivot->gallery_category_id));
        }
    }

    /**
     * Lock hotel, then media before its gallery links for every operation. This protects
     * cooperating callers on databases supporting row-level locks.
     */
    public function attach(Hotel $hotel, GalleryMedia $media, array $attributes): void
    {
        DB::transaction(function () use ($hotel, $media, $attributes): void {
            Hotel::query()->whereKey($hotel->getKey())->lockForUpdate()->firstOrFail();
            $lockedMedia = GalleryMedia::query()->whereKey($media->getKey())->lockForUpdate()->firstOrFail();
            abort_unless($lockedMedia->model_type === (new SharedMediaOwner)->getMorphClass()
                && $lockedMedia->collection_name === 'hotel-images'
                && in_array($lockedMedia->mime_type, ['image/jpeg', 'image/png', 'image/webp'], true), 422, 'Invalid shared gallery media.');
            try {
                $hotel->sharedGalleryMedia()->attach($lockedMedia->getKey(), $attributes);
            } catch (UniqueConstraintViolationException $exception) {
                abort(409, 'Media is already attached to this hotel.');
            }
        });
    }

    public function update(Hotel $hotel, GalleryMedia $media, array $attributes): void
    {
        DB::transaction(function () use ($hotel, $media, $attributes): void {
            Hotel::query()->whereKey($hotel->getKey())->lockForUpdate()->firstOrFail();
            $lockedMedia = GalleryMedia::query()->whereKey($media->getKey())->lockForUpdate()->firstOrFail();
            abort_unless($hotel->sharedGalleryMedia()->where('media.id', $lockedMedia->getKey())->exists(), 404);
            if ($attributes !== []) {
                $hotel->sharedGalleryMedia()->updateExistingPivot($lockedMedia->getKey(), $attributes);
            }
        });
    }

    public function detach(Hotel $hotel, GalleryMedia $media): void
    {
        DB::transaction(function () use ($hotel, $media): void {
            Hotel::query()->whereKey($hotel->getKey())->lockForUpdate()->firstOrFail();
            $lockedMedia = GalleryMedia::query()->whereKey($media->getKey())->lockForUpdate()->firstOrFail();
            abort_unless($hotel->sharedGalleryMedia()->where('media.id', $lockedMedia->getKey())->exists(), 404);
            $hotel->sharedGalleryMedia()->detach($lockedMedia->getKey());
        });
    }
}
