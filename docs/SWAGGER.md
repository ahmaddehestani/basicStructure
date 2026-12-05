# راهنمای Swagger و OpenAPI

Attribute مسیر حذف صریح رسانهٔ مستقل در `app/OpenApi/SharedMediaDeletionDocumentation.php` قرار دارد؛ مستندات تمام مسیرهای تغییرکردهٔ گالری هنوز تکمیل نشده‌اند و تولید JSON اجرا نشده است.

تغییر قرارداد رسانهٔ مشترک هنوز تکمیل نشده و مسیر جدیدی برای آن در Swagger معرفی نشده است. مستندات فعلی گالری رفتار فعلی را توضیح می‌دهند.

## ارتباط هتل و جاذبه

Attributes این بخش در `app/OpenApi/HotelAttractionDocumentation.php` هستند؛ schema جزئیات عمومی هتل نیز شامل `attractions` شده است. تولید JSON و اجرای تست در این مرحله انجام نشده است.

## مدیریت جاذبه‌ها

Attributes نوع جاذبه و جاذبه در `app/OpenApi/AttractionDocumentation.php` قرار دارند و شامل ۱۶ عملیات، schema ورودی/خروجی، فیلترها و Bearer مبتنی بر Sanctum هستند. حذف نوع دارای جاذبه، پاسخ ۴۰۹ دارد. Resourceها و Requestهای واقعی مرجع قرارداد هستند. تولید JSON و اجرای آزمون پوشش پس از این تغییر هنوز انجام نشده است.

## وضعیت

L5-Swagger نسخهٔ `12.0.1` و swagger-php نسخهٔ `7.11.0` در `composer.lock` ثبت شده‌اند. OpenAPI با PHP Attributes نسخهٔ Spec در swagger-php و OpenAPI `3.1.0` توصیف می‌شود. مستندات مستقل Markdown هر endpoint در `docs/routes/` همچنان مرجع جزئیات قرارداد و نمونه‌هاست.

## تطبیق قراردادها

- `ApiDocumentation.php` اکنون ۱۴۵ عملیات شامل methodهای `GET`, `HEAD`, `POST`, `PUT`, `PATCH` و `DELETE` را دارد که از ۹۸ نام route نسخهٔ v1 در مستندات مستقل آمده‌اند.
- خروجی‌های موفق به envelope و Laravel Resource متناظر متصل‌اند؛ خروجی‌های صفحه‌بندی‌شده، collectionهای معمولی، پاسخ خالی، سلامت و ورود مدیر schemaهای جدا دارند.
- `HEAD` پاسخ بدنه‌دار اعلام نمی‌کند. `ApiPaginatedEnvelope` از `PaginationLinks` و `PaginationMeta` با فیلدهای Laravel paginator استفاده می‌کند.
- برای Requestهای دارای JSON، schemaهای ایجاد و ویرایش جدا هستند؛ فیلدهای اجباری ایجاد به‌عنوان required در schema و فیلدهای ویرایش اختیاری‌اند. مقدارهای nullable با نوع `null` در OpenAPI 3.1 مشخص شده‌اند. شناسه‌هایی که از route تزریق می‌شوند در body قرار نگرفته‌اند.
- Form Request ثبت نظر عمومی در spec نیامده، چون هنوز route ثبت نظر وجود ندارد. Uploadهای رسانه مطابق Form Requestها multipart هستند.
- مستندهای مستقل Markdown حفظ شده‌اند. در شمارش ایستا ۲۶ صفحه از ۹۸ صفحهٔ route نمونهٔ JSON داشتند؛ برای routeهای بی‌نمونه، نمونهٔ ساختگی اضافه نشده است.
- Route Collection زنده و تولید نهایی JSON باید در محیط PHP پروژه با Feature Test بررسی شوند؛ تا اجرای آن‌ها، صحت runtime و فایل فعلی `storage/api-docs/api-docs.json` تأییدشده نیست.

## نشانی‌ها

- Swagger UI: `/api/documentation`
- OpenAPI JSON: `/docs`
- فایل تولیدشده: `storage/api-docs/api-docs.json`
- Routeهای نسخهٔ API: `/api/v1`

در محیط Local، تولید خودکار سند با `L5_SWAGGER_GENERATE_ALWAYS=true` فعال است. می‌توان سند را دستی تولید کرد:

```sh
php artisan l5-swagger:generate
```

## احراز هویت

Security Scheme با نوع HTTP و `Bearer` برای توکن Personal Access Token سنکتوم تعریف شده است؛ این توکن JWT نیست. در UI دکمهٔ **Authorize** برای واردکردن توکن وجود دارد. Routeهای عمومی در سند Security requirement ندارند؛ عملیات مدیریتی با middleware `auth:sanctum` و `role:admin` مشخص شده‌اند. Login عمومی است و rate limit واقعی آن در صفحهٔ Markdown route توضیح داده شده است.

## محیط Production

Swagger در `local` و `testing` در دسترس است. در سایر محیط‌ها به‌طور پیش‌فرض UI، JSON و assetهای مستندات با پاسخ 404 بسته‌اند. دسترسی در Production فقط با تنظیم صریح زیر فعال می‌شود:

```dotenv
L5_SWAGGER_PRODUCTION_ENABLED=true
```

با فعال‌کردن این گزینه، خود مستندات عمومی می‌شوند؛ پیش از فعال‌سازی، دسترسی را در Reverse Proxy یا Firewall محیط محدود کنید. این تنظیم هیچ محدودیت API را تغییر نمی‌دهد.

## افزودن endpoint و schema

1. Route را در `routes/api/v1.php` بررسی و صفحهٔ Markdown مستقل آن را در `docs/routes/` ایجاد/به‌روز کنید.
2. برای OpenAPI، Attribute `OpenApi\Spec\Operation` متناظر را در `app/OpenApi/ApiDocumentation.php` ثبت کنید. Path، method، tag، پارامترها و مجوز باید از route واقعی گرفته شوند.
3. Request را با Form Request و پاسخ را با Laravel API Resource موجود تطبیق دهید؛ از schema مربوط به عملیات ایجاد یا ویرایش استفاده کنید.
4. Schemaهای Resource و envelopeهای پاسخ در `ApiResourceSchemas.php`, `ApiRequestSchemas.php`, `ApiResponseSchemas.php` و `ApiPaginationSchemas.php` نگهداری می‌شوند؛ قرارداد باید با `ApiBaseController` هم‌خوان بماند.
5. اگر upload است، `multipart/form-data` و فیلدهای Form Request واقعی را بنویسید.
6. تست‌های `SwaggerDocumentationTest` باید پوشش route، Security و schema را بررسی کنند.

## اعتبارسنجی

پس از تغییر Attributes، در ترمینال پروژه اجرا کنید:

```sh
php artisan l5-swagger:generate
php artisan test --filter=SwaggerDocumentationTest
```

در این مرحله این فرمان‌ها اجرا نشده‌اند. تا زمان اجرای آن‌ها، صحت تولید JSON و اجرای Feature Testها تأییدشده محسوب نمی‌شود.
