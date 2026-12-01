# api.v1.admin.hotels.index
**روش:** `GET / HEAD`
**URI:** `/api/v1/admin/hotels`
**نام route:** `api.v1.admin.hotels.index`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت اطلاعات هتل؛ routeهای مدیریت انتشار/ویژگی‌ها را تغییر می‌دهند.
## ورودی
**پارامتر مسیر:** ندارد.
Query: `q`, `city_id`, `is_hunt`, `is_active`, `is_published`, `page`, `per_page`.
## پاسخ و خطا
JSON صفحه‌بندی‌شده با `data`, `links`, `meta`, `message`. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelController@index`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/HotelController.php`
**وضعیت آزمون:** برای این route تست دامنه‌ای در `tests/` پیدا نشد؛ این صفحه فقط مستند سورس موجود است و اجرای route در این مرحله انجام نشده است.
مستند مشترک API: [docs/API.md](../API.md).
