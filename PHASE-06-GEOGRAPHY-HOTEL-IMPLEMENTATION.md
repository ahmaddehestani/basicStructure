# گزارش تحویل Phase 06 — جغرافیا و دادهٔ پایهٔ هتل

## نتیجه

مدیریت استان و نوع هتل، ارتباط شهر با استان، فیلدهای پایهٔ هتل و APIهای عمومی مرتبط در سورس اضافه شد. برای رسانه‌های نمایشی از Spatie Media Library موجود و collectionهای جدا از گالری استفاده شده است. قرارداد Resource عمومی و مدیریتی جدا مانده و مستند Markdown مستقل routeها به‌روز شده است.

چهار migration افزایشی ایجاد شده‌اند اما **هیچ migrationی اجرا نشده است**. دیتابیس MySQL، داده‌های جاری، Composer و تنظیمات محیطی دست‌نخورده‌اند.

## تغییرات schema

- `provinces`: نام، slug یکتا، توضیح و ترتیب نمایش.
- `cities`: `province_id` nullable برای نگهداری ردیف‌های قدیمی، توضیح و توضیح کوتاه، دو پرچم Featured مستقل و ترتیب جدا برای صفحهٔ اصلی و مقاله. API ایجاد شهر جدید استان می‌خواهد.
- `hotel_types`: نام، slug یکتا، فعال/غیرفعال و ترتیب نمایش.
- `hotels`: نوع اختیاری، نام کامل، ستارهٔ nullable از ۱ تا ۵، آدرس، سال ساخت/بازسازی، طبقات، کل اتاق مستقل از تعداد Roomها، زمان ورود/خروج، توضیح کوتاه تا ۵۰۰ و ترتیب نمایش.
- استان هتل فقط از مسیر `hotel.city.province` به دست می‌آید؛ ستون `province_id` به `hotels` اضافه نشده است.
- هیچ قیمت پایه، قیمت روزانه، ردهٔ قیمت، قیمت نفر اضافه/کودک، رزرو، پرداخت یا موجودیت موازی گالری ایجاد نشده است.

Migrationها:

- `database/migrations/2026_12_02_000001_create_provinces_table.php`
- `database/migrations/2026_12_02_000002_add_province_and_presentation_fields_to_cities.php`
- `database/migrations/2026_12_02_000003_create_hotel_types_table.php`
- `database/migrations/2026_12_02_000004_add_master_data_fields_to_hotels.php`

کلیدهای خارجی برای Province/City و HotelType/Hotel با حذف محدودشده تعریف شده‌اند. برای sort، Featured، ستاره و ترتیب عمومی index اضافه شده است. سازگاری اجرایی این migrationها با نسخهٔ MySQL مقصد هنوز تأیید نشده است.

## APIهای افزوده‌شده و تغییرکرده

### عمومی

- `GET /api/v1/provinces` — فهرست صفحه‌بندی‌شدهٔ استان‌ها.
- `GET /api/v1/provinces/{province:slug}/cities` — شهرهای یک استان.
- `GET /api/v1/hotel-types` — فقط انواع فعال.
- `GET /api/v1/cities/{city:slug}` — جزئیات شهر.
- `GET /api/v1/cities` — دو فیلتر Featured مستقل و ترتیب‌های متناظر.
- `GET /api/v1/hotels` — خروجی کارت بدون `description` کامل؛ جست‌وجو در نام/متن همان هتل، فیلتر شهر، نوع، وضعیت `is_hunt` و وعده؛ ترتیب `is_hunt DESC`, `sort_order ASC`, `name ASC`.
- `GET /api/v1/hotels/{hotel:slug}` — جزئیات کامل و مشخصات جدید هتل.

فیلتر ستاره در این مرحله پیاده‌سازی نشده است و برای مرحلهٔ فیلترها باقی می‌ماند. `is_hunt` همان مفهوم «هتل ویژه» است و در Resource عمومی نیز Boolean است. `is_active` و `is_published` فقط مدیریتی هستند.

### مدیریت

تمام routeهای مدیریت جدید زیر middleware موجود `auth:sanctum` و نقش `admin` هستند:

- CRUD صفحه‌بندی‌شدهٔ `/api/v1/admin/provinces`.
- CRUD صفحه‌بندی‌شدهٔ `/api/v1/admin/hotel-types`.
- upload و حذف تصویر شاخص استان، شهر و هتل؛ و upload و حذف ویدیوی معرفی هتل (۸ route).
- CRUD موجود شهر و ویرایش/نمایش هتل با فیلدهای Phase 06 به‌روز شد.

حذف استانی که شهر دارد و نوع هتلی که به هتل متصل است با `409` رد می‌شود. نوع غیرفعال عمومی نیست و برای انتساب جدید معتبر نیست؛ ارتباط قبلی حفظ می‌شود. `hotel_type_id` برای ایجاد هتل nullable باقی مانده تا رکوردهای فاقد نگاشت حدسی/اجباری نشوند.

### رسانه

- تصویر: JPG/JPEG، PNG و WebP؛ حداکثر ۴ MiB و محتوای واقعی معتبر.
- ویدیو: MP4، WebM و ویدیوی OGG (Theora)؛ حداکثر ۲۰ MiB. OGG صوتی پذیرفته نیست.
- MIME از محتوای واقعی تشخیص داده می‌شود و پسوند باید با آن سازگار باشد؛ خطای اعتبارسنجی پیش از ذخیره رخ می‌دهد.
- از collectionهای تک‌فایلی `featured_image` و `intro_video` روی Media Library موجود استفاده می‌شود. رابطهٔ گالری هتل فقط collectionهای گالری قبلی را می‌خواند.

