# api.v1.hotels.index
**روش:** `GET / HEAD`
**URI:** `/api/v1/hotels`
**نام route:** `api.v1.hotels.index`
**احراز هویت:** عمومی، بدون احراز هویت.
## رفتار
دادهٔ عمومی فقط برای هتل فعال و منتشرشده؛ جزئیات براساس slug است.
## ورودی
**پارامتر مسیر:** ندارد.
Query: `q`, `city_id`, `is_hunt`, `meal_plan`, `page`, `per_page`.
## پاسخ و خطا
JSON صفحه‌بندی‌شده با `data`, `links`, `meta`, `message`. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\HotelController@index`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/HotelController.php`
**وضعیت آزمون:** اجرای Phase 03: HotelApiTest: publication visibility, search, city/hunt filters, pagination, fixed ordering. جزئیات suite در `../../PHASE-03-TESTING-ENVIRONMENT.md`.
مستند مشترک API: [docs/API.md](../API.md).
