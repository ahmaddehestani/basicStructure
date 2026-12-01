<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'author_name' => $this->author_name,
            'rating' => $this->rating,
            'body' => $this->body,
            'manager_reply' => $this->manager_reply,
            'created_at' => $this->created_at?->toDateString(),
        ];
    }
}
