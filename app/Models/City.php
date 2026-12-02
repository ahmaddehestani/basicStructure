<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class City extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = ['province_id', 'name', 'slug', 'description', 'short_description', 'is_featured_homepage', 'is_featured_blog', 'homepage_sort_order', 'blog_sort_order'];

    protected $casts = ['is_featured_homepage' => 'boolean', 'is_featured_blog' => 'boolean', 'homepage_sort_order' => 'integer', 'blog_sort_order' => 'integer'];

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function featuredImageMedia(): MorphOne
    {
        return $this->media()->one()->where('collection_name', 'featured_image');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')->singleFile();
    }

    public function streets(): HasMany
    {
        return $this->hasMany(Street::class);
    }

    public function hotels(): HasMany
    {
        return $this->hasMany(Hotel::class);
    }
}
