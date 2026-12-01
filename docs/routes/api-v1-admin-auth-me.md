# api.v1.admin.auth.me
**روش:** `GET / HEAD`
**URI:** `/api/v1/admin/auth/me`
**نام route:** `api.v1.admin.auth.me`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
بازیابی اطلاعات پایهٔ مدیر احراز‌شده.
## ورودی
**پارامتر مسیر:** ندارد.
ورودی body ندارد؛ Bearer token لازم است.
## پاسخ و خطا
JSON موفق با `data` و `message`; خطای اعتبارسنجی 422، خطای احراز هویت 401/403 و resource ناموجود 404. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\AuthController@me`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/AuthController.php`
**وضعیت آزمون:** اجرای Phase 03: AdminAuthenticationTest: user info, unauthenticated access, role check. جزئیات suite در `../../PHASE-03-TESTING-ENVIRONMENT.md`.
مستند مشترک API: [docs/API.md](../API.md).
