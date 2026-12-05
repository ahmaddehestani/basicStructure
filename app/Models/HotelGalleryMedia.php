<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class HotelGalleryMedia extends Pivot
{
    protected $table = 'hotel_gallery_media';

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }
}
