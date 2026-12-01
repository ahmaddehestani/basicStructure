# api.v1.admin.auth.login
**روش:** `POST`
**URI:** `/api/v1/admin/auth/login`
**نام route:** `api.v1.admin.auth.login`
**احراز هویت:** عمومی؛ محدودیت ورود `throttle:5,1` (حداکثر ۵ درخواست در دقیقه).
## رفتار
ورود مدیر؛ پاسخ شامل Bearer token فقط برای حساب دارای نقش admin است.
## ورودی
**پارامتر مسیر:** ندارد.
JSON body: `email`, `password` و اختیاری `device_name`.
## پاسخ و خطا
HTTP 200، `data.token`, `token_type`, `user` و `message`؛ توکن نمونه در مستند درج نمی‌شود. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\AuthController@login`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/AuthController.php`
**وضعیت آزمون:** اجرای Phase 03: AdminAuthenticationTest: login, rate limit, invalid credentials. جزئیات suite در `../../PHASE-03-TESTING-ENVIRONMENT.md`.
مستند مشترک API: [docs/API.md](../API.md).
