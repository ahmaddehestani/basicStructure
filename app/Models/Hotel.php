<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Hotel extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'city_id',
        'hotel_type_id',
        'street_id',
        'name',
        'full_name',
        'slug',
        'description',
        'short_description',
        'star_rating',
        'address',
        'year_built',
        'year_renovated',
        'floor_count',
        'total_rooms',
        'check_in_time',
        'check_out_time',
        'sort_order',
        'is_hunt',
        'is_active',
        'is_published',
    ];

    protected $casts = [
        'is_hunt' => 'boolean',
        'is_active' => 'boolean',
        'is_published' => 'boolean',
        'star_rating' => 'integer',
        'year_built' => 'integer',
        'year_renovated' => 'integer',
        'floor_count' => 'integer',
        'total_rooms' => 'integer',
        'sort_order' => 'integer',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function hotelType(): BelongsTo
    {
        return $this->belongsTo(HotelType::class);
    }

    public function street(): BelongsTo
    {
        return $this->belongsTo(Street::class);
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class, 'amenity_hotel');
    }

    public function attractions(): BelongsToMany
    {
        return $this->belongsToMany(Attraction::class)->withPivot(['distance_meters', 'drive_minutes', 'walk_minutes', 'sort_order'])->withTimestamps();
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    public function galleryMedia(): MorphMany
    {
        return $this->morphMany(GalleryMedia::class, 'model')->whereIn('collection_name', ['hotel-images', 'hotel-videos']);
    }

    public function sharedGalleryMedia(): BelongsToMany
    {
        return $this->belongsToMany(GalleryMedia::class, 'hotel_gallery_media', 'hotel_id', 'media_id')
            ->using(HotelGalleryMedia::class)
            ->withPivot(['gallery_category_id', 'is_active', 'sort_order'])
            ->withTimestamps();
    }

    public function featuredImageMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'featured_image');
    }

    public function introVideoMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'intro_video');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')->singleFile();
        $this->addMediaCollection('intro_video')->singleFile();
    }

    public function policies(): HasMany
    {
        return $this->hasMany(HotelPolicy::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(HotelReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true);
    }

    public function getAverageRatingAttribute(): ?float
    {
        $average = $this->approvedReviews()->avg('rating');

        return $average === null ? null : round((float) $average, 2);
    }
}
