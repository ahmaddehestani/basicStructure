# api.v1.admin.amenities.update
**روش:** `PUT / PATCH`
**URI:** `/api/v1/admin/amenities/{amenity}`
**نام route:** `api.v1.admin.amenities.update`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت یا فهرست عمومی امکانات.
## ورودی
**پارامتر مسیر:** `amenity`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
JSON body: `amenity_category_id`, `name`, `slug`.
### قواعد Phase 04-A — ویرایش PUT/PATCH
فیلدهای `amenity_category_id`، `name` و `slug` هنگام ارسال اعتبارسنجی می‌شوند؛ دسته باید موجود باشد و slug یکتا بماند. فیلد ارسال‌نشده تغییر نمی‌کند و فیلدها nullable نیستند. Unique مقدار همان امکان را به‌عنوان رکورد جاری می‌شناسد.
نمونه PATCH:
```json
{"name":"Updated Amenity"}
```

## پاسخ و خطا
JSON موفق با `data` و `message`; خطای اعتبارسنجی 422، خطای احراز هویت 401/403 و resource ناموجود 404. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\AmenityController@update`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/AmenityController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ PUT/PATCH و اعتبارسنجی دسته/Unique آزموده شدند. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
