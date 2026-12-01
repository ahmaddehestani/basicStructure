<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\Support\DomainApiTestCase;

class AmenityApiTest extends DomainApiTestCase
{
    public function test_admin_can_create_amenity_category_and_amenity_and_public_lists_expose_them(): void
    {
        $this->signInAsAdmin();

        $category = $this->postJson('/api/v1/admin/amenity-categories', [
            'name' => 'Comfort',
            'slug' => 'comfort',
            'sort_order' => 2,
        ])->assertCreated()->assertJsonPath('data.name', 'Comfort');

        $amenity = $this->postJson('/api/v1/admin/amenities', [
            'amenity_category_id' => $category->json('data.id'),
            'name' => 'Air Conditioning',
            'slug' => 'air-conditioning',
        ])->assertCreated()->assertJsonPath('data.category.name', 'Comfort');

        $this->getJson('/api/v1/amenity-categories?q=Comfort')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'comfort');

        $this->getJson('/api/v1/amenities?category_id='.$category->json('data.id').'&q=Air')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $amenity->json('data.id'));
    }

    public function test_category_in_use_cannot_be_deleted(): void
    {
        $this->signInAsAdmin();
        $category = $this->createAmenityCategory();
        $this->createAmenity($category);

        $this->deleteJson('/api/v1/admin/amenity-categories/'.$category->getKey())
            ->assertStatus(409);
    }

    public function test_amenities_can_be_attached_and_detached_from_hotels_and_rooms(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);
        $category = $this->createAmenityCategory();
        $amenity = $this->createAmenity($category);

        $hotelAmenityRoute = '/api/v1/admin/hotels/'.$hotel->getKey().'/amenities/'.$amenity->getKey();
        $roomAmenityRoute = '/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey().'/amenities/'.$amenity->getKey();

        $this->postJson($hotelAmenityRoute)->assertOk();
        $this->postJson($hotelAmenityRoute)->assertOk();
        $this->assertDatabaseCount('amenity_hotel', 1);

        $this->postJson($roomAmenityRoute)->assertOk();
        $this->assertDatabaseHas('amenity_room', [
            'amenity_id' => $amenity->getKey(),
            'room_id' => $room->getKey(),
        ]);

        $this->deleteJson($hotelAmenityRoute)->assertOk();
        $this->deleteJson($roomAmenityRoute)->assertOk();
        $this->assertSame(0, DB::table('amenity_hotel')->count());
        $this->assertSame(0, DB::table('amenity_room')->count());
    }

    public function test_room_amenity_attachment_is_scoped_to_the_hotel(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $otherHotel = $this->createHotel($city);
        $room = $this->createRoom($otherHotel);
        $amenity = $this->createAmenity($this->createAmenityCategory());

        $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey().'/amenities/'.$amenity->getKey())
            ->assertNotFound();
    }
}
