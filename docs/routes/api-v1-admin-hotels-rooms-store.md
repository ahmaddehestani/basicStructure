# api.v1.admin.hotels.rooms.store
**روش:** `POST`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms`
**نام route:** `api.v1.admin.hotels.rooms.store`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت اتاق و ظرفیت در محدودهٔ هتل.
## ورودی
**پارامتر مسیر:** `hotel`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
JSON body: `name`, `description`, `base_capacity`, `extra_capacity`, و اختیاری `amenity_ids`؛ `hotel_id` از مسیر تعیین می‌شود.
### قواعد Phase 04-A — ایجاد
POST ایجاد، `name` و `base_capacity` را الزامی می‌داند؛ ظرفیت پایه عدد صحیح حداقل ۱ است. شناسهٔ هتل از مسیر تعیین می‌شود. `description` اختیاری و nullable، `extra_capacity` اختیاری و عدد صحیح صفر یا بیشتر است؛ قیمت نفر اضافه در این endpoint وجود ندارد.
نمونه:
```json
{"name":"Twin Room","base_capacity":2,"extra_capacity":0,"description":null}
```

## پاسخ و خطا
JSON موفق با `data`, `message` و معمولاً HTTP 201 برای ایجاد. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelRoomController@store`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/HotelRoomController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ name و base_capacity در ایجاد الزامی‌اند. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
