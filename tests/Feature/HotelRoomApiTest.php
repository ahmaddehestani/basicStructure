<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class HotelRoomApiTest extends DomainApiTestCase
{
    public function test_admin_can_create_list_and_update_room_capacity(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);

        $created = $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms', [
            'name' => 'Twin Room',
            'base_capacity' => 2,
            'extra_capacity' => 1,
        ])->assertCreated()
            ->assertJsonPath('data.base_capacity', 2)
            ->assertJsonPath('data.extra_capacity', 1);

        $roomId = $created->json('data.id');

        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $roomId);

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$roomId, [
            'name' => 'Updated Twin Room',
            'base_capacity' => 3,
            'extra_capacity' => 0,
        ])->assertOk()
            ->assertJsonPath('data.name', 'Updated Twin Room')
            ->assertJsonPath('data.base_capacity', 3)
            ->assertJsonPath('data.extra_capacity', 0);
    }

    public function test_invalid_room_capacity_and_cross_hotel_room_access_are_rejected(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $otherHotel = $this->createHotel($city);
        $otherRoom = $this->createRoom($otherHotel);

        $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms', [
            'name' => 'Invalid Room',
            'base_capacity' => 0,
        ])->assertUnprocessable()->assertJsonValidationErrors('base_capacity');

        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$otherRoom->getKey())
            ->assertNotFound();
    }

    public function test_admin_can_manage_meal_plans_and_cannot_cross_scope_them(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $otherHotel = $this->createHotel($city);
        $room = $this->createRoom($hotel);
        $otherRoom = $this->createRoom($otherHotel);
        $mealPlan = $this->createMealPlan($room, ['name' => 'Breakfast']);

        $base = '/api/v1/admin/hotels/'.$hotel->getKey().'/rooms/'.$room->getKey().'/meal-plans';

        $this->getJson($base)->assertOk()->assertJsonCount(1, 'data')->assertJsonPath('data.0.name', 'Breakfast');

        $this->patchJson($base.'/'.$mealPlan->getKey(), ['name' => 'Half Board'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Half Board');

        $crossScope = '/api/v1/admin/hotels/'.$otherHotel->getKey().'/rooms/'.$otherRoom->getKey().'/meal-plans/'.$mealPlan->getKey();
        $this->getJson($crossScope)->assertNotFound();
    }
}
