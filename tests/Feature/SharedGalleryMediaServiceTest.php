<?php

namespace Tests\Feature;

use App\Models\GalleryMedia;
use App\Models\SharedMediaOwner;
use App\Services\SharedGalleryMediaService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\Support\DomainApiTestCase;

class SharedGalleryMediaServiceTest extends DomainApiTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('shared_media_owners', function (Blueprint $table): void {
            $table->id();
            $table->timestamps();
        });
        Schema::create('hotel_gallery_media', function (Blueprint $table): void {
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->foreignId('gallery_category_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->primary(['hotel_id', 'media_id']);
        });
    }

    public function test_independently_owned_media_can_be_attached_to_two_hotels(): void
    {
        $city = $this->createCity();
        $first = $this->createHotel($city);
        $second = $this->createHotel($city);
        $owner = SharedMediaOwner::query()->create([]);
        $media = new GalleryMedia();
        $media->forceFill(['model_type' => $owner->getMorphClass(), 'model_id' => $owner->id, 'collection_name' => 'hotel-images', 'mime_type' => 'image/jpeg', 'name' => 'test', 'file_name' => 'test.jpg', 'disk' => 'public', 'size' => 1, 'manipulations' => [], 'custom_properties' => [], 'generated_conversions' => [], 'responsive_images' => []])->save();
        $service = app(SharedGalleryMediaService::class);

        $service->attach($first, $media, ['is_active' => true, 'sort_order' => 1]);
        $service->attach($second, $media, ['is_active' => false, 'sort_order' => 2]);
        $service->detach($first, $media);

        $this->assertDatabaseHas('hotel_gallery_media', ['hotel_id' => $second->id, 'media_id' => $media->id, 'is_active' => false, 'sort_order' => 2]);
        $this->assertDatabaseHas('media', ['id' => $media->id, 'model_id' => $owner->id]);
    }

    public function test_detaching_one_hotel_keeps_the_media_and_the_other_hotel_link(): void
    {
        $city = $this->createCity();
        $first = $this->createHotel($city);
        $second = $this->createHotel($city);
        $media = new GalleryMedia();
        $media->forceFill(['model_type' => $first->getMorphClass(), 'model_id' => $first->id, 'collection_name' => 'hotel-images', 'name' => 'test', 'file_name' => 'test.jpg', 'disk' => 'public', 'size' => 1, 'manipulations' => [], 'custom_properties' => [], 'generated_conversions' => [], 'responsive_images' => []])->save();
        $first->sharedGalleryMedia()->attach($media->id, ['sort_order' => 1]);
        $second->sharedGalleryMedia()->attach($media->id, ['sort_order' => 2]);

        app(SharedGalleryMediaService::class)->detach($first, $media);

        $this->assertDatabaseMissing('hotel_gallery_media', ['hotel_id' => $first->id, 'media_id' => $media->id]);
        $this->assertDatabaseHas('hotel_gallery_media', ['hotel_id' => $second->id, 'media_id' => $media->id, 'sort_order' => 2]);
        $this->assertDatabaseHas('media', ['id' => $media->id]);
    }

    public function test_update_cannot_modify_a_link_belonging_to_another_hotel(): void
    {
        $city = $this->createCity();
        $first = $this->createHotel($city);
        $second = $this->createHotel($city);
        $media = new GalleryMedia();
        $media->forceFill(['model_type' => $first->getMorphClass(), 'model_id' => $first->id, 'collection_name' => 'hotel-images', 'name' => 'test', 'file_name' => 'test.jpg', 'disk' => 'public', 'size' => 1, 'manipulations' => [], 'custom_properties' => [], 'generated_conversions' => [], 'responsive_images' => []])->save();
        $first->sharedGalleryMedia()->attach($media->id);

        $this->expectException(NotFoundHttpException::class);
        app(SharedGalleryMediaService::class)->update($second, $media, ['is_active' => false]);
    }

    public function test_deleting_a_shared_media_record_is_rejected_while_it_has_links(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $owner = SharedMediaOwner::query()->create([]);
        $media = new GalleryMedia();
        $media->forceFill(['model_type' => $owner->getMorphClass(), 'model_id' => $owner->id, 'collection_name' => 'hotel-images', 'mime_type' => 'image/jpeg', 'name' => 'test', 'file_name' => 'test.jpg', 'disk' => 'public', 'size' => 1, 'manipulations' => [], 'custom_properties' => [], 'generated_conversions' => [], 'responsive_images' => []])->save();
        $hotel->sharedGalleryMedia()->attach($media->id);
        $this->signInAsAdmin();

        $this->deleteJson('/api/v1/admin/gallery/media/'.$media->id)->assertStatus(409);
        $this->assertDatabaseHas('media', ['id' => $media->id]);
        $this->assertDatabaseHas('hotel_gallery_media', ['hotel_id' => $hotel->id, 'media_id' => $media->id]);
    }
}
