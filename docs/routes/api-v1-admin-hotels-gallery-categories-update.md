# api.v1.admin.hotels.gallery.categories.update
**روش:** `PUT`
**URI:** `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}`
**نام route:** `api.v1.admin.hotels.gallery.categories.update`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
مدیریت دسته‌های گالری فعلی؛ schema فعلی دسته‌ها را مشترک نگه می‌دارد.
## ورودی
**پارامتر مسیر:** `hotel`، `category`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
JSON body: `name`, `slug`, `sort_order`.
### قواعد Phase 04-A — ویرایش PUT
فقط فیلدهای ارسال‌شده تغییر می‌کنند. `name` و `slug` در صورت ارسال باید غیرخالی و slug یکتا باشد؛ slug فعلی همین دسته پذیرفته می‌شود. `sort_order` اختیاری و عدد صحیح ۰ تا ۶۵۵۳۵ است. هیچ‌کدام nullable نیستند.
نمونه PUT:
```json
{"name":"Updated Gallery","slug":"room-views"}
```

## پاسخ و خطا
JSON موفق با `data` و `message`; خطای اعتبارسنجی 422، خطای احراز هویت 401/403 و resource ناموجود 404. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelGalleryController@updateCategory`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/HotelGalleryController.php`
**وضعیت آزمون:** Phase 04-A: PASS؛ PUT/PATCH و Unique/current slug آزموده شدند. جزئیات کامل در `../../PHASE-04A-VALIDATION-FIX.md`.
مستند مشترک API: [docs/API.md](../API.md).