## دست‌خط و قرارداد API

- Controllerهای عمومی و مدیریتی بر اساس دامنه جدا شده‌اند؛ Requestها اعتبارسنجی می‌کنند و خروجی‌های داده‌ای با Laravel API Resource تولید می‌شوند. `ApiBaseController` و قالب پاسخ فعلی حفظ شده‌اند.
- در فهرست هتل و شهر relationهای لازم eager-load می‌شوند. فیلدهای داخلی/وضعیت انتشار در Resource عمومی نیستند.
- Routeهای موجود حفظ شده‌اند. اکنون `route:list --path=api/v1` تعداد ۹۸ route نشان می‌دهد: ۸۶ مدیریت و ۱۲ عمومی/سلامت. برای هر ۹۸ route، یک صفحهٔ Markdown در `docs/routes/` وجود دارد.
- هیچ Swagger، OpenAPI، Postman، رابط کاربری یا پکیج تازه‌ای ایجاد نشده است.

## فایل‌های ایجادشده

- مدل‌ها: `app/Models/Province.php`, `app/Models/HotelType.php`.
- Controllerهای عمومی: `app/Http/Controllers/Api/V1/ProvinceController.php`, `HotelTypeController.php`.
- Controllerهای مدیریت: `app/Http/Controllers/Api/V1/Admin/ProvinceController.php`, `HotelTypeController.php`, `PresentationMediaController.php`.
- Requestها: `ProvinceRequest`, `HotelTypeRequest`, `PublicCityIndexRequest`, `AdminPresentationMediaRequest` در `app/Http/Requests/`.
- Resourceها: Province/AdminProvince، HotelType/AdminHotelType، CityDetail/AdminCity، HotelList و Media در `app/Http/Resources/`.
- تست: `tests/Feature/GeographyHotelMasterDataApiTest.php`.
- نگاشت خالی و مستند: `docs/data-mapping/city-province-mapping-template.csv`, `hotel-type-mapping-template.csv`, `README.md`.
- ۲۲ صفحهٔ مستقل Markdown برای routeهای تازه در `docs/routes/`.

## فایل‌های تغییریافته

- سورس: `routes/api/v1.php`; مدل‌های `City` و `Hotel`; کنترلرهای عمومی/مدیریتی شهر و هتل؛ `CityRequest`, `HotelRequest`, `PublicHotelIndexRequest`, `PublicIndexRequest`, `ValidMediaUpload`; Resourceهای عمومی/مدیریتی شهر و هتل.
- Harness تست: `tests/Concerns/CreatesProjectTestSchema.php`, `tests/Support/DomainApiTestCase.php`, تست‌های API شهر/هتل و `HotelGalleryUploadSecurityTest.php` برای استفادهٔ مشترک از schema آزمایشی.
- مستندات: `docs/API.md`, `docs/API-CONVENTIONS.md`, `docs/routes/README.md`، صفحات موجود شهر/هتل، `IMPLEMENTATION-STATUS.md`, `DECISIONS.md`.
- تغییرات قبلی `PHASE-06-GEOGRAPHY-HOTEL-PLAN.md` حفظ شده‌اند.

## بررسی‌ها و تست‌ها

- PHP فعال: 8.4.22؛ PHP 8.3 در این اجرا موجود/تأیید نشده است.
- `php artisan test`: موفق، ۶۴ passed، صفر failed، ۳ skipped، ۸۷۸ assertion.
- سه skipped قبلی رسانه حفظ شدند: دو تست ویدیوی واقعی به‌علت نبود ffmpeg و تست OGG صوتی به‌علت نبود fixture واقعی.
- پس از آخرین تغییر بارگذاری Resource، `GeographyHotelMasterDataApiTest`: ۴ passed، ۴۷ assertion.
- PHP lint فایل‌های تغییرکرده موفق بود.
- `php artisan route:list --path=api/v1`: تعداد ۹۸ route؛ `docs/routes/` نیز ۹۸ صفحهٔ route دارد.
- `git diff --check`: exit code 0؛ فقط پیام Git دربارهٔ نرمال‌سازی CRLF به LF برای تعدادی از فایل‌های دارای line ending ویندوز نمایش داده شد.
- تست‌ها با SQLite حافظه‌ای و Storage آزمایشی اجرا شدند. `.env.testing` موقت در پایان حذف شد و اکنون وجود ندارد.

## موارد حل‌نشده و اقدام مالک

- اتصال MySQL آزمایشی در این محیط تأیید نشد؛ هیچ migration یا اتصال دیتابیس انجام ندادم. اجرای migrationهای جدید باید فقط بعد از تهیه/تأیید دیتابیس آزمایشی خالی انجام شود.
- دادهٔ استان شهرها و نوع هتل‌ها حدس زده یا backfill نشده است. فایل‌های قالب باید با منبع واقعی تکمیل و مالک تأیید کند؛ روش SELECT فقط‌خواندنی در `docs/data-mapping/README.md` آمده است.
- نسخهٔ هدف PHP 8.3 با runtime واقعی اجرا نشده است؛ تست‌ها با PHP 8.4.22 اجرا شدند.
- نرخ روزانه/تقویمی، فیلتر ستاره، محتوا، SEO، بنر، جاذبه، استوری، Sitemap و `robots.txt` همچنان در فازهای بعدی‌اند.

به سایر فازها وارد نشدم؛ هیچ commit یا deploy انجام نشد.
