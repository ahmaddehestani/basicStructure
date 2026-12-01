# api.v1.admin.hotels.store
**روش:** `POST`
**URI:** `/api/v1/admin/hotels`
**نام route:** `api.v1.admin.hotels.store`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت اطلاعات هتل؛ routeهای مدیریت انتشار/ویژگی‌ها را تغییر می‌دهند.
## ورودی
**پارامتر مسیر:** ندارد.
JSON body: `city_id`, `street_id`, `name`, `slug`, `description`, `is_hunt`, `is_active`, `is_published`, `amenity_ids` (مطابق Form Request).
### قواعد Phase 04-A — ایجاد
POST ایجاد، `city_id`، `name` و `slug` را الزامی می‌داند. شهر باید موجود و slug یکتا باشد. `street_id` اختیاری و nullable است و باید متعلق به همان شهر باشد؛ `description` اختیاری و nullable است. `is_hunt`، `is_active` و `is_published` اختیاری و boolean هستند.
نمونه:
```json
{"city_id":1,"name":"Example Hotel","slug":"example-hotel","street_id":null,"description":null,"is_hunt":false,"is_active":true,"is_published":true}
```

## پاسخ و خطا
JSON موفق با `data`, `message` و معمولاً HTTP 201 برای ایجاد. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelController@store`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/HotelController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ city_id، name و slug در ایجاد الزامی‌اند. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
