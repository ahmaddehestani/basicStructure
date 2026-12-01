# api.v1.admin.streets.update
**روش:** `PUT / PATCH`
**URI:** `/api/v1/admin/streets/{street}`
**نام route:** `api.v1.admin.streets.update`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت خیابان‌ها.
## ورودی
**پارامتر مسیر:** `street`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
JSON body: `city_id`, `name`.
### قواعد Phase 04-A — ویرایش PUT/PATCH
فیلد ارسال‌نشده بدون تغییر می‌ماند. فیلد ارسال‌شده باید معتبر و غیرخالی باشد؛ `city_id` باید موجود باشد و نام در همان شهر یکتا باشد. هیچ فیلدی nullable نیست.
نمونه PATCH:
```json
{"name":"Updated Street"}
```

## پاسخ و خطا
JSON موفق با `data` و `message`; خطای اعتبارسنجی 422، خطای احراز هویت 401/403 و resource ناموجود 404. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\StreetController@update`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/StreetController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ PUT/PATCH، Foreign Key و فیلد غایب آزموده شدند؛ خطای Phase 03 رفع شده است. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
