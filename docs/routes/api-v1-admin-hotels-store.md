# ایجاد هتل

- روش: POST
- مسیر: /api/v1/admin/hotels
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
JSON: city_id، name و slug اجباری؛ hotel_type_id در صورت ارسال باید فعال باشد؛ اختیاری street_id، full_name، description، short_description، star_rating، address، year_built، year_renovated، floor_count، total_rooms، check_in_time، check_out_time، sort_order، is_hunt/is_active/is_published، amenity_ids.

## رفتار
سال‌ها شمسی و حداکثر سال جاری؛ renovation کمتر از built نامعتبر؛ ستاره ۱..۵؛ طبقات/کل اتاق در صورت ارسال مثبت؛ ساعت HH:mm. خیابان باید در همان شهر باشد.

## پاسخ
HTTP 201 با AdminHotelResource.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
