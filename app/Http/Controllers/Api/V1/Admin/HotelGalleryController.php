<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminGalleryReorderRequest;
use App\Http\Requests\AdminGalleryUploadRequest;
use App\Http\Requests\GalleryCategoryRequest;
use App\Http\Resources\AdminGalleryCategoryResource;
use App\Http\Resources\GalleryMediaResource;
use App\Models\GalleryCategory;
use App\Models\GalleryMedia;
use App\Models\Hotel;
use App\Rules\ValidMediaUpload;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HotelGalleryController extends ApiBaseController
{
    public function categories(Hotel $hotel): JsonResponse
    {
        return $this->successResponse(AdminGalleryCategoryResource::collection(GalleryCategory::query()->orderBy('sort_order')->orderBy('name')->get()), 'Gallery categories retrieved successfully.');
    }

    public function storeCategory(GalleryCategoryRequest $request, Hotel $hotel): JsonResponse
    {
        $category = GalleryCategory::query()->create($request->validated());
        return $this->successResponse(AdminGalleryCategoryResource::make($category), 'Gallery category created successfully.', 201);
    }

    public function showCategory(Hotel $hotel, GalleryCategory $category): JsonResponse
    {
        return $this->successResponse(AdminGalleryCategoryResource::make($category), 'Gallery category retrieved successfully.');
    }

    public function updateCategory(GalleryCategoryRequest $request, Hotel $hotel, GalleryCategory $category): JsonResponse
    {
        $category->update($request->validated());
        return $this->successResponse(AdminGalleryCategoryResource::make($category->refresh()), 'Gallery category updated successfully.');
    }

    public function destroyCategory(Hotel $hotel, GalleryCategory $category): JsonResponse
    {
        $category->delete();
        return $this->successResponse([], 'Gallery category deleted successfully. Media become uncategorized.');
    }

    public function index(Hotel $hotel): JsonResponse
    {
        $media = $hotel->galleryMedia()->with('galleryCategory')->orderBy('order_column')->orderBy('id')->paginate(30);
        return $this->paginatedResponse(GalleryMediaResource::collection($media), 'Hotel gallery media retrieved successfully.');
    }

    public function store(AdminGalleryUploadRequest $request, Hotel $hotel): JsonResponse
    {
        $data = $request->validated();
        $category = GalleryCategory::query()->findOrFail($data['gallery_category_id']);
        $file = $request->file('file');
        $mediaDetails = ValidMediaUpload::inspect($file);
        abort_if($mediaDetails === null, 422, 'The uploaded media is invalid.');
        $collection = $mediaDetails['type'] === 'video' ? 'hotel-videos' : 'hotel-images';
        $safeFileName = Str::uuid()->toString().'.'.$mediaDetails['extension'];
        $media = $hotel->addMediaFromRequest('file')
            ->usingFileName($safeFileName)
            ->toMediaCollection($collection, 'public');
        $media->forceFill(['gallery_category_id' => $category->getKey()])->save();
        return $this->successResponse(GalleryMediaResource::make($media->load('galleryCategory')), 'Hotel media uploaded successfully.', 201);
    }

    public function reorder(AdminGalleryReorderRequest $request, Hotel $hotel): JsonResponse
    {
        $items = $request->validated()['media'];
        $ids = array_column($items, 'id');
        abort_unless($hotel->galleryMedia()->whereIn('id', $ids)->count() === count($ids), 422, 'All media items must belong to this hotel.');
        DB::transaction(function () use ($items, $hotel): void {
            foreach ($items as $item) {
                $hotel->galleryMedia()->whereKey($item['id'])->update(['order_column' => $item['sort_order']]);
            }
        });
        return $this->successResponse(GalleryMediaResource::collection($hotel->galleryMedia()->with('galleryCategory')->orderBy('order_column')->get()), 'Hotel gallery order updated successfully.');
    }

    public function destroy(Hotel $hotel, GalleryMedia $media): JsonResponse
    {
        $media = $hotel->galleryMedia()->whereKey($media->getKey())->firstOrFail();
        $media->delete();
        return $this->successResponse([], 'Hotel media deleted successfully.');
    }
}
