<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryMediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'mime_type' => $this->mime_type,
            'url' => $this->getUrl(),
            'category' => $this->whenPivotLoaded('hotel_gallery_media', fn () => GalleryCategoryResource::make($this->pivot->getRelation('category'))),
            'is_active' => $this->whenPivotLoaded('hotel_gallery_media', fn () => $this->pivot->is_active),
            'sort_order' => $this->whenPivotLoaded('hotel_gallery_media', fn () => $this->pivot->sort_order),
        ];
    }
}
