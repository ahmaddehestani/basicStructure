<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;
use App\Models\Province;

class GeographyApiTest extends DomainApiTestCase
{
    public function test_public_city_and_city_street_lists_are_searchable_and_paginated(): void
    {
        $shiraz = $this->createCity(['name' => 'Shiraz', 'slug' => 'shiraz']);
        $tabriz = $this->createCity(['name' => 'Tabriz', 'slug' => 'tabriz']);
        $this->createStreet($shiraz, ['name' => 'Valiasr Street']);
        $this->createStreet($shiraz, ['name' => 'Azadi Street']);
        $this->createStreet($tabriz, ['name' => 'Valiasr Avenue']);

        $this->getJson('/api/v1/cities?q=Shiraz&per_page=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'shiraz')
            ->assertJsonPath('meta.per_page', 1);

        $this->getJson('/api/v1/cities/'.$shiraz->slug.'/streets?q=Valiasr')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Valiasr Street');
    }

    public function test_admin_can_create_update_and_delete_a_city(): void
    {
        $this->signInAsAdmin();

        $created = $this->postJson('/api/v1/admin/cities', [
            'province_id' => Province::query()->firstOrCreate(['slug' => 'province-r'], ['name' => 'Province R'])->getKey(),
            'name' => 'Rasht',
            'slug' => 'rasht',
        ])->assertCreated()->assertJsonPath('data.slug', 'rasht');

        $cityId = $created->json('data.id');

        $this->putJson('/api/v1/admin/cities/'.$cityId, [
            'name' => 'Rasht Updated',
            'slug' => 'rasht-updated',
        ])->assertOk()->assertJsonPath('data.name', 'Rasht Updated');

        $this->getJson('/api/v1/admin/cities/'.$cityId)
            ->assertOk()
            ->assertJsonPath('data.slug', 'rasht-updated');

        $this->deleteJson('/api/v1/admin/cities/'.$cityId)->assertOk();

        $this->assertDatabaseMissing('cities', ['id' => $cityId]);
    }

    public function test_city_in_use_and_invalid_street_data_are_rejected(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity(['name' => 'Yazd', 'slug' => 'yazd']);
        $this->createStreet($city, ['name' => 'Test Street']);

        $this->deleteJson('/api/v1/admin/cities/'.$city->getKey())->assertStatus(409);

        $this->postJson('/api/v1/admin/streets', [
            'city_id' => 999999,
            'name' => 'Missing City Street',
        ])->assertUnprocessable()->assertJsonValidationErrors('city_id');
    }

    public function test_admin_can_manage_streets_within_their_city(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity(['name' => 'Kerman', 'slug' => 'kerman']);

        $created = $this->postJson('/api/v1/admin/streets', [
            'city_id' => $city->getKey(),
            'name' => 'Imam Street',
        ])->assertCreated()->assertJsonPath('data.city.id', $city->getKey());

        $streetId = $created->json('data.id');

        $this->putJson('/api/v1/admin/streets/'.$streetId, [
            'city_id' => $city->getKey(),
            'name' => 'Imam Khomeini Street',
        ])->assertOk()->assertJsonPath('data.name', 'Imam Khomeini Street');

        $this->deleteJson('/api/v1/admin/streets/'.$streetId)->assertOk();
    }
}
