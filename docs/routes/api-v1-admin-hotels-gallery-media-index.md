# api.v1.admin.hotels.gallery.media.index
**روش:** `GET / HEAD`
**URI:** `/api/v1/admin/hotels/{hotel}/gallery/media`
**نام route:** `api.v1.admin.hotels.gallery.media.index`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
فهرست صفحه‌بندی‌شدهٔ رسانه‌های هتل.
## ورودی
**پارامتر مسیر:** `hotel`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
Query: `page`; صفحه‌بندی با اندازهٔ ثابت ۳۰ مورد.
## پاسخ و خطا
JSON صفحه‌بندی‌شده با `data`, `links`, `meta`, `message`. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelGalleryController@index`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/HotelGalleryController.php`
**وضعیت آزمون:** برای این route تست دامنه‌ای در `tests/` پیدا نشد؛ این صفحه فقط مستند سورس موجود است و اجرای route در این مرحله انجام نشده است.
مستند مشترک API: [docs/API.md](../API.md).
