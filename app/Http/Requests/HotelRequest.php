<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class HotelRequest extends ApiFormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $cityId = $this->input('city_id') ?? $this->routeValue('hotel', 'city_id');
        $hotel = $this->route('hotel');
        $hotelTypeRule = Rule::exists('hotel_types', 'id')->where(function ($query) use ($hotel): void {
            if ($hotel && (int) $this->input('hotel_type_id') === (int) $hotel->hotel_type_id) {
                return;
            }

            $query->where('is_active', true);
        });

        return [
            'city_id' => [...$this->requiredForCreate(), 'integer', 'exists:cities,id'],
            'street_id' => [
                'sometimes',
                'nullable',
                'integer',
                Rule::exists('streets', 'id')->where('city_id', $cityId),
            ],
            'name' => [...$this->requiredForCreate(), 'string', 'max:180'],
            'slug' => [...$this->requiredForCreate(), 'string', 'max:200', Rule::unique('hotels', 'slug')->ignore($this->routeValue('hotel'))],
            'hotel_type_id' => ['sometimes', 'nullable', 'integer', $hotelTypeRule],
            'full_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'short_description' => ['sometimes', 'nullable', 'string', 'max:500'],
            'star_rating' => ['sometimes', 'nullable', 'integer', 'between:1,5'],
            'address' => ['sometimes', 'nullable', 'string'],
            'year_built' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:'.self::currentPersianYear()],
            'year_renovated' => ['sometimes', 'nullable', 'integer', 'min:1', 'max:'.self::currentPersianYear()],
            'floor_count' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'total_rooms' => ['sometimes', 'nullable', 'integer', 'min:1'],
            'check_in_time' => ['sometimes', 'nullable', 'date_format:H:i'],
            'check_out_time' => ['sometimes', 'nullable', 'date_format:H:i'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
            'is_hunt' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'amenity_ids' => ['sometimes', 'array'],
            'amenity_ids.*' => ['integer', 'distinct', 'exists:amenities,id'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $hotel = $this->route('hotel');
            $built = array_key_exists('year_built', $this->all()) ? $this->input('year_built') : $hotel?->year_built;
            $renovated = array_key_exists('year_renovated', $this->all()) ? $this->input('year_renovated') : $hotel?->year_renovated;

            if ($built !== null && $renovated !== null && (int) $renovated < (int) $built) {
                $validator->errors()->add('year_renovated', 'سال بازسازی نمی‌تواند پیش از سال ساخت باشد.');
            }

            $streetId = $this->input('street_id');
            $cityId = $this->input('city_id') ?? $hotel?->city_id;
            if ($hotel && $streetId === null && $cityId !== null && (int) $cityId !== (int) $hotel->city_id
                && $hotel->street_id !== null && ! $this->existsStreet($hotel->street_id, $cityId)) {
                $validator->errors()->add('street_id', 'برای تغییر شهر باید خیابان فعلی را حذف یا با خیابان شهر جدید جایگزین کنید.');
            }
        });
    }

    private function existsStreet(int $streetId, int $cityId): bool
    {
        return \App\Models\Street::query()->whereKey($streetId)->where('city_id', $cityId)->exists();
    }

    private static function currentPersianYear(): int
    {
        $date = now('Asia/Tehran');
        $gy = (int) $date->format('Y');
        $gm = (int) $date->format('n');
        $gd = (int) $date->format('j');
        $offsets = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $gy2 = $gm > 2 ? $gy + 1 : $gy;
        $days = 355666 + (365 * $gy) + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100) + intdiv($gy2 + 399, 400) + $gd + $offsets[$gm - 1];
        $year = -1595 + (33 * intdiv($days, 12053));
        $days %= 12053;
        $year += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $year += intdiv($days - 1, 365);
        }

        return $year;
    }
}
