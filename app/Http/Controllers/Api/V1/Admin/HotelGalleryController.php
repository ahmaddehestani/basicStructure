<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminGalleryMediaCategoryRequest;
use App\Http\Requests\AdminGalleryReorderRequest;
use App\Http\Requests\AdminGalleryUploadRequest;
use App\Http\Requests\GalleryCategoryRequest;
use App\Http\Requests\AdminSharedGalleryMediaRequest;
use App\Http\Resources\AdminGalleryCategoryResource;
use App\Http\Resources\GalleryMediaResource;
use App\Models\GalleryCategory;
use App\Models\GalleryMedia;
use App\Models\Hotel;
use App\Models\SharedMediaOwner;
use App\Services\HotelGalleryService;
use App\Services\SharedGalleryMediaService;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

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

    public function index(Hotel $hotel, SharedGalleryMediaService $service): JsonResponse
    {
        $media = $hotel->sharedGalleryMedia()->orderBy('hotel_gallery_media.sort_order')->orderBy('media.id')->paginate(30);
        $service->loadCategories($media->getCollection());
        return $this->paginatedResponse(GalleryMediaResource::collection($media), 'Hotel gallery media retrieved successfully.');
    }

    public function store(AdminGalleryUploadRequest $request, Hotel $hotel, HotelGalleryService $hotelGalleryService): JsonResponse
    {
        $data = $request->validated();
        $category = GalleryCategory::query()->findOrFail($data['gallery_category_id']);
        $files = $request->file('files', []);
        $singleFile = $request->file('file');
        $uploadedFiles = $singleFile instanceof UploadedFile ? [$singleFile] : $files;
        $storedMedia = $hotelGalleryService->upload($hotel, $uploadedFiles, $category);

        if ($singleFile instanceof UploadedFile) {
            return $this->successResponse(GalleryMediaResource::make($storedMedia[0]), 'Hotel media uploaded successfully.', 201);
        }

        return $this->successResponse(GalleryMediaResource::collection(collect($storedMedia)), 'Hotel gallery images uploaded successfully.', 201);
    }

    public function updateMediaCategory(AdminGalleryMediaCategoryRequest $request, Hotel $hotel, GalleryMedia $media, SharedGalleryMediaService $service): JsonResponse
    {
        $service->update($hotel, $media, $request->validated());
        $items = $hotel->sharedGalleryMedia()->where('media.id', $media->getKey())->get();
        $service->loadCategories($items);

        return $this->successResponse(GalleryMediaResource::make($items->first()), 'Hotel media category updated successfully.');
    }

    public function attach(AdminSharedGalleryMediaRequest $request, Hotel $hotel, GalleryMedia $media, SharedGalleryMediaService $service): JsonResponse
    {
        $service->attach($hotel, $media, $request->validated());
        $items = $hotel->sharedGalleryMedia()->where('media.id', $media->getKey())->get();
        $service->loadCategories($items);
        return $this->successResponse(GalleryMediaResource::make($items->first()), 'Hotel media attached successfully.', 201);
    }

    public function updateMedia(AdminSharedGalleryMediaRequest $request, Hotel $hotel, GalleryMedia $media, SharedGalleryMediaService $service): JsonResponse
    {
        $service->update($hotel, $media, $request->validated());
        $items = $hotel->sharedGalleryMedia()->where('media.id', $media->getKey())->get();
        $service->loadCategories($items);
        return $this->successResponse(GalleryMediaResource::make($items->first()), 'Hotel media updated successfully.');
    }

    public function reorder(AdminGalleryReorderRequest $request, Hotel $hotel, SharedGalleryMediaService $service): JsonResponse
    {
        $items = $request->validated()['media'];
        $ids = array_column($items, 'id');
        abort_unless($hotel->sharedGalleryMedia()->whereIn('media.id', $ids)->count() === count($ids), 422, 'All media items must belong to this hotel.');
        DB::transaction(function () use ($items, $hotel): void {
            foreach ($items as $item) {
                $media = GalleryMedia::query()->findOrFail($item['id']);
                $service->update($hotel, $media, ['sort_order' => $item['sort_order']]);
            }
        });
        $items = $hotel->sharedGalleryMedia()->orderBy('hotel_gallery_media.sort_order')->orderBy('media.id')->get();
        $service->loadCategories($items);
        return $this->successResponse(GalleryMediaResource::collection($items), 'Hotel gallery order updated successfully.');
    }

    public function destroy(Hotel $hotel, GalleryMedia $media, SharedGalleryMediaService $service): JsonResponse
    {
        $service->detach($hotel, $media);
        return $this->successResponse([], 'Hotel media detached successfully.');
    }

    public function destroyUnusedMedia(GalleryMedia $media): JsonResponse
    {
        abort_unless($media->model_type === (new SharedMediaOwner)->getMorphClass() && $media->collection_name === 'hotel-images', 404);
        $media->delete();
        return $this->successResponse([], 'Unused media deleted successfully.');
    }
}
