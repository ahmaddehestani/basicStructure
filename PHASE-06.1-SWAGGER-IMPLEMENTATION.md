# گزارش تحویل Phase 06.1 — Swagger و OpenAPI

## نتیجه

این تکمیل منبع OpenAPI را گسترش داد: operationها اکنون به schemaهای Form Request و Laravel API Resource واقعی وصل شده‌اند، create/update required را جدا می‌کنند، response envelopeهای Resource-specific دارند و `HEAD` بدون body توصیف می‌شود. از نظر سورس، پوشش schemaها و route mapping تکمیل شده است؛ پذیرش runtime همچنان **UNVERIFIED** است، چون PHP/Artisan/Test در محیط Codex در دسترس نبود و فایل JSON باید بازتولید شود.

## نسخه‌ها و Routeها

- L5-Swagger نصب‌شده و lock‌شده: `12.0.1`
- swagger-php نصب‌شده و lock‌شده: `7.11.0`
- Laravel موجود در `vendor`: `13.45.0`؛ قید manifest برابر `^13.0` و قید PHP برابر `^8.3` است.
- فهرست مستقل routeها: ۹۸ نام route در `docs/routes/README.md`.
- Attributes ایجادشده: ۱۴۵ عملیات HTTP؛ `HEAD` و `PATCH` هم‌نشین routeهای `GET` و `PUT` جدا ثبت شده‌اند.
- ۹۸ نام route از توضیحات Attributeها و ۱۴۵ operation به‌صورت ایستا شمرده شدند. تست جدید routeهای زنده را با OpenAPI در هر دو جهت و بر اساس method/path مقایسه می‌کند؛ نتیجهٔ این مقایسه تا اجرای تست در PHP پروژه تأییدشده نیست.

## فایل‌های ایجادشده

- `config/l5-swagger.php`
- `app/Http/Middleware/SwaggerDocumentationAccess.php`
- `app/OpenApi/ApiDocumentation.php`
- `app/OpenApi/ApiDefinition.php`
- `app/OpenApi/ApiRequestSchemas.php`
- `app/OpenApi/ApiResourceSchemas.php`
- `app/OpenApi/ApiResponseSchemas.php`
- `app/OpenApi/ApiPaginationSchemas.php`
- `docs/SWAGGER.md`
- `tests/Feature/SwaggerDocumentationTest.php`
- `PHASE-06.1-SWAGGER-IMPLEMENTATION.md`

## فایل‌های تغییرکرده

- `.env.example`
- `DECISIONS.md`
- `IMPLEMENTATION-STATUS.md`
- `docs/API.md`
- `docs/API-CONVENTIONS.md`
- `docs/routes/README.md`

`composer.json` و `composer.lock` از قبل توسط مالک/ترمینال نصب وابستگی تغییر کرده بودند؛ در این مرحله ویرایش نشدند. هیچ Controller، Model، Request، Resource، Route کسب‌وکار، Migration یا دیتابیسی تغییر نکرد.

Attributeهای OpenAPI و تست Swagger اصلاح شدند؛ Markdownهای route مستقل حذف یا بازنویسی نشدند. `docs/API.md`، `docs/API-CONVENTIONS.md`، `docs/SWAGGER.md` و `IMPLEMENTATION-STATUS.md` به‌روز شدند.

## رفتار Swagger و امنیت

- UI: `/api/documentation`
- OpenAPI JSON: `/docs`
- دستور تولید: `php artisan l5-swagger:generate`
- specification version: `3.1.0`, با PHP Spec Attributes مربوط به swagger-php 7.
- Bearer Scheme: HTTP Bearer با شرح صریح Sanctum Personal Access Token؛ JWT معرفی نشده است.
- Routeهای عمومی `security: []` دارند؛ routeهای مدیریتی به `sanctumBearer` ارجاع می‌دهند. Login عمومی و rate-limited می‌ماند.
- `local` و `testing` مجازند. سایر محیط‌ها به‌طور پیش‌فرض 404 می‌دهند. در Production فقط با `L5_SWAGGER_PRODUCTION_ENABLED=true` باز می‌شود؛ پس از opt-in، محدودسازی دسترسی باید در Reverse Proxy/Firewall اعمال شود.
- multipart برای بارگذاری گالری، تصویر شاخص و ویدیوی معرفی ثبت شده؛ فیلد گالری شامل `file` و `gallery_category_id` است.

## Schemaها و پوشش قرارداد

Form Requestهای متصل به route با schemaهای JSON و multipart تعریف شده‌اند؛ عملیات create و update schema جدا دارند، nullableها OpenAPI 3.1 هستند و IDهایی که از route به Request تزریق می‌شوند در body نیامده‌اند. `StoreHotelReviewRequest` عمداً schema ورودی endpoint نشده، چون route عمومی ثبت نظر هنوز در سورس وجود ندارد.

پاسخ‌های موفق به envelope و Resource متناظر متصل‌اند؛ حذف و detachها پاسخ خالی دارند، collection گالری با paginator اشتباه گرفته نشده، و health/login data جداگانه مدل شده‌اند. pagination با فیلدهای Laravel paginator توصیف شده است و `HEAD` بدون بدنه ثبت می‌شود. Markdown مستقل routeها حفظ شده است. تولید JSON پس از این تغییرات هنوز اجرا نشده؛ مثال‌ها و schemaهای serializeشده باید با generator بررسی شوند.

