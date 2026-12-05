<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\Support\DomainApiTestCase;

class AttractionManagementApiTest extends DomainApiTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('attraction_types', function (Blueprint $table): void {
            $table->id(); $table->string('name'); $table->string('slug')->unique();
            $table->boolean('is_active')->default(true); $table->unsignedSmallInteger('sort_order')->default(0); $table->timestamps();
        });
        Schema::create('attractions', function (Blueprint $table): void {
            $table->id(); $table->foreignId('city_id')->constrained()->restrictOnDelete();
            $table->foreignId('attraction_type_id')->constrained()->restrictOnDelete();
            $table->string('name'); $table->text('address')->nullable(); $table->text('description')->nullable();
            $table->boolean('is_active')->default(true); $table->unsignedSmallInteger('sort_order')->default(0); $table->timestamps();
        });
    }

    public function test_authentication_and_admin_role_are_required(): void
    {
        $this->getJson('/api/v1/admin/attractions')->assertUnauthorized();
        $user = User::query()->create(['name' => 'User', 'email' => 'user@example.test', 'password' => 'test-password']);
        $this->actingAs($user, 'sanctum')->getJson('/api/v1/admin/attraction-types')->assertForbidden();
    }

    public function test_admin_manages_types_and_attractions_with_filters_and_validation(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $type = $this->postJson('/api/v1/admin/attraction-types', ['name' => 'Museum', 'slug' => 'museum'])->assertCreated()->json('data.id');
        $this->patchJson('/api/v1/admin/attraction-types/'.$type, ['name' => 'Museums', 'is_active' => false, 'sort_order' => 2])->assertOk()->assertJsonPath('data.is_active', false);
        $this->getJson('/api/v1/admin/attraction-types?q=Museums&is_active=0&per_page=1')->assertOk()->assertJsonCount(1, 'data');
        $this->postJson('/api/v1/admin/attractions', ['name' => 'Invalid', 'city_id' => 999999, 'attraction_type_id' => 999999])->assertUnprocessable()->assertJsonValidationErrors(['city_id', 'attraction_type_id']);
        $id = $this->postJson('/api/v1/admin/attractions', ['name' => 'Museum One', 'city_id' => $city->id, 'attraction_type_id' => $type])->assertCreated()->assertJsonPath('data.type.id', $type)->json('data.id');
        $this->deleteJson('/api/v1/admin/attraction-types/'.$type)->assertStatus(409);
        $this->patchJson('/api/v1/admin/attractions/'.$id, ['name' => 'Museum Two', 'is_active' => false, 'sort_order' => 1])->assertOk()->assertJsonPath('data.is_active', false);
        $this->getJson('/api/v1/admin/attractions?q=Two&city_id='.$city->id.'&attraction_type_id='.$type.'&is_active=0&per_page=1')->assertOk()->assertJsonPath('data.0.id', $id)->assertJsonStructure(['data', 'links', 'meta']);
        $this->getJson('/api/v1/admin/attractions/'.$id)->assertOk()->assertJsonPath('data.city.id', $city->id);
        $this->deleteJson('/api/v1/admin/attractions/'.$id)->assertOk();
        $this->deleteJson('/api/v1/admin/attraction-types/'.$type)->assertOk();
    }
}
