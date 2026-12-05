# گزارش Phase 07-E — ارتباط هتل و جاذبه

## وضعیت

پیاده‌سازی سورس انجام شده؛ تولید Swagger، اجرای تست‌ها و رفتار runtime به‌دلیل ممنوعیت اجرای PHP/Artisan و migration **UNVERIFIED** هستند. هیچ migration یا اتصال به MySQL انجام نشده است.

## قابلیت‌ها و مسیرها

- `GET /api/v1/admin/hotels/{hotel}/attractions`: فهرست مرتب و صفحه‌بندی‌شده؛ جست‌وجو و فیلتر انتخاب از `GET /api/v1/admin/attractions` موجود استفاده می‌کند.
- `POST /api/v1/admin/hotels/{hotel}/attractions/{attraction}`: اتصال با اطلاعات اختیاری؛ تعارض قید یکتا با ۴۰۹ پاسخ داده می‌شود.
- `PUT/PATCH` همان مسیر: ویرایش جزئی؛ `DELETE` همان مسیر: جداسازی بدون حذف جاذبه. هر دو ارتباط را در محدودهٔ هتل بررسی می‌کنند.
- `GET /api/v1/hotels/{hotel:slug}`: جاذبه‌های فعال با نوع فعال با بارگذاری مشتاق، ترتیب pivot و شناسه، فاصله برحسب متر و کیلومتر و زمان‌های nullable. هتل غیرمنتشرشده مانند قبل ۴۰۴ است.

## فایل‌ها

فایل‌های جدید: `app/Services/HotelAttractionService.php`, `app/Http/Controllers/Api/V1/Admin/HotelAttractionController.php`, `app/OpenApi/HotelAttractionDocumentation.php`, `tests/Feature/HotelAttractionApiTest.php`, `tests/Unit/HotelAttractionResourceTest.php` و پنج مستند مستقل `docs/routes/api-v1-admin-hotels-attractions-*.md`.

فایل‌های ویرایش‌شده: `routes/api/v1.php`, `app/Http/Controllers/Api/V1/HotelController.php`, `app/Http/Resources/HotelResource.php`, `app/Http/Resources/AttractionResource.php`, `app/OpenApi/ApiResourceSchemas.php`, `tests/Feature/SwaggerDocumentationTest.php`, `docs/routes/api-v1-hotels-show.md`, `docs/routes/README.md`, `docs/API.md`, `docs/SWAGGER.md`, `ROUTES.md`, `DECISIONS.md`, `IMPLEMENTATION-STATUS.md` و این گزارش. تغییرات پیشین حفظ شده‌اند.

## بررسی و تست

سه تست Feature و یک Unit test برای دسترسی، اتصال، تعارض، اعتبارسنجی، null، صفر، تبدیل، ویرایش، جداسازی، فیلتر و ترتیب عمومی نوشته شدند؛ آزمون Swagger نیز افزوده شد. تست‌ها اجرا نشده‌اند و موفقیت آن‌ها تأیید نیست. بررسی ایستا: ۱۶۸ عملیات OpenAPI، ۱۲۲ schema و ۱۱۴ مستند مستقل route؛ شناسه یا schema تکراری و ارجاع schema ناموجود پیدا نشد. شمارش Route Collection و تولید JSON واقعی بررسی نشده است. `git diff --check` خطایی نداشت و هشدار line ending نمایش داد.

در محیط مالک با دیتابیس تست مستقل و پس از بررسی تنظیمات ایزوله، فرمان‌های `php artisan l5-swagger:generate`، `php artisan test --filter=SwaggerDocumentationTest`، `php artisan test --filter=HotelAttractionApiTest` و `php artisan test --filter=HotelAttractionResourceTest` برای تأیید لازم‌اند. Migrationهای قبلی باید جداگانه بررسی و فقط در محیط تأییدشده اجرا شوند.

Cache دامنه‌ای جزئیات هتل در سورس یافت نشد؛ invalidation هدفمند به هنگام افزودن cache در Phase 16 لازم است. بررسی رفتار MySQL و مدیریت هم‌زمانی قید یکتا در runtime همچنان لازم است.
