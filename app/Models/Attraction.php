<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Attraction extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = ['city_id', 'attraction_type_id', 'name', 'address', 'description', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(AttractionType::class, 'attraction_type_id');
    }

    public function hotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class)->withPivot(['distance_meters', 'drive_minutes', 'walk_minutes', 'sort_order'])->withTimestamps();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')->singleFile();
    }
}
