# api.v1.admin.hotels.rooms.meal-plans.patch
**روش:** `PATCH`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}`
**نام route:** `api.v1.admin.hotels.rooms.meal-plans.patch`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
عملیات پلن وعدهٔ غذایی در محدودهٔ اتاق و هتل.
## ورودی
**پارامتر مسیر:** `hotel`، `room`، `mealPlan`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
JSON body: `name`, `description`؛ هتل/اتاق از مسیر تعیین می‌شوند.
### قواعد Phase 04-A — ویرایش PATCH
PATCH جزئی است؛ فیلد ارسال‌نشده حفظ می‌شود. `name` در صورت ارسال باید رشتهٔ غیرخالی باشد؛ `description` اختیاری و nullable است.
نمونه PATCH:
```json
{"description":null}
```

## پاسخ و خطا
JSON موفق با `data` و `message`; خطای اعتبارسنجی 422، خطای احراز هویت 401/403 و resource ناموجود 404. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\RoomMealPlanController@update`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/RoomMealPlanController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ PATCH جزئی و null مجاز آزموده شد؛ خطای Phase 03 رفع شده است. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
