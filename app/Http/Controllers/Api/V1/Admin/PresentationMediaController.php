<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\ApiBaseController;
use App\Http\Requests\AdminPresentationMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\City;
use App\Models\Hotel;
use App\Models\Province;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;

class PresentationMediaController extends ApiBaseController
{
    public function provinceImage(AdminPresentationMediaRequest $request, Province $province): JsonResponse
    {
        return $this->store($request, $province, 'featured_image');
    }

    public function cityImage(AdminPresentationMediaRequest $request, City $city): JsonResponse
    {
        return $this->store($request, $city, 'featured_image');
    }

    public function hotelImage(AdminPresentationMediaRequest $request, Hotel $hotel): JsonResponse
    {
        return $this->store($request, $hotel, 'featured_image');
    }

    public function hotelVideo(AdminPresentationMediaRequest $request, Hotel $hotel): JsonResponse
    {
        return $this->store($request, $hotel, 'intro_video');
    }

    public function deleteProvinceImage(Province $province): JsonResponse { return $this->delete($province, 'featured_image'); }
    public function deleteCityImage(City $city): JsonResponse { return $this->delete($city, 'featured_image'); }
    public function deleteHotelImage(Hotel $hotel): JsonResponse { return $this->delete($hotel, 'featured_image'); }
    public function deleteHotelVideo(Hotel $hotel): JsonResponse { return $this->delete($hotel, 'intro_video'); }

    private function store(AdminPresentationMediaRequest $request, HasMedia $model, string $collection): JsonResponse
    {
        $details = \App\Rules\ValidMediaUpload::inspect($request->file('file'));
        abort_if($details === null, 422, 'The uploaded media is invalid.');

        $media = $model->addMediaFromRequest('file')
            ->usingFileName(Str::uuid()->toString().'.'.$details['extension'])
            ->toMediaCollection($collection, 'public');

        return $this->successResponse(MediaResource::make($media), 'Media uploaded successfully.', 201);
    }

    private function delete(HasMedia $model, string $collection): JsonResponse
    {
        $model->clearMediaCollection($collection);
        return $this->successResponse([], 'Media deleted successfully.');
    }
}
