<?php

namespace Tests\Feature;

use App\Models\HotelType;
use Illuminate\Http\UploadedFile;
use Tests\Support\DomainApiTestCase;

class GeographyHotelMasterDataApiTest extends DomainApiTestCase
{
    public function test_admin_manages_provinces_and_hotel_types_and_public_lists_hide_inactive_types(): void
    {
        $this->signInAsAdmin();
        $province = $this->postJson('/api/v1/admin/provinces', ['name' => 'Fars', 'slug' => 'fars'])
            ->assertCreated()->json('data');
        $type = $this->postJson('/api/v1/admin/hotel-types', ['name' => 'Hotel', 'slug' => 'hotel'])
            ->assertCreated()->json('data');

        $this->getJson('/api/v1/provinces')->assertOk()->assertJsonPath('data.0.slug', 'fars');
        $this->getJson('/api/v1/hotel-types')->assertOk()->assertJsonPath('data.0.slug', 'hotel');

        $this->patchJson('/api/v1/admin/hotel-types/'.$type['id'], ['is_active' => false])->assertOk();
        $this->getJson('/api/v1/hotel-types')->assertOk()->assertJsonMissing(['slug' => 'hotel']);
        $this->deleteJson('/api/v1/admin/provinces/'.$province['id'])->assertOk();
    }

    public function test_city_featured_sections_use_independent_sort_orders_and_public_detail_has_description(): void
    {
        $first = $this->createCity(['name' => 'Zulu', 'slug' => 'zulu', 'is_featured_homepage' => true, 'homepage_sort_order' => 2, 'description' => 'City detail']);
        $second = $this->createCity(['name' => 'Alpha', 'slug' => 'alpha', 'is_featured_homepage' => true, 'homepage_sort_order' => 1, 'is_featured_blog' => true, 'blog_sort_order' => 4]);

        $this->getJson('/api/v1/cities?is_featured_homepage=1')
            ->assertOk()->assertJsonPath('data.0.id', $second->getKey());
        $this->getJson('/api/v1/cities?is_featured_blog=1')
            ->assertOk()->assertJsonPath('data.0.id', $second->getKey());
        $this->getJson('/api/v1/cities/'.$first->slug)
            ->assertOk()->assertJsonPath('data.description', 'City detail');
    }

    public function test_hotel_master_fields_are_validated_and_public_cards_hide_full_description(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $type = HotelType::query()->firstOrCreate(['slug' => 'master-test-type'], ['name' => 'Master Test Type']);
        $futureYear = 3000;

        $this->postJson('/api/v1/admin/hotels', [
            'city_id' => $city->getKey(), 'hotel_type_id' => $type->getKey(),
            'name' => 'Invalid Star Hotel', 'slug' => 'invalid-star-hotel', 'star_rating' => 6,
        ])->assertUnprocessable()->assertJsonValidationErrors('star_rating');

        $this->postJson('/api/v1/admin/hotels', [
            'city_id' => $city->getKey(), 'hotel_type_id' => $type->getKey(),
            'name' => 'Future Hotel', 'slug' => 'future-hotel', 'year_built' => $futureYear,
        ])->assertUnprocessable()->assertJsonValidationErrors('year_built');

        $hotel = $this->createHotel($city, ['description' => 'Long private content', 'short_description' => 'Card content', 'is_hunt' => true]);
        $this->getJson('/api/v1/hotels')->assertOk()
            ->assertJsonPath('data.0.is_hunt', true)
            ->assertJsonPath('data.0.short_description', 'Card content')
            ->assertJsonMissingPath('data.0.description');
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()
            ->assertJsonPath('data.description', 'Long private content');
    }

    public function test_admin_can_upload_a_separate_city_featured_image(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();

        $this->post('/api/v1/admin/cities/'.$city->getKey().'/featured-image', [
            'file' => UploadedFile::fake()->image('cover.jpg', 16, 16),
        ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('data.mime_type', 'image/jpeg');

        $this->assertDatabaseHas('media', [
            'model_type' => $city::class,
            'model_id' => $city->getKey(),
            'collection_name' => 'featured_image',
        ]);
    }
}
