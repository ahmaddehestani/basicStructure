<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminCityResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'province_id' => $this->province_id, 'name' => $this->name, 'slug' => $this->slug, 'description' => $this->description, 'short_description' => $this->short_description, 'is_featured_homepage' => $this->is_featured_homepage, 'is_featured_blog' => $this->is_featured_blog, 'homepage_sort_order' => $this->homepage_sort_order, 'blog_sort_order' => $this->blog_sort_order, 'province' => ProvinceResource::make($this->whenLoaded('province')), 'featured_image' => MediaResource::make($this->whenLoaded('featuredImageMedia'))];
    }
}
