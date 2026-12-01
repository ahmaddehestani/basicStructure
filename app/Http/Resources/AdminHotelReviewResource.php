<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminHotelReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'author_name' => $this->author_name,
            'rating' => $this->rating,
            'body' => $this->body,
            'is_approved' => $this->is_approved,
            'manager_reply' => $this->manager_reply,
            'manager_replied_at' => $this->manager_replied_at,
            'created_at' => $this->created_at,
        ];
    }
}
