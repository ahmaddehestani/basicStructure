# api.v1.admin.hotels.policies.store
**روش:** `POST`
**URI:** `/api/v1/admin/hotels/{hotel}/policies`
**نام route:** `api.v1.admin.hotels.policies.store`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت قوانین هتل و ترتیب نمایش.
## ورودی
**پارامتر مسیر:** `hotel`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
JSON body: `title`, `body`, `sort_order`؛ هتل از مسیر تعیین می‌شود.
### قواعد Phase 04-A — ایجاد
POST ایجاد، `title` و `body` را الزامی می‌داند؛ شناسهٔ هتل از مسیر گرفته می‌شود. `sort_order` اختیاری، عدد صحیح صفر یا بیشتر و nullable نیست.
نمونه:
```json
{"title":"Check-in","body":"Check-in starts at 14:00.","sort_order":0}
```

## پاسخ و خطا
JSON موفق با `data`, `message` و معمولاً HTTP 201 برای ایجاد. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelPolicyController@store`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/HotelPolicyController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ title و body در ایجاد قانون الزامی‌اند. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
