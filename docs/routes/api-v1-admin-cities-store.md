# api.v1.admin.cities.store
**روش:** `POST`
**URI:** `/api/v1/admin/cities`
**نام route:** `api.v1.admin.cities.store`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت یا فهرست عمومی شهرها.
## ورودی
**پارامتر مسیر:** ندارد.
JSON body: `name`, `slug`.
### قواعد Phase 04-A — ایجاد
POST ایجاد، `name` و `slug` را الزامی می‌داند. هر دو باید رشتهٔ معتبر باشند؛ `slug` در جدول شهرها یکتا است.
نمونه:
```json
{"name":"Rasht","slug":"rasht"}
```

## پاسخ و خطا
JSON موفق با `data`, `message` و معمولاً HTTP 201 برای ایجاد. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\CityController@store`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/CityController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ آزمون ایجاد بدون فیلدهای الزامی با 422 و فیلدهای الزامی مستند. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
