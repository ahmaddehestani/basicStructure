# api.v1.admin.hotels.rooms.patch
**روش:** `PATCH`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms/{room}`
**نام route:** `api.v1.admin.hotels.rooms.patch`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت اتاق و ظرفیت در محدودهٔ هتل.
## ورودی
**پارامتر مسیر:** `hotel`، `room`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
JSON body: `name`, `description`, `base_capacity`, `extra_capacity`, و اختیاری `amenity_ids`؛ `hotel_id` از مسیر تعیین می‌شود.
### قواعد Phase 04-A — ویرایش PATCH
PATCH جزئی است؛ فیلد ارسال‌نشده حفظ می‌شود. `name` و `base_capacity` در صورت ارسال باید معتبر و غیرخالی باشند؛ ظرفیت پایه حداقل ۱ است. `extra_capacity` اختیاری و صفر معتبر است؛ `description` اختیاری و nullable است.
نمونه PATCH:
```json
{"extra_capacity":0}
```

## پاسخ و خطا
JSON موفق با `data` و `message`; خطای اعتبارسنجی 422، خطای احراز هویت 401/403 و resource ناموجود 404. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelRoomController@update`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/HotelRoomController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ PATCH جزئی و ظرفیت نفر اضافهٔ صفر آزموده شد. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
