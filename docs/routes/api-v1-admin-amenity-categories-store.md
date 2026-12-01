# api.v1.admin.amenity-categories.store
**روش:** `POST`
**URI:** `/api/v1/admin/amenity-categories`
**نام route:** `api.v1.admin.amenity-categories.store`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت یا فهرست عمومی دسته‌بندی امکانات.
## ورودی
**پارامتر مسیر:** ندارد.
JSON body: `name`, `slug`, `sort_order`.
### قواعد Phase 04-A — ایجاد
POST ایجاد، `name` و `slug` را الزامی می‌داند؛ `slug` باید یکتا باشد. `sort_order` اختیاری و عدد صحیح در بازهٔ ۰ تا ۶۵۵۳۵ است و nullable نیست.
نمونه:
```json
{"name":"Comfort","slug":"comfort","sort_order":0}
```

## پاسخ و خطا
JSON موفق با `data`, `message` و معمولاً HTTP 201 برای ایجاد. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\AmenityCategoryController@store`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/AmenityCategoryController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ فیلدهای الزامی در ایجاد آزموده شدند. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
