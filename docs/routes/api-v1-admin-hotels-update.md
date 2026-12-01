# api.v1.admin.hotels.update
**روش:** `PUT / PATCH`
**URI:** `/api/v1/admin/hotels/{hotel}`
**نام route:** `api.v1.admin.hotels.update`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت اطلاعات هتل؛ routeهای مدیریت انتشار/ویژگی‌ها را تغییر می‌دهند.
## ورودی
**پارامتر مسیر:** `hotel`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
JSON body: `city_id`, `street_id`, `name`, `slug`, `description`, `is_hunt`, `is_active`, `is_published`, `amenity_ids` (مطابق Form Request).
### قواعد Phase 04-A — ویرایش PUT/PATCH
رفتار PUT و PATCH در این API جزئی است: فیلد ارسال‌نشده تغییر نمی‌کند. `city_id`، `name` و `slug` اگر ارسال شوند معتبر و غیرخالی باشند؛ شناسهٔ شهر باید موجود و slug یکتا باشد (slug خود هتل پذیرفته می‌شود). `street_id` و `description` اختیاری و nullable هستند؛ خیابان باید متعلق به شهر نهایی هتل باشد. سه وضعیت اختیاری boolean هستند و مقدار `false` معتبر است.
نمونه PATCH:
```json
{"is_active":false,"description":null}
```

## پاسخ و خطا
JSON موفق با `data` و `message`; خطای اعتبارسنجی 422، خطای احراز هویت 401/403 و resource ناموجود 404. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelController@update`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/HotelController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ PUT/PATCH، nullable، false، FK و Unique آزموده شدند؛ خطای Phase 03 رفع شده است. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
