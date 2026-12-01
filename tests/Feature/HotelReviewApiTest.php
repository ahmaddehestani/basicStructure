<?php

namespace Tests\Feature;

use Tests\Support\DomainApiTestCase;

class HotelReviewApiTest extends DomainApiTestCase
{
    public function test_public_reviews_and_average_include_approved_reviews_only(): void
    {
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $approvedReview = $this->createReview($hotel, [
            'author_name' => 'Approved Reviewer',
            'rating' => 4,
            'is_approved' => true,
            'manager_reply' => 'Thank you',
        ]);
        $this->createReview($hotel, [
            'author_name' => 'Pending Reviewer',
            'rating' => 1,
            'is_approved' => false,
        ]);

        $this->getJson('/api/v1/hotels/'.$hotel->slug.'/reviews')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.author_name', 'Approved Reviewer')
            ->assertJsonPath('data.0.manager_reply', 'Thank you')
            ->assertJsonMissing(['author_name' => 'Pending Reviewer']);

        $this->getJson('/api/v1/hotels/'.$hotel->slug)
            ->assertOk()
            ->assertJsonPath('data.average_rating', 4);

        $this->assertNotNull($approvedReview->getKey());
    }

    public function test_admin_can_filter_moderate_and_reply_to_reviews(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $approved = $this->createReview($hotel, ['is_approved' => true]);
        $pending = $this->createReview($hotel, ['is_approved' => false]);

        $this->getJson('/api/v1/admin/hotels/'.$hotel->getKey().'/reviews?is_approved=0')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $pending->getKey());

        $response = $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/reviews/'.$pending->getKey(), [
            'is_approved' => true,
            'manager_reply' => 'We appreciate your feedback.',
        ])->assertOk()
            ->assertJsonPath('data.is_approved', true)
            ->assertJsonPath('data.manager_reply', 'We appreciate your feedback.');

        $this->assertNotNull($response->json('data.manager_replied_at'));
        $this->getJson('/api/v1/hotels/'.$hotel->slug.'/reviews')->assertJsonCount(2, 'data');

        $this->assertDatabaseHas('hotel_reviews', [
            'id' => $approved->getKey(),
            'is_approved' => true,
        ]);
    }

    public function test_review_moderation_is_scoped_to_its_hotel(): void
    {
        $this->signInAsAdmin();
        $city = $this->createCity();
        $hotel = $this->createHotel($city);
        $otherHotel = $this->createHotel($city);
        $review = $this->createReview($otherHotel, ['is_approved' => false]);

        $this->patchJson('/api/v1/admin/hotels/'.$hotel->getKey().'/reviews/'.$review->getKey(), [
            'is_approved' => true,
        ])->assertNotFound();
    }
}
