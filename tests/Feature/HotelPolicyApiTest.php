<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class HotelPolicyApiTest extends DomainApiTestCase
{
    public function test_admin_can_create_update_and_order_hotel_policies(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $latePolicy = $this->createPolicy($hotel, ['title' => 'Late Policy', 'sort_order' => 20]);
        $earlyPolicy = $this->createPolicy($hotel, ['title' => 'Early Policy', 'sort_order' => 10]);

        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey().'/policies')
            ->assertOk()
            ->assertJsonPath('data.0.id', $earlyPolicy->getKey())
            ->assertJsonPath('data.1.id', $latePolicy->getKey());

        $created = $this->postJson('/api/v1/admin/hotels/'.$hotel->getKey().'/policies', [
            'title' => 'New Policy',
            'body' => 'Policy details',
            'sort_order' => 5,
        ])->assertCreated();

        $policyId = $created->json('data.id');

        $this->putJson('/api/v1/admin/hotels/'.$hotel->getKey().'/policies/'.$policyId, [
            'title' => 'Updated Policy',
            'body' => 'Updated details',
            'sort_order' => 1,
        ])->assertOk()->assertJsonPath('data.title', 'Updated Policy');

        $this->getJson('/api/v1/hotels/'.$hotel->slug)
            ->assertOk()
            ->assertJsonPath('data.policies.0.title', 'Updated Policy');
    }

    public function test_policy_routes_cannot_access_another_hotels_policy(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $otherHotel = $this->createHotel($city);
        $policy = $this->createPolicy($otherHotel);

        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey().'/policies/'.$policy->getKey())
            ->assertNotFound();
    }
}
