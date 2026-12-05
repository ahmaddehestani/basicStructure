<?php

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AmenityCategoryController;
use App\Http\Controllers\Api\V1\AmenityController;
use App\Http\Controllers\Api\V1\CityController;
use App\Http\Controllers\Api\V1\HotelController;
use App\Http\Controllers\Api\V1\HotelReviewController;
use App\Http\Controllers\Api\V1\ProvinceController;
use App\Http\Controllers\Api\V1\HotelTypeController;
use App\Http\Controllers\Api\V1\Admin\AmenityCategoryController as AdminAmenityCategoryController;
use App\Http\Controllers\Api\V1\Admin\AmenityController as AdminAmenityController;
use App\Http\Controllers\Api\V1\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Api\V1\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\V1\Admin\CityController as AdminCityController;
use App\Http\Controllers\Api\V1\Admin\HotelController as AdminHotelController;
use App\Http\Controllers\Api\V1\Admin\StreetController as AdminStreetController;
use App\Http\Controllers\Api\V1\Admin\HotelAmenityController;
use App\Http\Controllers\Api\V1\Admin\HotelGalleryController;
use App\Http\Controllers\Api\V1\Admin\HotelPolicyController;
use App\Http\Controllers\Api\V1\Admin\HotelReviewController as AdminHotelReviewController;
use App\Http\Controllers\Api\V1\Admin\HotelRoomController;
use App\Http\Controllers\Api\V1\Admin\RoomMealPlanController;
use App\Http\Controllers\Api\V1\Admin\ProvinceController as AdminProvinceController;
use App\Http\Controllers\Api\V1\Admin\HotelTypeController as AdminHotelTypeController;
use App\Http\Controllers\Api\V1\Admin\PresentationMediaController;
use App\Http\Controllers\Api\V1\Admin\AttractionController;
use App\Http\Controllers\Api\V1\Admin\AttractionTypeController;
use App\Http\Controllers\Api\V1\Admin\HotelAttractionController;

Route::get('/health', static function (): JsonResponse {
    return response()->json([
        'data' => [
            'status' => 'ok',
        ],
        'message' => 'API is available.',
    ]);
})->name('api.v1.health');

Route::get('/cities', [CityController::class, 'index'])->name('api.v1.cities.index');
Route::get('/cities/{city:slug}', [CityController::class, 'show'])->name('api.v1.cities.show');
Route::get('/cities/{city:slug}/streets', [CityController::class, 'streets'])->name('api.v1.cities.streets');
Route::get('/provinces', [ProvinceController::class, 'index'])->name('api.v1.provinces.index');
Route::get('/provinces/{province:slug}/cities', [ProvinceController::class, 'cities'])->name('api.v1.provinces.cities.index');
Route::get('/hotel-types', [HotelTypeController::class, 'index'])->name('api.v1.hotel-types.index');
Route::get('/amenity-categories', [AmenityCategoryController::class, 'index'])->name('api.v1.amenity-categories.index');
Route::get('/amenities', [AmenityController::class, 'index'])->name('api.v1.amenities.index');
Route::get('/hotels', [HotelController::class, 'index'])->name('api.v1.hotels.index');
Route::get('/hotels/{hotel:slug}', [HotelController::class, 'show'])->name('api.v1.hotels.show');
Route::get('/hotels/{hotel:slug}/reviews', [HotelReviewController::class, 'index'])->name('api.v1.hotels.reviews.index');

