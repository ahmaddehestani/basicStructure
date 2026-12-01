# api.v1.health
**روش:** `GET / HEAD`
**URI:** `/api/v1/health`
**نام route:** `api.v1.health`
**احراز هویت:** عمومی، بدون احراز هویت.
## رفتار
بررسی پاسخ‌گویی API؛ این endpoint اتصال دیتابیس را بررسی نمی‌کند.
## ورودی
**پارامتر مسیر:** ندارد.
ورودی ندارد.
## پاسخ و خطا
HTTP 200، `data.status = ok` و `message`. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `Closure`
**فایل Controller/Route:** `routes/api/v1.php`
**وضعیت آزمون:** برای این route تست دامنه‌ای در `tests/` پیدا نشد؛ این صفحه فقط مستند سورس موجود است و اجرای route در این مرحله انجام نشده است.
مستند مشترک API: [docs/API.md](../API.md).