در بررسی ایستای `docs/routes/` تعداد ۹۹ فایل Markdown (شامل README) یافت شد؛ ۲۶ فایل بلوک JSON نمونه دارند و ۷۳ فایل نمونهٔ JSON ندارند. برای جلوگیری از درج مقدار فرضی، نمونهٔ ساختگی برای این صفحه‌ها اضافه نشد؛ بنابراین پوشش نمونهٔ پاسخ برای همهٔ routeها هنوز کامل نیست و باید جداگانه تکمیل/بازبینی شود.

## تست‌ها

Feature Test شامل موارد زیر است:

- بازشدن UI در Testing و بسته‌بودن آن در Production به‌صورت پیش‌فرض
- opt-in محیطی Production
- تولید JSON و بررسی OpenAPI 3.1، components و Bearer scheme
- مقایسهٔ دوطرفهٔ method/path همهٔ Routeهای نام‌دار v1 با OpenAPI و تطبیق Public/Admin با Security
- وجود schemaهای Request و Resource، required/nullable ایجاد و ویرایش، پاسخ‌های Resource-specific، pagination و multipart رسانه
- عدم وجود کلید برنامه یا رمز اتصال MySQL در JSON تولیدشده

هیچ تستی اجرا نشده است؛ تعداد موفق/ناموفق/Skipped و assertion واقعی: **قابل گزارش نیست**. JSON پیشین از قبل در workspace وجود دارد ولی مربوط به schemaهای پیش از این تکمیل است؛ بعد از generation جایگزین شود.

## فرمان‌های دستی لازم

از ریشهٔ پروژه اجرا کنید:

```sh
php artisan l5-swagger:generate
php artisan test --filter=SwaggerDocumentationTest
```

سپس UI را در `/api/documentation` و JSON را در `/docs` بررسی کنید. تست‌ها از SQLite حافظه‌ای و مسیر موقت استفاده می‌کنند و Migration دیتابیس اجرا نمی‌کنند.

## بررسی‌های انجام‌شده در این مرحله

- خواندن نسخه‌های واقعی `vendor/composer/installed.json` و تطبیق با `composer.lock`.
- شمارش ایستای ۹۸ ردیف مستند route و ۱۴۵ Attribute عملیات با Node؛ بدون PHP/Composer/Artisan.
- بررسی ایستای schemaهای Attribute: ۱۰۷ component یکتا و بدون `$ref` بی‌تعریف؛ ۰ body از نوع `JsonObject` و ۰ ارجاع پاسخ موفق به envelope عمومی بدون Resource.
- ۴۰ عملیات `HEAD` پاسخ ۲۰۰ بدون بدنه دارند؛ برای همهٔ ۱۴۵ عملیات 429، برای ورودی‌های اعتبارسنجی‌شونده 422 و برای ۷ عملیات دارای conflict دامنه‌ای 409 ثبت شده است.
- ۹۸ نام route یکتا از Attributeها استخراج شد. این شمارش جایگزین اجرای تست روی Laravel Route Collection نیست.
- در `docs/routes/` تعداد ۹۹ فایل Markdown شامل README وجود دارد؛ ۲۶ صفحهٔ route نمونهٔ JSON دارند و ۷۳ صفحه ندارند. نمونهٔ ساختگی برای جبران این کمبود اضافه نشد.
- `git diff --check`: موفق؛ فقط هشدارهای قبلی نرمال‌سازی CRLF/LF دیده شد.
- هیچ Migration، اتصال دیتابیس، تست خودکار، Commit یا Deploy اجرا نشد.

## موارد باقی‌مانده

1. اجرای دستی تولید و تست‌های بالا.
2. رفع هر اختلافی که تست Runtime بین Route Collection و ۱۴۵ operation گزارش کند.
3. بررسی JSON تولیدشده و نمونه‌های Markdown با خروجی serializeشدهٔ Resourceها؛ این بخش و Feature Test هنوز اجرا نشده‌اند.
4. پیش از بازکردن Swagger در Production، تعیین allowlist دسترسی در لایهٔ استقرار.

## اصلاح پس از اولین اجرای دستی

اولین اجرای `php artisan l5-swagger:generate` و تست‌ها با `Target class [env] does not exist` هنگام bootstrap متوقف شد. علت، استفاده از `app()->environment()` به‌عنوان default یک config value بود؛ configها پیش از ثبت binding محیط در Container خوانده می‌شوند. مقدار پیش‌فرض `generate_always` اکنون از `env('APP_ENV', 'production')` استفاده می‌کند و دیگر هنگام بارگذاری config به Container مراجعه نمی‌کند. این اصلاح هنوز با اجرای دستی PHP تأیید نشده است.

اجرای بعدی generator با merge مبهم Attribute `Server` روی کلاسی دارای ۱۴۵ sibling از نوع `Operation` مواجه شد. Attributes سند ریشه (OpenAPI/Info/Server/Security/Components/Tags) به `app/OpenApi/ApiDefinition.php` منتقل شدند تا از Attributes عملیات جدا باشند؛ این راه از تکثیر Server روی تک‌تک عملیات جلوگیری می‌کند. این اصلاح نیز باید با اجرای دستی generator تأیید شود.
