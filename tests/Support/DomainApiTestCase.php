<?php

namespace Tests\Support;

use App\Models\Amenity;
use App\Models\AmenityCategory;
use App\Models\City;
use App\Models\Hotel;
use App\Models\HotelType;
use App\Models\Province;
use App\Models\HotelPolicy;
use App\Models\HotelReview;
use App\Models\Room;
use App\Models\RoomMealPlan;
use App\Models\Street;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Tests\Concerns\CreatesProjectTestSchema;
use Tests\TestCase;

abstract class DomainApiTestCase extends TestCase
{
    use CreatesProjectTestSchema;

    protected function setUp(): void
    {
        parent::setUp();
        $this->createProjectTestSchema();
    }

    protected function createAdmin(): User
    {
        $role = Role::query()->firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $admin = User::query()->create([
            'name' => 'Test Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
        ]);
        $admin->assignRole($role);

        return $admin;
    }

    protected function signInAsAdmin(): User
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin, 'sanctum');

        return $admin;
    }

    protected function createCity(array $attributes = []): City
    {
        static $sequence = 0;
        $sequence++;

        $province = Province::query()->firstOrCreate(['slug' => 'test-province'], ['name' => 'Test Province']);

        return City::query()->create(array_merge([
            'province_id' => $province->getKey(),
            'name' => 'Test City '.$sequence,
            'slug' => 'test-city-'.$sequence,
        ], $attributes));
    }

    protected function createStreet(City $city, array $attributes = []): Street
    {
        return Street::query()->create(array_merge([
            'city_id' => $city->getKey(),
            'name' => 'Test Street',
        ], $attributes));
    }

    protected function createHotel(City $city, array $attributes = []): Hotel
    {
        static $sequence = 0;
        $sequence++;

        $type = HotelType::query()->firstOrCreate(['slug' => 'test-hotel-type'], ['name' => 'Test Hotel Type']);

        return Hotel::query()->create(array_merge([
            'city_id' => $city->getKey(),
            'hotel_type_id' => $type->getKey(),
            'name' => 'Test Hotel '.$sequence,
            'slug' => 'test-hotel-'.$sequence,
            'description' => 'Test hotel description',
            'is_hunt' => false,
            'is_active' => true,
            'is_published' => true,
        ], $attributes));
    }

    protected function createAmenityCategory(array $attributes = []): AmenityCategory
    {
        static $sequence = 0;
        $sequence++;

        return AmenityCategory::query()->create(array_merge([
            'name' => 'Test Category '.$sequence,
            'slug' => 'test-category-'.$sequence,
        ], $attributes));
    }

    protected function createAmenity(AmenityCategory $category, array $attributes = []): Amenity
    {
        static $sequence = 0;
        $sequence++;

        return Amenity::query()->create(array_merge([
            'amenity_category_id' => $category->getKey(),
            'name' => 'Test Amenity '.$sequence,
            'slug' => 'test-amenity-'.$sequence,
        ], $attributes));
    }

    protected function createRoom(Hotel $hotel, array $attributes = []): Room
    {
        return Room::query()->create(array_merge([
            'hotel_id' => $hotel->getKey(),
            'name' => 'Test Room',
            'base_capacity' => 2,
            'extra_capacity' => 0,
        ], $attributes));
    }

    protected function createMealPlan(Room $room, array $attributes = []): RoomMealPlan
    {
        static $sequence = 0;
        $sequence++;

        return RoomMealPlan::query()->create(array_merge([
            'room_id' => $room->getKey(),
            'name' => 'Test Plan '.$sequence,
        ], $attributes));
    }

    protected function createPolicy(Hotel $hotel, array $attributes = []): HotelPolicy
    {
        static $sequence = 0;
        $sequence++;

        return HotelPolicy::query()->create(array_merge([
            'hotel_id' => $hotel->getKey(),
            'title' => 'Test Policy '.$sequence,
            'body' => 'Test policy details',
            'sort_order' => 0,
        ], $attributes));
    }

    protected function createReview(Hotel $hotel, array $attributes = []): HotelReview
    {
        static $sequence = 0;
        $sequence++;

        return HotelReview::query()->create(array_merge([
            'hotel_id' => $hotel->getKey(),
            'author_name' => 'Test Reviewer '.$sequence,
            'rating' => 5,
            'body' => 'Test review',
            'is_approved' => true,
        ], $attributes));
    }
}
