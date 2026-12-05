<?php

namespace App\Services;

use App\Models\GalleryCategory;
use App\Models\GalleryMedia;
use App\Models\Hotel;
use App\Rules\ValidMediaUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Throwable;
use App\Models\SharedMediaOwner;
use Illuminate\Support\Facades\Log;

class HotelGalleryService
{
    /**
     * @param  array<int, UploadedFile>  $files
     * @return array<int, GalleryMedia>
     */
    public function upload(Hotel $hotel, array $files, GalleryCategory $category): array
    {
        $storedMedia = [];

        try {
            foreach ($files as $file) {
                $mediaDetails = ValidMediaUpload::inspect($file);
                abort_if($mediaDetails === null, 422, 'The uploaded media is invalid.');

                abort_unless($mediaDetails['type'] === 'image', 422, 'Only images are accepted.');
                $fileName = Str::uuid()->toString().'.'.$mediaDetails['extension'];
                $owner = SharedMediaOwner::query()->orderBy('id')->firstOrFail();
                $media = $owner->addMedia($file)
                    ->usingFileName($fileName)
                    ->toMediaCollection('hotel-images', 'public');
                $storedMedia[] = $media;
                app(SharedGalleryMediaService::class)->attach($hotel, $media, ['gallery_category_id' => $category->getKey()]);
            }
        } catch (Throwable $exception) {
            foreach ($storedMedia as $media) {
                try {
                    if ($hotel->sharedGalleryMedia()->where('media.id', $media->getKey())->exists()) {
                        app(SharedGalleryMediaService::class)->detach($hotel, $media);
                    }
                    $media->delete();
                } catch (Throwable $cleanupException) {
                    Log::warning('Gallery upload cleanup failed.', ['media_id' => $media->getKey(), 'exception' => $cleanupException]);
                }
            }

            throw $exception;
        }

        $result = $hotel->sharedGalleryMedia()->whereIn('media.id', array_map(fn ($media) => $media->getKey(), $storedMedia))->get();
        app(SharedGalleryMediaService::class)->loadCategories($result);

        return $result->all();
    }
}