Route::post('/admin/auth/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('api.v1.admin.auth.login');

Route::prefix('admin')
    ->middleware(['auth:sanctum', 'role:admin'])
    ->name('api.v1.admin.')
    ->group(function () {
        Route::post('/auth/logout', [AdminAuthController::class, 'logout'])->name('auth.logout');
        Route::get('/auth/me', [AdminAuthController::class, 'me'])->name('auth.me');
        Route::get('/auth/sessions', [AdminAuthController::class, 'sessions'])->name('auth.sessions.index');
        Route::delete('/auth/sessions/{session}', [AdminAuthController::class, 'revokeSession'])->name('auth.sessions.destroy');
        Route::post('/auth/logout-all', [AdminAuthController::class, 'logoutAll'])->name('auth.logout-all');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');

        Route::apiResource('cities', AdminCityController::class);
        Route::apiResource('provinces', AdminProvinceController::class);
        Route::apiResource('hotel-types', AdminHotelTypeController::class);
        Route::apiResource('attraction-types', AttractionTypeController::class);
        Route::apiResource('attractions', AttractionController::class);
        Route::apiResource('streets', AdminStreetController::class);
        Route::apiResource('amenity-categories', AdminAmenityCategoryController::class);
        Route::apiResource('amenities', AdminAmenityController::class);
        Route::apiResource('hotels', AdminHotelController::class)->only(['index', 'show', 'store', 'update']);
        Route::delete('/gallery/media/{media}', [HotelGalleryController::class, 'destroyUnusedMedia'])->name('gallery.media.destroy');

        Route::get('/hotels/{hotel}/attractions', [HotelAttractionController::class, 'index'])->name('hotels.attractions.index');
        Route::post('/hotels/{hotel}/attractions/{attraction}', [HotelAttractionController::class, 'store'])->name('hotels.attractions.store');
        Route::put('/hotels/{hotel}/attractions/{attraction}', [HotelAttractionController::class, 'update'])->name('hotels.attractions.update');
        Route::patch('/hotels/{hotel}/attractions/{attraction}', [HotelAttractionController::class, 'update'])->name('hotels.attractions.patch');
        Route::delete('/hotels/{hotel}/attractions/{attraction}', [HotelAttractionController::class, 'destroy'])->name('hotels.attractions.destroy');

        Route::post('/provinces/{province}/featured-image', [PresentationMediaController::class, 'provinceImage'])->name('provinces.featured-image.store');
        Route::delete('/provinces/{province}/featured-image', [PresentationMediaController::class, 'deleteProvinceImage'])->name('provinces.featured-image.destroy');
        Route::post('/cities/{city}/featured-image', [PresentationMediaController::class, 'cityImage'])->name('cities.featured-image.store');
        Route::delete('/cities/{city}/featured-image', [PresentationMediaController::class, 'deleteCityImage'])->name('cities.featured-image.destroy');
        Route::post('/hotels/{hotel}/featured-image', [PresentationMediaController::class, 'hotelImage'])->name('hotels.featured-image.store');
        Route::delete('/hotels/{hotel}/featured-image', [PresentationMediaController::class, 'deleteHotelImage'])->name('hotels.featured-image.destroy');
        Route::post('/hotels/{hotel}/intro-video', [PresentationMediaController::class, 'hotelVideo'])->name('hotels.intro-video.store');
        Route::delete('/hotels/{hotel}/intro-video', [PresentationMediaController::class, 'deleteHotelVideo'])->name('hotels.intro-video.destroy');

        Route::get('/hotels/{hotel}/rooms', [HotelRoomController::class, 'index'])->name('hotels.rooms.index');
        Route::post('/hotels/{hotel}/rooms', [HotelRoomController::class, 'store'])->name('hotels.rooms.store');
        Route::get('/hotels/{hotel}/rooms/{room}', [HotelRoomController::class, 'show'])->name('hotels.rooms.show');
        Route::put('/hotels/{hotel}/rooms/{room}', [HotelRoomController::class, 'update'])->name('hotels.rooms.update');
        Route::patch('/hotels/{hotel}/rooms/{room}', [HotelRoomController::class, 'update'])->name('hotels.rooms.patch');
        Route::delete('/hotels/{hotel}/rooms/{room}', [HotelRoomController::class, 'destroy'])->name('hotels.rooms.destroy');

        Route::get('/hotels/{hotel}/rooms/{room}/meal-plans', [RoomMealPlanController::class, 'index'])->name('hotels.rooms.meal-plans.index');
        Route::post('/hotels/{hotel}/rooms/{room}/meal-plans', [RoomMealPlanController::class, 'store'])->name('hotels.rooms.meal-plans.store');
        Route::get('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}', [RoomMealPlanController::class, 'show'])->name('hotels.rooms.meal-plans.show');
        Route::put('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}', [RoomMealPlanController::class, 'update'])->name('hotels.rooms.meal-plans.update');
        Route::patch('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}', [RoomMealPlanController::class, 'update'])->name('hotels.rooms.meal-plans.patch');
        Route::delete('/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}', [RoomMealPlanController::class, 'destroy'])->name('hotels.rooms.meal-plans.destroy');

        Route::post('/hotels/{hotel}/amenities/{amenity}', [HotelAmenityController::class, 'attachHotel'])->name('hotels.amenities.attach');
        Route::delete('/hotels/{hotel}/amenities/{amenity}', [HotelAmenityController::class, 'detachHotel'])->name('hotels.amenities.detach');
        Route::post('/hotels/{hotel}/rooms/{room}/amenities/{amenity}', [HotelAmenityController::class, 'attachRoom'])->name('hotels.rooms.amenities.attach');
        Route::delete('/hotels/{hotel}/rooms/{room}/amenities/{amenity}', [HotelAmenityController::class, 'detachRoom'])->name('hotels.rooms.amenities.detach');

        Route::get('/hotels/{hotel}/policies', [HotelPolicyController::class, 'index'])->name('hotels.policies.index');
        Route::post('/hotels/{hotel}/policies', [HotelPolicyController::class, 'store'])->name('hotels.policies.store');
        Route::get('/hotels/{hotel}/policies/{policy}', [HotelPolicyController::class, 'show'])->name('hotels.policies.show');
        Route::put('/hotels/{hotel}/policies/{policy}', [HotelPolicyController::class, 'update'])->name('hotels.policies.update');
        Route::patch('/hotels/{hotel}/policies/{policy}', [HotelPolicyController::class, 'update'])->name('hotels.policies.patch');
        Route::delete('/hotels/{hotel}/policies/{policy}', [HotelPolicyController::class, 'destroy'])->name('hotels.policies.destroy');

        Route::get('/hotels/{hotel}/gallery/categories', [HotelGalleryController::class, 'categories'])->name('hotels.gallery.categories.index');
        Route::post('/hotels/{hotel}/gallery/categories', [HotelGalleryController::class, 'storeCategory'])->name('hotels.gallery.categories.store');
        Route::get('/hotels/{hotel}/gallery/categories/{category}', [HotelGalleryController::class, 'showCategory'])->name('hotels.gallery.categories.show');
        Route::put('/hotels/{hotel}/gallery/categories/{category}', [HotelGalleryController::class, 'updateCategory'])->name('hotels.gallery.categories.update');
        Route::patch('/hotels/{hotel}/gallery/categories/{category}', [HotelGalleryController::class, 'updateCategory'])->name('hotels.gallery.categories.patch');
        Route::delete('/hotels/{hotel}/gallery/categories/{category}', [HotelGalleryController::class, 'destroyCategory'])->name('hotels.gallery.categories.destroy');
        Route::get('/hotels/{hotel}/gallery/media', [HotelGalleryController::class, 'index'])->name('hotels.gallery.media.index');
        Route::post('/hotels/{hotel}/gallery/media', [HotelGalleryController::class, 'store'])->name('hotels.gallery.media.store');
        Route::post('/hotels/{hotel}/gallery/media/{media}', [HotelGalleryController::class, 'attach'])->name('hotels.gallery.media.attach');
        Route::patch('/hotels/{hotel}/gallery/media/{media}', [HotelGalleryController::class, 'updateMedia'])->name('hotels.gallery.media.update');
        Route::patch('/hotels/{hotel}/gallery/media/{media}/category', [HotelGalleryController::class, 'updateMediaCategory'])->name('hotels.gallery.media.category.update');
        Route::put('/hotels/{hotel}/gallery/media/order', [HotelGalleryController::class, 'reorder'])->name('hotels.gallery.media.reorder');
        Route::delete('/hotels/{hotel}/gallery/media/{media}', [HotelGalleryController::class, 'destroy'])->name('hotels.gallery.media.destroy');

        Route::get('/hotels/{hotel}/reviews', [AdminHotelReviewController::class, 'index'])->name('hotels.reviews.index');
        Route::patch('/hotels/{hotel}/reviews/{review}', [AdminHotelReviewController::class, 'update'])->name('hotels.reviews.update');
    });
