<?php

namespace App\Services;

use App\Models\Attraction;
use App\Models\Hotel;
use Illuminate\Database\UniqueConstraintViolationException;

class HotelAttractionService
{
    public function attach(Hotel $hotel, Attraction $attraction, array $data): void
    {
        try {
            $hotel->attractions()->attach($attraction->getKey(), $data);
        } catch (UniqueConstraintViolationException $exception) {
            abort(409, 'Attraction is already attached to this hotel.');
        }
    }

    public function find(Hotel $hotel, Attraction $attraction): Attraction
    {
        return $hotel->attractions()->with(['city', 'type'])->whereKey($attraction->getKey())->firstOrFail();
    }

    public function update(Hotel $hotel, Attraction $attraction, array $data): Attraction
    {
        $this->find($hotel, $attraction);
        if ($data !== []) $hotel->attractions()->updateExistingPivot($attraction->getKey(), $data);
        return $this->find($hotel, $attraction);
    }

    public function detach(Hotel $hotel, Attraction $attraction): void
    {
        $this->find($hotel, $attraction);
        $hotel->attractions()->detach($attraction->getKey());
    }
}
