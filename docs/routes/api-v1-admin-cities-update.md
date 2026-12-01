# api.v1.admin.cities.update
**روش:** `PUT / PATCH`
**URI:** `/api/v1/admin/cities/{city}`
**نام route:** `api.v1.admin.cities.update`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت یا فهرست عمومی شهرها.
## ورودی
**پارامتر مسیر:** `city`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
JSON body: `name`, `slug`.
### قواعد Phase 04-A — ویرایش PUT/PATCH
در هر دو روش، فیلد ارسال‌نشده بدون تغییر می‌ماند؛ هر فیلد ارسال‌شده باید معتبر و غیرخالی باشد. `name` و `slug` nullable نیستند. `slug` هنگام ارسال مقدار فعلی را می‌پذیرد، اما مقدار متعلق به شهر دیگر را رد می‌کند.
نمونه PATCH:
```json
{"name":"Updated City"}
```
بدنهٔ خالی از نظر این فیلدها تغییری ایجاد نمی‌کند.

## پاسخ و خطا
JSON موفق با `data` و `message`; خطای اعتبارسنجی 422، خطای احراز هویت 401/403 و resource ناموجود 404. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\CityController@update`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/CityController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ PUT/PATCH جزئی، حفظ فیلد غایب و یکتایی آزموده شد؛ خطای Phase 03 رفع شده است. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
