# api.v1.admin.streets.store
**روش:** `POST`
**URI:** `/api/v1/admin/streets`
**نام route:** `api.v1.admin.streets.store`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت خیابان‌ها.
## ورودی
**پارامتر مسیر:** ندارد.
JSON body: `city_id`, `name`.
### قواعد Phase 04-A — ایجاد
POST ایجاد، `city_id` و `name` را الزامی می‌داند. شهر باید موجود باشد و یکتایی نام خیابان در محدودهٔ همان شهر کنترل می‌شود. فیلد nullable ندارد.
نمونه:
```json
{"city_id":1,"name":"Azadi Street"}
```

## پاسخ و خطا
JSON موفق با `data`, `message` و معمولاً HTTP 201 برای ایجاد. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\StreetController@store`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/StreetController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ آزمون ایجاد بدون city_id/name با 422. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
