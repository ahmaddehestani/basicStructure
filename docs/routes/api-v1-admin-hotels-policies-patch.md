# api.v1.admin.hotels.policies.patch
**روش:** `PATCH`
**URI:** `/api/v1/admin/hotels/{hotel}/policies/{policy}`
**نام route:** `api.v1.admin.hotels.policies.patch`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت قوانین هتل و ترتیب نمایش.
## ورودی
**پارامتر مسیر:** `hotel`، `policy`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
JSON body: `title`, `body`, `sort_order`؛ هتل از مسیر تعیین می‌شود.
## پاسخ و خطا
JSON موفق با `data` و `message`; خطای اعتبارسنجی 422، خطای احراز هویت 401/403 و resource ناموجود 404. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelPolicyController@update`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/HotelPolicyController.php`
**وضعیت آزمون:** برای این route تست دامنه‌ای در `tests/` پیدا نشد؛ این صفحه فقط مستند سورس موجود است و اجرای route در این مرحله انجام نشده است.
مستند مشترک API: [docs/API.md](../API.md).
