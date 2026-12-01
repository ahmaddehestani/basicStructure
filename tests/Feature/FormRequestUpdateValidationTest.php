<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class FormRequestUpdateValidationTest extends DomainApiTestCase
{
    public function test_create_still_requires_each_shared_form_requests_required_fields(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);

        $this->postJson('/api/v1/admin/cities', [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'slug']);
        $this->postJson('/api/v1/admin/streets', [])->assertUnprocessable()->assertJsonValidationErrors(['city_id', 'name']);
        $this->postJson('/api/v1/admin/amenity-categories', [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'slug']);
        $this->postJson('/api/v1/admin/amenities', [])->assertUnprocessable()->assertJsonValidationErrors(['amenity_category_id', 'name', 'slug']);
        $this->postJson('/api/v1/admin/hotels', [])->assertUnprocessable()->assertJsonValidationErrors(['city_id', 'name', 'slug']);
        $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms', [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'base_capacity']);
        $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey().'/meal-plans', [])->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/policies', [])->assertUnprocessable()->assertJsonValidationErrors(['title', 'body']);
        $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/gallery/categories', [])->assertUnprocessable()->assertJsonValidationErrors(['name', 'slug']);
    }

    public function test_patch_accepts_partial_fields_and_preserves_omitted_values(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity(['name' => 'Original City', 'slug' => 'original-city']);
        $street = $this->createStreet($city, ['name' => 'Original Street']);
        $hotel = $this->createHotel($city, [
            'name' => 'Original Hotel',
            'slug' => 'original-hotel',
            'street_id' => $street->getKey(),
            'description' => 'Existing description',
            'is_hunt' => true,
            'is_active' => true,
        ]);
        $room = $this->createRoom($hotel, ['name' => 'Original Room', 'extra_capacity' => 2]);
        $category = $this->createAmenityCategory(['name' => 'Original Category', 'slug' => 'original-category']);
        $amenity = $this->createAmenity($category, ['name' => 'Original Amenity', 'slug' => 'original-amenity']);

        $this->patchJson('/api/v1/admin/cities/'.$city->getKey(), ['name' => 'Updated City'])
            ->assertOk()->assertJsonPath('data.name', 'Updated City')->assertJsonPath('data.slug', 'original-city');
        $this->putJson('/api/v1/admin/cities/'.$city->getKey(), ['name' => 'Replaced City', 'slug' => 'original-city'])
            ->assertOk()->assertJsonPath('data.name', 'Replaced City');
        $this->patchJson('/api/v1/admin/streets/'.$street->getKey(), ['name' => 'Updated Street'])
            ->assertOk()->assertJsonPath('data.name', 'Updated Street')->assertJsonPath('data.city.id', $city->getKey());
        $this->putJson('/api/v1/admin/streets/'.$street->getKey(), ['city_id' => $city->getKey(), 'name' => 'Replaced Street'])
            ->assertOk()->assertJsonPath('data.name', 'Replaced Street');

        $this->patchJson('/api/v1/admin/amenity-categories/'.$category->getKey(), [
            'name' => 'Updated Category',
            'sort_order' => 0,
        ])->assertOk()->assertJsonPath('data.name', 'Updated Category')->assertJsonPath('data.slug', 'original-category')->assertJsonPath('data.sort_order', 0);
        $this->putJson('/api/v1/admin/amenity-categories/'.$category->getKey(), ['name' => 'Replaced Category', 'slug' => 'original-category'])
            ->assertOk()->assertJsonPath('data.name', 'Replaced Category');
        $this->patchJson('/api/v1/admin/amenities/'.$amenity->getKey(), ['name' => 'Updated Amenity'])
            ->assertOk()->assertJsonPath('data.name', 'Updated Amenity')->assertJsonPath('data.slug', 'original-amenity');
        $this->putJson('/api/v1/admin/amenities/'.$amenity->getKey(), [
            'amenity_category_id' => $category->getKey(),
            'name' => 'Replaced Amenity',
            'slug' => 'original-amenity',
        ])->assertOk()->assertJsonPath('data.name', 'Replaced Amenity');

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), [
            'is_hunt' => false,
            'is_active' => false,
            'street_id' => null,
            'description' => null,
        ])->assertOk()
            ->assertJsonPath('data.name', 'Original Hotel')
            ->assertJsonPath('data.slug', 'original-hotel')
            ->assertJsonPath('data.is_hunt', false)
            ->assertJsonPath('data.is_active', false)
            ->assertJsonPath('data.street', null)
            ->assertJsonPath('data.description', null);
        $this->putJson('/api/v1/admin/hotels/'.$hotel->getKey(), [
            'city_id' => $city->getKey(),
            'name' => 'Replaced Hotel',
            'slug' => 'original-hotel',
        ])->assertOk()->assertJsonPath('data.name', 'Replaced Hotel')->assertJsonPath('data.is_active', false);

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey(), ['extra_capacity' => 0])
            ->assertOk()->assertJsonPath('data.name', 'Original Room')->assertJsonPath('data.extra_capacity', 0);
        $this->putJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey(), [
            'name' => 'Replaced Room',
            'base_capacity' => 2,
        ])->assertOk()->assertJsonPath('data.name', 'Replaced Room')->assertJsonPath('data.extra_capacity', 0);

        $policy = $this->createPolicy($hotel, ['title' => 'Original Policy', 'sort_order' => 7]);
        $this->putJson('/api/v1/admin/hotels/'.$hotel->getKey().'/policies/'.$policy->getKey(), ['title' => 'Updated Policy'])
            ->assertOk()->assertJsonPath('data.title', 'Updated Policy')->assertJsonPath('data.body', 'Test policy details')->assertJsonPath('data.sort_order', 7);

        $mealPlan = $this->createMealPlan($room, ['name' => 'Original Plan', 'description' => 'Meal details']);
        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey().'/meal-plans/'.$mealPlan->getKey(), ['description' => null])
            ->assertOk()->assertJsonPath('data.name', 'Original Plan')->assertJsonPath('data.description', null);
        $this->putJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey().'/meal-plans/'.$mealPlan->getKey(), ['name' => 'Replaced Plan'])
            ->assertOk()->assertJsonPath('data.name', 'Replaced Plan')->assertJsonPath('data.description', null);

        $galleryCategory = $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/gallery/categories', [
            'name' => 'Room Views',
            'slug' => 'room-views',
        ])->assertCreated()->json('data');
        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/gallery/categories/'.$galleryCategory['id'], ['name' => 'Room Photos'])
            ->assertOk()->assertJsonPath('data.name', 'Room Photos')->assertJsonPath('data.slug', 'room-views');
        $this->putJson('/api/v1/admin/hotels/'.$hotel->getKey().'/gallery/categories/'.$galleryCategory['id'], [
            'name' => 'Replaced Gallery Category',
            'slug' => 'room-views',
        ])->assertOk()->assertJsonPath('data.name', 'Replaced Gallery Category');
    }

    public function test_invalid_null_zero_duplicate_unique_and_foreign_key_values_are_rejected(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity(['name' => 'Unique City', 'slug' => 'unique-city']);
        $duplicateCity = $this->createCity(['name' => 'Other City', 'slug' => 'other-city']);
        $street = $this->createStreet($city, ['name' => 'Valid Street']);
        $otherStreet = $this->createStreet($duplicateCity, ['name' => 'Foreign Street']);
        $hotel = $this->createHotel($city, ['slug' => 'unique-hotel']);
        $this->createHotel($city, ['name' => 'Second Hotel', 'slug' => 'second-hotel']);
        $room = $this->createRoom($hotel);
        $category = $this->createAmenityCategory(['slug' => 'unique-category']);
        $duplicateCategory = $this->createAmenityCategory(['name' => 'Second Category', 'slug' => 'second-category']);
        $amenity = $this->createAmenity($category, ['slug' => 'unique-amenity']);
        $policy = $this->createPolicy($hotel);
        $mealPlan = $this->createMealPlan($room);

        $this->patchJson('/api/v1/admin/cities/'.$city->getKey(), ['name' => null])
            ->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->patchJson('/api/v1/admin/cities/'.$city->getKey(), ['slug' => 'other-city'])
            ->assertUnprocessable()->assertJsonValidationErrors('slug');
        $this->patchJson('/api/v1/admin/cities/'.$city->getKey(), ['slug' => 'unique-city'])
            ->assertOk()->assertJsonPath('data.slug', 'unique-city');
        $this->patchJson('/api/v1/admin/streets/'.$street->getKey(), ['city_id' => 999999])
            ->assertUnprocessable()->assertJsonValidationErrors('city_id');
        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), ['slug' => 'second-hotel'])
            ->assertUnprocessable()->assertJsonValidationErrors('slug');
        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey(), ['street_id' => $otherStreet->getKey()])
            ->assertUnprocessable()->assertJsonValidationErrors('street_id');
        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey(), ['base_capacity' => 0])
            ->assertUnprocessable()->assertJsonValidationErrors('base_capacity');
        $this->patchJson('/api/v1/admin/amenity-categories/'.$category->getKey(), ['slug' => 'second-category'])
            ->assertUnprocessable()->assertJsonValidationErrors('slug');
        $this->patchJson('/api/v1/admin/amenities/'.$amenity->getKey(), ['amenity_category_id' => 999999])
            ->assertUnprocessable()->assertJsonValidationErrors('amenity_category_id');
        $this->putJson('/api/v1/admin/hotels/'.$hotel->getKey().'/policies/'.$policy->getKey(), ['title' => null])
            ->assertUnprocessable()->assertJsonValidationErrors('title');
        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey().'/meal-plans/'.$mealPlan->getKey(), ['name' => null])
            ->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->assertNotSame($duplicateCategory->getKey(), $category->getKey());
    }
}
