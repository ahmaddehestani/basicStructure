<?php

namespace Tests\Feature;

use App\Models\Attraction;
use App\Models\AttractionType;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\Support\DomainApiTestCase;

class HotelAttractionApiTest extends DomainApiTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('attraction_types', function (Blueprint $table): void {
            $table->id(); $table->string('name'); $table->string('slug')->unique(); $table->boolean('is_active')->default(true); $table->unsignedSmallInteger('sort_order')->default(0); $table->timestamps();
        });
        Schema::create('attractions', function (Blueprint $table): void {
            $table->id(); $table->foreignId('city_id')->constrained(); $table->foreignId('attraction_type_id')->constrained('attraction_types'); $table->string('name'); $table->text('address')->nullable(); $table->text('description')->nullable(); $table->boolean('is_active')->default(true); $table->unsignedSmallInteger('sort_order')->default(0); $table->timestamps();
        });
        Schema::create('attraction_hotel', function (Blueprint $table): void {
            $table->foreignId('hotel_id')->constrained(); $table->foreignId('attraction_id')->constrained(); $table->unsignedInteger('distance_meters')->nullable(); $table->unsignedInteger('drive_minutes')->nullable(); $table->unsignedInteger('walk_minutes')->nullable(); $table->unsignedInteger('sort_order')->default(0); $table->timestamps(); $table->primary(['hotel_id', 'attraction_id']);
        });
    }

    public function test_admin_can_attach_update_and_detach_without_deleting_attraction(): void
    {
        $this->signInAsAdmin(); $city = $this->createCity(); $hotel = $this->createHotel($city);
        $type = AttractionType::query()->create(['name' => 'Museum', 'slug' => 'museum']);
        $attraction = Attraction::query()->create(['name' => 'Museum', 'city_id' => $city->id, 'attraction_type_id' => $type->id]);
        $url = '/api/v1/admin/hotels/'.$hotel->id.'/attractions/'.$attraction->id;
        $this->postJson($url, ['distance_meters' => -1])->assertUnprocessable();
        $this->postJson($url, ['walk_minutes' => -1])->assertUnprocessable();
        $this->postJson($url, ['distance_meters' => 1250, 'drive_minutes' => 0, 'walk_minutes' => null])->assertCreated()->assertJsonPath('data.distance_kilometers', 1.25);
        $this->postJson($url, [])->assertStatus(409);
        $this->patchJson($url, ['distance_meters' => 0])->assertOk()->assertJsonPath('data.drive_minutes', 0);
        $this->putJson($url, ['distance_meters' => null])->assertOk()->assertJsonPath('data.distance_kilometers', null);
        $other = $this->createHotel($city);
        $this->deleteJson('/api/v1/admin/hotels/'.$other->id.'/attractions/'.$attraction->id)->assertNotFound();
        $this->getJson('/api/v1/admin/hotels/'.$hotel->id.'/attractions')->assertOk()->assertJsonPath('data.0.id', $attraction->id);
        $this->deleteJson($url)->assertOk();
        $this->assertDatabaseHas('attractions', ['id' => $attraction->id]);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()->assertJsonCount(0, 'data.attractions');
    }

    public function test_public_detail_filters_inactive_attractions_and_types_and_orders_stably(): void
    {
        $city = $this->createCity(); $hotel = $this->createHotel($city);
        $active = AttractionType::query()->create(['name' => 'Active', 'slug' => 'active']);
        $inactive = AttractionType::query()->create(['name' => 'Inactive', 'slug' => 'inactive', 'is_active' => false]);
        $first = Attraction::query()->create(['name' => 'First', 'city_id' => $city->id, 'attraction_type_id' => $active->id]);
        $second = Attraction::query()->create(['name' => 'Second', 'city_id' => $city->id, 'attraction_type_id' => $active->id]);
        $hidden = Attraction::query()->create(['name' => 'Hidden', 'city_id' => $city->id, 'attraction_type_id' => $active->id, 'is_active' => false]);
        $hiddenType = Attraction::query()->create(['name' => 'Hidden type', 'city_id' => $city->id, 'attraction_type_id' => $inactive->id]);
        $hotel->attractions()->attach([$first->id => ['sort_order' => 2], $second->id => ['sort_order' => 1], $hidden->id => [], $hiddenType->id => []]);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertOk()->assertJsonCount(2, 'data.attractions')->assertJsonPath('data.attractions.0.id', $second->id);
        $hotel->update(['is_published' => false]);
        $this->getJson('/api/v1/hotels/'.$hotel->slug)->assertNotFound();
    }

    public function test_admin_authentication_is_required(): void
    {
        $this->getJson('/api/v1/admin/hotels/1/attractions')->assertUnauthorized();
        $user = User::query()->create(['name' => 'User', 'email' => 'user@example.test', 'password' => 'test-password']);
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/admin/hotels/1/attractions')->assertForbidden();
    }
}
