# وضعیت پیاده‌سازی فعلی

## Phase 07-F1 — بازبینی حذف (PARTIAL / UNVERIFIED)

کنترل حذف مدل برای رسانهٔ مالک مستقل، route حذف صریح، بررسی وابستگی pivot و cleanup قفل‌دار batch اضافه شده‌اند؛ تست‌ها و رفتار MySQL/Storage اجرا نشده‌اند. حفاظت SQL مستقیم، مستندات همهٔ مسیرهای تغییرکرده و سناریوهای تست باقی مانده‌اند؛ برای وضعیت دقیق به `PHASE-07F1-SHARED-MEDIA-OWNERSHIP.md` مراجعه شود.

## Phase 07-F1 — یکپارچه‌سازی API (ناقص)

خواندن جزئیات عمومی و گالری مدیریتی، بارگذاری جدید و تغییر و حذف ارتباط به جدول واسط متصل شده‌اند و دو مسیر اتصال/ویرایش ارتباط اضافه شده‌اند. **PARTIAL / UNVERIFIED:** حذف صریح رسانهٔ بلااستفاده، حفاظت سراسری حذف مستقیم، مستندات Swagger و تست‌های یکپارچهٔ جدید هنوز کامل نیستند؛ اجرای migration و استفادهٔ عملیاتی توصیه نمی‌شود. گزارش در `PHASE-07F1-SHARED-MEDIA-OWNERSHIP.md` است.

## Phase 07-F1 — تکمیل مالک مستقل (ناقص)

**PARTIAL / UNVERIFIED:** مدل `SharedMediaOwner`، migration انتقال مالکیت و اتصال داخلی با قفل اضافه شده‌اند. APIهای گالری همچنان از مالک هتل می‌خوانند؛ بنابراین migration مالک مستقل تا تکمیل یکپارچه‌سازی API نباید اجرا شود. حذف مستقیم رسانه و حفاظت حذف هتل تکمیل نشده‌اند. جزئیات و چک‌لیست در `PHASE-07F1-SHARED-MEDIA-OWNERSHIP.md` است.

## Phase 07-F1 — مالکیت رسانه

**PARTIAL / UNVERIFIED:** سرویس داخلی برای ویرایش و جداسازی ارتباط واسط با transaction و قفل رکورد رسانه اضافه شده و دو تست نوشته شده‌اند. سرویس هنوز به routeها وصل نیست. مالک مستقل، انتقال مالکیت رسانه‌های قدیمی، اتصال امن و حذف صریح رسانهٔ بلااستفاده هنوز پیاده‌سازی نشده‌اند؛ مسیر حذف قبلی همچنان Media Library و فایل را حذف می‌کند. این مرحله آمادهٔ استفاده نیست؛ جزئیات در `PHASE-07F1-SHARED-MEDIA-OWNERSHIP.md` است.

## Phase 07-E — ارتباط هتل و جاذبه

مسیرهای مدیریتی فهرست، اتصال، ویرایش و جداسازی و خروجی عمومی با روابط Eloquent، Form Request و Resource به سورس اضافه شده‌اند. مستندات مستقل و Attributes Swagger و تست‌های Feature و Unit نوشته شده‌اند. **وضعیت runtime و migration: UNVERIFIED**؛ هیچ تست، PHP یا migration اجرا نشده است. گزارش جزئی در `PHASE-07E-HOTEL-ATTRACTION-RELATIONSHIPS.md` است.

## Phase 07-D — مدیریت جاذبه

CRUD مدیریتی نوع جاذبه و جاذبه، فیلترها، Resourceها و Form Requestها در سورس اضافه شده‌اند؛ تست Feature نوشته شده اما اجرا نشده و Migrationهای Phase 07-B نیز اجرا نشده‌اند. Attributes OpenAPI برای ۱۶ عملیات این بخش اضافه شده‌اند؛ تولید JSON و انطباق runtime همچنان **UNVERIFIED** است. Routeهای مستقل Markdown در `docs/routes/` ایجاد شده‌اند.

## Phase 07 — تکمیل گالری هتل، جاذبه‌ها و هستهٔ هتل (بازبینی جاری)

| قابلیت | وضعیت | سورس/Route | اقدام/محدودیت |
|---|---|---|---|
| بارگذاری قبلی گالری هتل | COMPLETE | `HotelGalleryController`, `AdminGalleryUploadRequest`, `ValidMediaUpload`; `POST /api/v1/admin/hotels/{hotel}/gallery/media` | قرارداد ورودی تکی `file` حفظ شده است. |
| بارگذاری دسته‌ای تصویر | PARTIAL — پیاده‌سازی سورس انجام شد، runtime تأییدنشده | همان route با `files[]`؛ تست در `HotelGalleryUploadSecurityTest` | قبل از ذخیره همهٔ فایل‌های batch اعتبارسنجی می‌شوند؛ اجرای تست مجاز/انجام نشده است. ویدیو فقط در ورودی سازگار قبلی `file` پذیرفته می‌شود. |
| تغییر دستهٔ رسانه | PARTIAL — پیاده‌سازی سورس انجام شد، runtime تأییدنشده | `PATCH /api/v1/admin/hotels/{hotel}/gallery/media/{media}/category` | دستهٔ موجود یا `null`؛ رسانه باید متعلق به همان هتل باشد. route doc و OpenAPI attribute افزوده شده‌اند؛ تست نوشته و اجرا نشده است. |
| فعال/غیرفعال‌کردن رسانه و دسته‌بندی گالری | NOT_IMPLEMENTED | `media` و `gallery_categories` فعلاً ستون `is_active` ندارند | نیازمند migration؛ در این مرحله ساخته نشده است. |
| گروه‌بندی عمومی گالری بر اساس دسته و خروجی بدون‌دسته | PARTIAL | `HotelController@show`, `HotelResource`, `GalleryMediaResource` | خروجی فعلی flat است و فعال‌بودن رسانه/دسته را نمی‌تواند فیلتر کند؛ پس از تثبیت schema با Resource گروهی تکمیل شود. |
| اتصال Media Library موجود به چند هتل و جداسازی بدون حذف asset | NOT_IMPLEMENTED | جدول `media` رابطهٔ morph تک‌مالکیِ non-null دارد؛ حذف فعلی MediaLibrary فایل و رکورد را حذف می‌کند | باید association table روی همان Media Library طراحی شود و داده‌های فعلی backfill شوند؛ هیچ سیستم فایل/مدیای موازی ایجاد نشده است. |
| جاذبه‌ها و اتصال به هتل | NOT_IMPLEMENTED | Model، migration، route، request، resource و تست موجود نیست | منتظر تثبیت طرح migration و تصمیم واحد فاصله است. تصویر شاخص می‌تواند از Media Library موجود استفاده کند. |
| نوع‌های استاندارد و سفارشی قوانین هتل | PARTIAL | `HotelPolicy`/`hotel_policies` فعلی فقط `title`, `body`, `sort_order` دارند | CRUD و ترتیب فعلی کار می‌کند، اما نوع ساختاریافته برای سیاست‌های استاندارد در schema وجود ندارد؛ طرح migration پیش از پیاده‌سازی لازم است. |
| امکانات فعال و گروه‌بندی در جزئیات عمومی هتل | PARTIAL | `Amenity`, `AmenityCategory`, `HotelResource`; CRUD و pivots موجود | ستون فعال‌بودن در جدول امکانات و دسته‌ها وجود ندارد؛ API عمومی فعلی flat است. نیازمند migration و Resource گروهی است. |
| انتشار هتل و eager loading جزئیات | PARTIAL | `HotelController@show` فقط هتل فعال/منتشرشده را نشان می‌دهد و رابطه‌های فعلی را eager-load می‌کند | رفتار اصلی حفظ شده؛ eager load هدفمندِ فعال/دارای رسانه تا اضافه‌شدن statusهای schema قابل انجام نیست. |
| Cache هدفمند جزئیات هتل | OUT_OF_SCOPE فعلی | در سورس استفاده‌ای از cache برای جزئیات هتل پیدا نشد؛ تست از driver آرایه‌ای استفاده می‌کند | طبق تصمیم قبلی به Phase 16 موکول است؛ Cache tags یا flush سراسری اضافه نشد. |

تست‌های جدید: بارگذاری چندتصویری معتبر، رد اتمیک batch نامعتبر، و تغییر دستهٔ رسانه نوشته شده‌اند اما اجرا نشده‌اند. هیچ PHP، Composer، Artisan، تست یا Migration اجرا نشده است. گزارش جزئی و طرح پیشنهادی schema در `PHASE-07-HOTEL-GALLERY-ATTRACTIONS.md` است.

## Phase 06.1 — Swagger & OpenAPI

| قابلیت | وضعیت | پیاده‌سازی/فایل | بررسی و اقدام باقی‌مانده |
|---|---|---|---|
| وابستگی Swagger | COMPLETE (manifest/lock/vendor) | `composer.json`, `composer.lock`, `vendor/darkaonline/l5-swagger` | نصب‌شده: L5-Swagger 12.0.1، swagger-php 7.11.0، Laravel 13.45.0؛ PHP constraint `^8.3` و Laravel `^13.0` حفظ شده‌اند. |
| Swagger UI و JSON | PARTIAL | `config/l5-swagger.php`, middleware `SwaggerDocumentationAccess` | نشانی‌ها `/api/documentation` و `/docs`; تولید JSON و دسترسی HTTP هنوز در runtime تست نشده‌اند. |
| OpenAPI route coverage | PARTIAL — تطبیق ایستا انجام شد | `app/OpenApi/ApiDocumentation.php`, `tests/Feature/SwaggerDocumentationTest.php` | ۹۸ نام route و ۱۴۵ عملیات موجود در Attributes شمرده شد؛ تست، برابری دوطرفهٔ method/path با Laravel Route Collection را بررسی می‌کند اما در Codex اجرا نشده، پس نتیجهٔ زنده UNVERIFIED است. |
| Request schemas | PARTIAL — mapping سورس تکمیل شد | `app/OpenApi/ApiRequestSchemas.php`, `app/OpenApi/ApiDocumentation.php` | schemaهای create/update با فیلدهای Request، required/nullable و route-injected ID جدا شده‌اند؛ Query و multipart نیز بر مبنای Requestها بررسی شده‌اند. تولید نهایی و صحت serializer نسخهٔ swagger-php در runtime تأیید نشده است. `StoreHotelReviewRequest` عمداً مستند نشده چون route عمومی ثبت نظر هنوز وجود ندارد. |
| Resource/response schemas | PARTIAL — mapping سورس تکمیل شد | `app/OpenApi/ApiResourceSchemas.php`, `app/OpenApi/ApiResponseSchemas.php`, `app/OpenApi/ApiPaginationSchemas.php` | پاسخ‌های موفق به Resource/envelope متناظر، شامل paginator، array، empty، health و login متصل شدند؛ required scalarها و روابط شرطی `whenLoaded` جدا هستند. فقط ۲۶ صفحه از routeها نمونهٔ JSON دارند؛ هم‌خوانی نمونه‌ها و serializer runtime تأیید نشده است. |
| Auth و تفکیک دسترسی | PARTIAL | Security Scheme `sanctumBearer`; middleware routeها | تعریف HTTP Bearer است و JWT نیست؛ عملیات عمومی بدون Security و مدیریت با Bearer مستند شده‌اند. Middleware تولید بر اساس env پیاده شده، اما تست اجرا نشده است. |
| تست Swagger | NOT_RUN | `tests/Feature/SwaggerDocumentationTest.php` | تست‌های UI، JSON 3.1، مقایسهٔ دوطرفهٔ Route Collection، Security، schemaهای ورودی/خروجی، pagination، multipart و عدم افشای secrets تکمیل شده‌اند؛ هیچ‌کدام در این محیط اجرا نشده‌اند. |

نسخه‌های lock‌شده از فایل dependency بررسی شده‌اند؛ هیچ دستور PHP، Composer، Artisan یا تست در این Phase اجرا نشده است. Migration یا دیتابیس تغییر نکرده‌اند. فایل JSON تولیدشده پیشین ممکن است قدیمی باشد و باید مجدداً ساخته شود. گزارش جزئی در `PHASE-06.1-SWAGGER-IMPLEMENTATION.md` است.

## به‌روزرسانی اجرایی Phase 06

این بخش وضعیت جاری سورس را ثبت می‌کند و اظهارات قدیمی‌تر همین گزارش دربارهٔ استان، نوع هتل، فیلدهای جدید هتل، تصاویر شاخص، ویدیوی معرفی، خروجی عمومی و نبود تست‌های این موارد را جایگزین می‌کند.

| قابلیت | وضعیت سورس | فایل/Route | Model/Service | تست و مستندات | نقص/اقدام |
|---|---|---|---|---|---|
| استان‌ها و ارتباط شهر | PARTIAL | Model/Request/Resource/Controller و migrationهای افزایشی؛ `GET /provinces`, `GET /provinces/{slug}/cities`, Admin CRUD | `Province`؛ Service جداگانه ندارد | Feature test و route docs مستقل اضافه شده | migration اجرا نشده؛ نگاشت شهرهای موجود نیازمند فایل مصوب مالک است؛ province_id قدیمی nullable می‌ماند. |
| شهر و Featured | PARTIAL | CRUD موجود گسترش یافته؛ جزئیات عمومی، دو فیلتر Featured و upload/delete تصویر شاخص | `City`، رابطهٔ استان و Spatie Media | تست Featured و detail؛ route docs به‌روز | migration اجرا نشده؛ شهرهای قدیمی هنوز قابل اتصال به استان نیستند تا نگاشت تأیید شود. |
| انواع هتل | PARTIAL | Public list و Admin CRUD در `/hotel-types` | `HotelType`; Service جدا ندارد | تست حذف/غیرفعال‌سازی و نمایش؛ Markdown مستقل | نیازمند داده‌گذاری پس از دریافت فهرست مجاز مالک؛ migration اجرا نشده. |
| مشخصات پایهٔ هتل | PARTIAL | Admin Hotel CRUD و Public List/Detail | `Hotel` و `HotelRequest` | تست اعتبارسنجی/نمایش؛ Resourceهای عمومی و مدیریتی جدا | ستون‌های افزایشی هنوز روی DB اعمال نشده‌اند؛ نوع هتل موجود برای دادهٔ قبلی خالی است تا mapping مصوب برسد. |
| تصویر شاخص و ویدیوی معرفی | PARTIAL | ۸ route امن تحت Admin؛ collections تک‌فایلی `featured_image` و `intro_video` | مدل‌های Province/City/Hotel از Media Library | route docs مستقل؛ از `ValidMediaUpload` Phase 01 استفاده می‌شود | فایل واقعی ویدیو در تست‌ها همچنان skipped به علت نبود ffmpeg و OGG audio fixture. MySQL و Storage production تأیید نشده. |
| فهرست عمومی هتل | PARTIAL | `GET /api/v1/hotels`, `GET /api/v1/hotels/{slug}` | Eloquent eager loading و Laravel Resources | تست‌های فعلی و نمونه‌ها در API.md | sort/filter جدید در سورس هست؛ تا اجرای migrationهای جدید روی DB فعال نمی‌شود. قیمت تقویمی هنوز نیست. |

Migrationهای تازه `2026_12_02_000001` تا `000004` افزایشی‌اند؛ هیچ Migrationی اجرا نشده است. دیتابیس MySQL اصلی/آزمایشی دست‌نخورده است. سازگاری migrationها با MySQL واقعی و PHP هدف 8.3 همچنان UNVERIFIED است؛ تست SQLite حافظه‌ای فقط رفتار کد و schema دستی harness را بررسی می‌کند.

سورس Phase 06، مسیرهای عمومی و مدیریتی را در مجموع به ۹۸ route `/api/v1` می‌رساند. ۲۲ صفحهٔ route مستقل برای endpointهای تازه افزوده شده و صفحات شهر/هتل که قراردادشان عوض شده به‌روز شده‌اند. وضعیت جدید Swagger/OpenAPI در بخش Phase 06.1 ثبت شده است؛ Postman ایجاد نشده است.

## خلاصهٔ ممیزی

مخزن بررسی‌شده `basicStructure` است. در پوشهٔ کاری تغییرات commit‌نشده و فایل‌های جدید زیادی از مراحل قبلی وجود دارد؛ این ممیزی وضعیت فعلی working tree را توصیف می‌کند و آن را با baseline پاک مقایسه نمی‌کند. هیچ‌یک از تغییرات موجود در این مرحله بازنویسی نشده‌اند.

- PHP اجرایی: `8.4.22`
- نسخهٔ نصب‌شدهٔ Laravel: `13.44.1` (قید Composer: `^13.0`)
- نسخهٔ هدف پروژه PHP `8.3` است؛ Composer روی `8.3.0` حل می‌کند و `composer.lock` با این هدف بازسازی شده است. `composer prohibits php 8.3.0 --locked --tree` هیچ blockerی نیافت و Audit موفق بود؛ اجرای واقعی با PHP 8.3 هنوز **UNVERIFIED** است، چون runtime در این محیط موجود نیست.
- `ext-gd` به نیازمندی‌های PHP پروژه افزوده شده است؛ اعتبارسنجی محتوای تصاویر Phase 01 به GD نیاز دارد.
- نسخه‌های مرتبط نصب‌شده: Sanctum `4.5.0`، Spatie Permission `8.5.1`، Media Library `11.23.14`
- تنظیمات پیش‌فرض مشاهده‌شده: Cache=`file` و Storage=`local`; Queue در سورس اتصال `database` دارد اما default=`sync` است. این با معماری مصوب Database Queue کاملاً منطبق نیست.
- MySQL فناوری هدف است؛ `.env` محلی وجود ندارد. وضعیت اتصال، اعمال migrationها و schema واقعی پایگاه داده از این ممیزی قابل تأیید نیست.
- `00-audit-existing.md` و فایل راهنمای ریشهٔ `AGENTS.md` در پروژه پیدا نشدند. `README.md` متن پیش‌فرض Laravel است؛ `docs/API.md` مستند پروژه‌ای موجود است.
- Phase 03 تست‌ها را فقط روی SQLite حافظه‌ای و schema آزمایشی ساخته‌شده در حافظه اجرا کرد؛ migrationها و دیتابیس MySQL دست‌نخورده ماندند. جزئیات در `PHASE-03-TESTING-ENVIRONMENT.md` است.

## معماری و اجزای موجود

### API عمومی

پیشوند نسخه `/api/v1` است. routeهای عمومی آماده:

| مسیر | وضعیت و رفتار |
|---|---|
| `GET /health` | پاسخ سلامت ساده |
| `GET /cities` | فهرست صفحه‌بندی‌شده و جست‌وجوی نام شهر |
| `GET /cities/{city:slug}/streets` | خیابان‌های همان شهر با جست‌وجوی محلی |
| `GET /amenity-categories` | فهرست دسته‌بندی امکانات با جست‌وجوی نام |
| `GET /amenities` | امکانات با جست‌وجوی نام و فیلتر دسته |
| `GET /hotels` | هتل فعال و منتشرشده؛ جست‌وجو در نام/توضیح، شهر، `is_hunt` و نام دقیق پلن وعده |
| `GET /hotels/{hotel:slug}` | جزئیات عمومی، شامل شهر/خیابان، امکانات، اتاق‌ها و ظرفیت، پلن‌ها، رسانه، قوانین و امتیاز تأییدشده‌ها |
| `GET /hotels/{hotel:slug}/reviews` | فقط نظرهای تأییدشدهٔ هتل منتشرشده |

فهرست‌ها با `page` و `per_page` صفحه‌بندی می‌شوند. جست‌وجوی هر endpoint عمومی در همان نوع داده محدود است. فیلتر شهر، `is_hunt` و وعده پشتیبانی می‌شوند. فیلتر خیابان/منطقه/تخت طبق تصمیم قطعی لازم نیست؛ نوع/ستاره و قیمت تقویمی هنوز در schema/API نیستند.

### API مدیریت

route:list فعلی، ۸۶ route مدیریتی زیر `/api/v1/admin` و ۱۲ route عمومی/سلامت زیر `/api/v1` (جمعاً ۹۸) نشان می‌دهد. Login فقط `throttle:5,1` دارد؛ ۸۵ route مدیریتی دیگر با `auth:sanctum` و نقش `admin` محافظت شده‌اند. برای تمام ۹۸ route صفحهٔ مستقل Markdown در `docs/routes/` وجود دارد.

- ورود، خروج و کاربر جاری مدیر؛ ورود با throttle.
- CRUD شهر، خیابان، دسته‌بندی امکانات و امکان.
- فهرست، جزئیات، ایجاد و ویرایش هتل؛ تغییر `is_hunt`، `is_active` و `is_published` فقط در Resource/Request مدیریتی.
- CRUD اتاق، ظرفیت پایه/اضافه، پلن وعده و قوانین؛ اتصال و جداسازی امکانات هتل و اتاق.
- CRUD دسته‌بندی گالری، فهرست/بارگذاری/ترتیب/حذف رسانهٔ هتل.
- فهرست صفحه‌بندی‌شدهٔ نظرها، تغییر تأیید و پاسخ مدیر.
- route عمومی ثبت نظر فعلاً وجود ندارد؛ ثبت نظر بدون عضویت الزام قطعی است و باید در مرحلهٔ نظرات اضافه شود.

گروه‌های route پایه از `Route::apiResource` استفاده می‌کنند؛ routeهای وابسته به هتل صریح نوشته شده‌اند. کنترلرهای فرزند اتاق/پلن/قانون/نظر/رسانه عموماً رکورد را از رابطهٔ والد محدود می‌کنند.

### کنترلر، Service، Model، Resource و Request

- کنترلرهای عمومی و مدیریتی مستقیم queryهای Eloquent را اجرا می‌کنند؛ Service دامنه‌ای فعالی در `app/Services` وجود ندارد.
- Repository عمومی وجود دارد، اما در کنترلرهای فعلی مصرف نشده و Provider آن binding فعال مشخصی ندارد.
- مدل‌های دامنهٔ موجود: `City`, `Street`, `AmenityCategory`, `Amenity`, `Hotel`, `Room`, `RoomMealPlan`, `GalleryCategory`, `GalleryMedia`, `HotelPolicy`, `HotelReview`, و `User`.
- رابطه‌های اصلی مطابق کلیدهای خارجی migration تعریف شده‌اند. `Hotel::average_rating` از رابطهٔ نظرهای تأییدشده میانگین می‌گیرد؛ API نیز aggregate را فقط از همان رابطه بارگذاری می‌کند.
- Form Requestها برای اعتبارسنجی ورودی موجودند. `authorize()` غالباً true است، پس کنترل دسترسی به route middleware وابسته است.
- Resourceهای عمومی از مدیریتی جدا شده‌اند، به‌ویژه هتل و نظر. Resource عمومی هتل وضعیت انتشار را افشا نمی‌کند.
- مدیریت رسانه از Media Library و disk عمومی استفاده می‌کند؛ پس از اصلاح این مرحله، Form Request نوع واقعی محتوا/ساختار، تطبیق پسوند و سقف JPG/JPEG/PNG/WebP تا ۴ MiB و MP4/WebM/OGG ویدیویی تا ۲۰ MiB را بررسی می‌کند.
- معماری مصوب Service Layer است، اما سرویس‌های دامنه ساخته نشده‌اند و کنترلرهای موجود مستقیم Eloquent را اجرا می‌کنند؛ برای قابلیت‌های بعدی باید Service Layer پیاده شود. Cache پیش‌فرض File و disk پیش‌فرض Local مطابق مصوبه‌اند؛ Database Queue فقط connection تعریف‌شده دارد و فعال پیش‌فرض نیست.

## ساختار schema قابل استنباط از migrationها

این موارد تعریف‌شده در سورس migration هستند، نه تأیید وضعیت DB اجراشده:

| جدول‌ها | داده و روابط مهم |
|---|---|
| `cities`, `streets` | خیابان متعلق به شهر؛ یکتایی نام خیابان در شهر و قید مرکب برای جلوگیری از نسبت‌دادن خیابان شهر دیگر به هتل |
| `amenity_categories`, `amenities` | امکان متعلق به دسته؛ دسته در صورت استفاده قابل حذف نیست |
| `hotels` | شهر اجباری، خیابان اختیاری، نام/slug/توضیح و `is_hunt`; migration جداگانه `is_active` و `is_published` را اضافه می‌کند |
| `rooms`, `room_meal_plans` | اتاق متعلق به هتل با ظرفیت پایه و اضافه؛ پلن وعده متعلق به اتاق و یکتا بر اساس نام در همان اتاق |
| `amenity_hotel`, `amenity_room` | pivotهای چندبه‌چند با کلید مرکب و حذف آبشاری |
| `gallery_categories`, `media` | دسته‌بندی سراسری با slug یکتا؛ `media` جدول polymorphic پروژه است و FK دسته nullable دارد |
| `hotel_policies` | قانون هتل با `sort_order` |
| `hotel_reviews` | هتل، نویسنده، rating عددی، متن، boolean تأیید، پاسخ و زمان پاسخ؛ وضعیت نظر فقط دودویی است |
| `users`, `personal_access_tokens`, جداول Spatie | حساب‌های کاربر و توکن Sanctum؛ نقش/مجوز و pivotهای نقش/permission |

جدول قیمت تقویمی، رزرو، پرداخت، حساب مهمان یا جداول مقاله/جاذبه/لندینگ/بنر وجود ندارد. migrationها index و FKهای اصلی را تعریف می‌کنند. بازهٔ rating در Form Request محدود به ۱ تا ۵ می‌شود، اما migration فقط unsigned tiny integer دارد و constraint پایگاه داده برای حداکثر ۵ تعریف نکرده است.

## احراز هویت و مجوزهای موجود

- Sanctum برای personal access token استفاده می‌شود؛ ورود مدیر ایمیل/گذرواژه می‌گیرد، Bearer token می‌دهد و خروج فقط توکن جاری را حذف می‌کند.
- `config/sanctum.php` مقدار expiration را `null` دارد؛ توکن‌ها زمان انقضای سراسری تنظیم‌شده ندارند.
- `User` شامل `HasApiTokens` و `HasRoles` است. Spatie جداول نقش و مجوز را دارد، اما دسترسی routeها فعلاً تنها `role:admin` است؛ permissionهای ریزدانه در routeها/کنترلرها استفاده نمی‌شوند.
- فرمان `admin:create` ساخت نخستین مدیر را تعاملی و با ورودی مخفی گذرواژه انجام می‌دهد؛ نقش `admin` را با guard `web` می‌سازد.
- ثبت‌نام عمومی مدیر/مهمان وجود ندارد.

## ماتریس تطبیق نیازمندی‌ها با سورس

مبنای ماتریس، نیازهایی است که در گفت‌وگوی حاضر و تصمیم‌های اصلاحی اخیر ثبت شده‌اند، همراه با وضعیت سورس در زمان ممیزی. فایل `00-audit-existing.md` در مخزن موجود نیست؛ این محدودیت به عنوان مبنای گزارش ثبت شده است.

وضعیت‌ها دربارهٔ پیاده‌سازی قابل مشاهده در سورس‌اند، نه موفقیت اجرا روی MySQL. Phase 03 تست‌های Feature پایه را اضافه کرد؛ Phase 04-A اعتبارسنجی update را اصلاح کرد؛ Phase 04-B Exceptionهای API را JSON و خروجی خطا را ایمن/یکپارچه کرد؛ Phase 05 مدیریت محدود کاربران و نشست‌های Sanctum را افزود. آخرین اجرای کامل روی PHP 8.4.22 و SQLite حافظه‌ای: ۶۳ تست، ۶۰ موفق، صفر ناموفق، ۳ skipped و ۸۳۰ assertion. سه تست ویدیویی Phase 01 به‌دلیل نبود fixture واقعی همچنان skipped هستند. اجرای واقعی PHP 8.3 و MySQL همچنان UNVERIFIED است؛ جزئیات در `PHASE-05-USERS-AUTH-SESSIONS.md` آمده‌اند.

| قابلیت | وضعیت | سورس مرتبط | Routeهای فعلی | Model / Service | مستندات | تست | مشکل موجود و اقدام موردنیاز |
|---|---|---|---|---|---|---|---|
| سازگاری PHP 8.3 و `composer.lock` | UNVERIFIED | `composer.json`, `composer.lock`, `PHASE-02B-PHP-COMPATIBILITY-RESULT.md` | همهٔ routeها؛ رفتار route به PHP runtime وابسته است | موضوعیت ندارد | گزارش Phase 02-B | کل suite روی PHP 8.4.22: ۱۷ موفق، ۳ skipped، ۱۳۷ assertion؛ اجرای PHP 8.3 واقعی در دسترس نبود | `config.platform.php=8.3.0` و `ext-gd=*` ثبت شد؛ lock هدفمند بازسازی شد. `composer validate --strict`, `composer audit --locked` و `composer prohibits php 8.3.0 --locked --tree` موفق‌اند و blocker سازگاری باقی نمانده است. `check-platform-reqs` روی PHP واقعی 8.4.22 موفق است و PHP 8.3 را اثبات نمی‌کند؛ اجرای واقعی و تکمیل ۳ تست ویدیویی skipped بعداً لازم است. |
| Cache/File و Local Storage | COMPLETE | `config/cache.php`, `config/filesystems.php` | همهٔ routeها؛ آپلود رسانه زیر `/admin/hotels/{hotel}/gallery/media` | موضوعیت ندارد | این گزارش و `docs/API.md` | اجرای محیط production بررسی نشد | defaultهای سورس File و Local هستند و با تصمیم مصوب سازگارند؛ رفتار env تولید هنوز UNVERIFIED است. |
| Database Queue | PARTIAL | `config/queue.php`, migrations فعلی | route مستقیم ندارد؛ برای Jobهای آینده | Jobهای دامنه مشاهده نشد؛ Service ندارد | در مستند جاری قبلاً توصیف نشده | تست queue ندارد | connection دیتابیس تعریف شده اما default `sync` است؛ جدول `jobs` در migrationهای فهرست‌شده دیده نشد. فعال‌سازی/تغییر schema فقط پس از تأیید مالک DB انجام شود. |
| Service Layer مصوب | NOT_IMPLEMENTED | کنترلرهای `app/Http/Controllers/Api/V1/**`; `app/Services` وجود ندارد | همهٔ endpointهای دامنه‌ای در Controller | Modelها موجودند؛ Service دامنه‌ای وجود ندارد. Repository پایه هست ولی APIها از آن استفاده نمی‌کنند. | `REFERENCE-STYLE.md` الگوی موجود را ثبت می‌کند؛ DECISIONS معماری مصوب را ثبت می‌کند | تست Service ندارد | توسعهٔ بعدی باید منطق کاربردی را از Controller به Service منتقل کند، بدون بازنویسی بی‌دلیل قابلیت‌های موجود. |
| اتصال و schema واقعی MySQL | UNVERIFIED | `config/database.php`, `database/migrations/*`; `.env` محلی وجود ندارد | همهٔ APIهای دیتابیس‌محور | Modelها موجودند؛ Service ندارد | `docs/API.md` روش تنظیم و اجرای migrate را دارد | اتصال یا تست DB انجام نشد | فقط schema تعریف‌شده در migration قابل بررسی است. وجود DB، نسخهٔ schema و migrationهای اعمال‌شده را در محیط مجاز بررسی کنید؛ رمز را وارد گزارش نکنید. |
| سلامت سرویس | COMPLETE | `routes/api/v1.php` | `GET /api/v1/health` | ندارد/لازم نیست | در `docs/API.md` آمده | تست اختصاصی ندارد | پاسخ سادهٔ در دسترس بودن وجود دارد؛ health وابستگی به DB را نمی‌سنجد. اگر مقصود readiness دیتابیس هم هست، آن را تصمیم جدا بدانید. |
| قرارداد پاسخ موفق و صفحه‌بندی | COMPLETE | `app/Http/Controllers/Api/V1/ApiBaseController.php`, `app/Http/Resources/*` | استفاده‌شده در routeهای عمومی/مدیریتی | موضوعیت ندارد؛ Service ندارد | `docs/API-CONVENTIONS.md`, `docs/API.md`, صفحات مستقل Route | `ApiExceptionResponseTest` ساختار Resource single/list، 201/200، حذف 200 و paginator را آزمود | پاسخ موفق و pagination موجود حفظ شده‌اند؛ همهٔ داده‌های دامنه از Resource/Resource Collection می‌آیند. |
| Exceptionها و قالب خطای API | COMPLETE | `app/Exceptions/Handler.php`, `app/Http/Middleware/Authenticate.php` | همهٔ مسیرهای `/api/*`؛ احراز هویت و خطاهای Route/Model/Validation/Permission/Throttle | موضوعیت ندارد | `docs/API-CONVENTIONS.md`, `docs/API.md`, صفحات Route | `ApiExceptionResponseTest`: 401/403/404/405/409/422/429/400/413/415/500/503، headerها و عدم افشا | JSON حتی بدون Accept؛ 422 شامل `message/errors`، خطای دیگر `message`; headerهای 405/429 حفظ می‌شوند و 5xx عمومی‌اند. QueryException بی‌دلیل 409 نمی‌شود. CORS تغییر نکرد. |
| مستند مستقل Markdown برای همهٔ routeهای موجود | COMPLETE | `docs/routes/README.md`, `docs/routes/*.md` | هر یک از ۹۸ route API یک صفحهٔ Markdown دارد | موضوعیت ندارد | صفحهٔ Route + قرارداد مشترک API | Phase 06: صفحات جدید route و تغییرات شهر/هتل تطبیق شدند | Markdown حفظ می‌شود و با OpenAPI تکمیل می‌شود؛ Migrationهای Phase 06 ساخته شده ولی اجرا نشده‌اند. |
| احراز هویت مدیر (ورود/خروج/من) | COMPLETE | `app/Http/Controllers/Api/V1/Admin/AuthController.php`, `app/Http/Requests/AdminLoginRequest.php`, `app/Models/User.php`, `app/Http/Middleware/Authenticate.php` | `POST /api/v1/admin/auth/login`, `POST .../logout`, `GET .../me` | `User`; Service ندارد | `docs/API.md`, `docs/API-CONVENTIONS.md`, route docs | `AdminAuthenticationTest`, `ApiExceptionResponseTest` | جریان Bearer token Sanctum، rate limit و خروج توکن جاری حفظ شده‌اند. تغییر گذرواژه endpoint ندارد؛ expiration سراسری `null` است و سیاست عمر توکن برای production به تصمیم مالک نیاز دارد. |
| مدیریت کاربران توسط مدیر | COMPLETE (محدودهٔ تأییدشده) | `app/Http/Controllers/Api/V1/Admin/UserController.php`, `app/Http/Requests/AdminUserIndexRequest.php`, `app/Http/Requests/AdminUserRequest.php`, `app/Http/Resources/AdminUserResource.php`, `app/Models/User.php` | `GET/POST /api/v1/admin/users`, `GET/PATCH /api/v1/admin/users/{user}`؛ role admin | User موجود؛ CRUD سبک با Eloquent مطابق الگوی کنترلر فعلی؛ Service دامنه‌ای جدید لازم نشد | چهار صفحهٔ مستقل `docs/routes/api-v1-admin-users-*.md`, `docs/API.md`, `docs/API-CONVENTIONS.md` | `AdminUserSessionManagementTest`: جست‌وجو، صفحه‌بندی، create/update، unique، hash، payload حساس و منع role/password | جست‌وجو فقط name/email؛ ایجاد کاربر عادی با گذرواژهٔ تأییدشده حداقل ۱۲ نویسه؛ ویرایش فقط نام/ایمیل. هیچ role/permission قابل انتساب نیست. حذف/غیرفعال‌سازی/تغییر رمز مدیر خارج از پیاده‌سازی و نیازمند تصمیم مالک است. |
| نشست‌های Sanctum | COMPLETE | `app/Http/Controllers/Api/V1/Admin/AuthController.php`, `app/Services/UserSessionService.php`, `app/Http/Resources/SessionResource.php`, جدول موجود `personal_access_tokens` | `GET /api/v1/admin/auth/sessions`, `DELETE /api/v1/admin/auth/sessions/{session}`, `POST /api/v1/admin/auth/logout-all`؛ گروه `auth:sanctum` + `role:admin` | Service عملیات محدود به User جاری روی PersonalAccessToken را اجرا می‌کند؛ جدول موازی ندارد | سه صفحهٔ مستقل `docs/routes/api-v1-admin-auth-*` و `docs/API.md`, `docs/API-CONVENTIONS.md` | `AdminUserSessionManagementTest`: Bearer واقعی، نشست جاری، ابطال، مالکیت و عدم نمایش نشست دیگران، خروج همه، توکن نامعتبر و منقضی | فقط نشست‌های مالک احرازشده قابل فهرست/ابطال‌اند؛ Resource token/hash را نشان نمی‌دهد. logout-all توکن جاری را هم حذف می‌کند. انقضای کلی تنظیم نشده؛ expiry صریح token رد می‌شود. فرمان Sanctum برای prune هست اما زمان‌بندی نشده. |
| bootstrap اولین مدیر | COMPLETE | `app/Console/Commands/CreateAdminCommand.php` | فرمان Artisan `admin:create`، نه HTTP | `User`, Spatie `Role`; Service ندارد | در `docs/API.md` راهنما دارد | تست فرمان ندارد | گذرواژه تعاملی و مخفی است؛ نقش با guard `web` ساخته می‌شود. اجرای هم‌زمان چند bootstrap و رویهٔ عملیاتی محیط واقعی بررسی شود. |
| نقش و مجوز مدیر | PARTIAL | `app/Http/Kernel.php`, `app/Models/User.php`, `config/permission.php`, migration Spatie | کل گروه `/api/v1/admin/*` با `auth:sanctum`, `role:admin`؛ ورود استثنای throttle دارد | `User` دارای `HasRoles`; Service ندارد | نقش `admin` در `docs/API.md` و route docs آمده | تست مجوز ندارد | ساختار موجود حفظ می‌شود. هیچ تغییر Role/Permission یا جداول مرتبط بدون تأیید مالک انجام نشود؛ permissionهای ریزدانه در routeها مصرف نمی‌شوند. |
| شهرها و خیابان‌ها، API عمومی و CRUD مدیریت | COMPLETE | `City`, `Street`; `CityController`, `StreetController`; Requests/Resources متناظر؛ migrations 000001 | عمومی: `GET /cities`, `GET /cities/{city:slug}/streets`; مدیریت: `/admin/cities`, `/admin/streets` با CRUD | Modelها و روابط موجود؛ Service ندارد | routeها و ورودی‌ها در `docs/API.md` هستند | تست دامنه ندارد | قید مرکب شهر/خیابان در schema و اعتبارسنجی وجود دارد؛ روی DB واقعی تأیید نشده است. |
| دسته‌بندی امکانات | COMPLETE | `AmenityCategory`, کنترلرهای عمومی و Admin، `AmenityCategoryRequest/Resource`; migration 000002 | `GET /amenity-categories`; مدیریت CRUD `/admin/amenity-categories` | Model/رابطه موجود؛ Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | حذف دستهٔ دارای امکان با 409 رد می‌شود. |
| امکانات و اتصال به دسته | COMPLETE | `Amenity`, کنترلرهای عمومی و Admin، `AmenityRequest/Resource`; migration 000002 | `GET /amenities`; مدیریت CRUD `/admin/amenities` | Model/روابط موجود؛ Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | اتصال به هتل/اتاق در ردیف جدا آمده است؛ حذف امکان از pivotها به FKها متکی است. |
| مدیریت فیلدهای پایهٔ هتل | PARTIAL | Model/Request/Resource/Controller و migration افزایشی Phase 06 | `GET/POST /admin/hotels`, `GET/PUT/PATCH /admin/hotels/{hotel}` | `Hotel`; Service دامنه‌ای جدا ندارد | docs/API.md و route docs مدیریت هتل به‌روز | `GeographyHotelMasterDataApiTest`, `HotelApiTest` | ستون‌های نوع، هویت، ساختمان، زمان، متن و ترتیب در سورس/Request/Resource هستند؛ DB migration هنوز اجرا نشده. is_hunt مصوباً هتل ویژه است. |
| انتشار عمومی هتل | COMPLETE | `HotelController`, `HotelResource`, `HotelRequest`, `Hotel` | `GET /hotels`, `GET /hotels/{slug}`, `GET /hotels/{slug}/reviews`; مدیریت وضعیت در `PUT/PATCH /admin/hotels/{hotel}` | `Hotel`; Service ندارد | در `docs/API.md` | تست انتشار ندارد | فهرست/جزئیات/نظر عمومی شرط `is_active=true AND is_published=true` دارند؛ رفتار از روی کد تأیید شد، نه تست اجرایی. |
| جست‌وجوی عنوان/متن هتل | COMPLETE | `HotelController`, `PublicHotelIndexRequest` | `GET /api/v1/hotels?q=...` | `Hotel`; Service ندارد | docs/API.md و route docs فهرست عمومی | `HotelApiTest` | جست‌وجو در name/full_name/description/short_description همان هتل انجام می‌شود. |
| فیلتر نام، شهر، نوع و هتل ویژه | PARTIAL | `HotelController`, `PublicHotelIndexRequest`, `Hotel` | `GET /api/v1/hotels?q=...&city_id=...&hotel_type_id=...&is_hunt=...` | `Hotel`; Service ندارد | docs/API.md و route docs | `HotelApiTest`, `GeographyHotelMasterDataApiTest` | نوع و is_hunt قابل فیلترند؛ فیلتر ستاره در این فاز عمداً پیاده نشده است. |
| معنای `is_hunt` در برابر «هتل ویژه» | COMPLETE | `Hotel`, `HotelRequest`, Admin/Public Resources | update مدیریت و خروجی عمومی هتل | فیلد موجود؛ Service ندارد | DECISIONS.md و docs/API.md تصمیم را ثبت می‌کنند | تست رفتار Boolean در `HotelApiTest` | مالک تأیید کرد is_hunt همان هتل ویژه است؛ فیلد دوم ساخته نشده است. |
| فیلتر وعدهٔ غذایی | COMPLETE | `HotelController`, `Room`, `RoomMealPlan`, `PublicHotelIndexRequest` | `GET /api/v1/hotels?meal_plan=...` | `Hotel → rooms → mealPlans`; Service ندارد | در `docs/API.md` | تست فیلتر ندارد | تطبیق نام پلن دقیق است و فیلتر از وجود پلن در یکی از اتاق‌ها استفاده می‌کند؛ تأیید شود این تطبیق دقیق قرارداد مطلوب است. |
| مدیریت نوع هتل و فیلتر نوع/ستاره | PARTIAL | `HotelType`, Controllerها، Request/Resource و migrations Phase 06 | `GET /hotel-types`; Admin CRUD `/admin/hotel-types`; فیلتر `hotel_type_id` | `HotelType`; Service ندارد | API.md و route docs مستقل | `GeographyHotelMasterDataApiTest` | نوع فعال عمومی و نوع غیرفعال پنهان/غیرقابل‌انتساب است؛ فیلتر ستاره در مرحلهٔ فیلترهای آینده قرار دارد؛ migrations اجرا نشده‌اند. |
| فیلتر هتل بر اساس خیابان | OUT_OF_SCOPE | `Hotel`, `Street` | پارامتر فیلتر ندارد | مدل خیابان موجود است؛ Service ندارد | تصمیم در `DECISIONS.md` | تست ندارد | فیلتر خیابان صریحاً لازم نیست؛ اضافه نشود. رابطهٔ هتل و خیابان در دادهٔ پایه باقی است. |
| فیلتر هتل بر اساس منطقه/محدوده | OUT_OF_SCOPE | فیلد/Model منطقه در هتل وجود ندارد | پارامتر فیلتر ندارد | Model/Service ندارد | تصمیم در `DECISIONS.md` | تست ندارد | صریحاً لازم نیست؛ مختصات/نقشه یا فیلتر منطقه اضافه نشود. |
| فیلتر هتل بر اساس تعداد تخت | OUT_OF_SCOPE | `Room` فعلاً ظرفیت دارد، نه تخت | پارامتر فیلتر ندارد | Model تخت فعلاً ندارد؛ Service ندارد | تصمیم در `DECISIONS.md` | تست ندارد | فیلتر هتل بر مبنای تخت لازم نیست؛ قابلیت «مشخصات تخت اتاق» جداگانه NOT_IMPLEMENTED است. |
| فیلتر و نمایش بازهٔ قیمت | NOT_IMPLEMENTED | Model/جدول قیمت روزانه وجود ندارد | Route/پارامتر ندارد | Model/Service ندارد | در `docs/API.md` وابسته به قیمت‌گذاری معرفی شده | تست ندارد | ابتدا واحد پول، تقویم و قواعد نرخ روزانه/وعده تعیین و پیاده شود؛ بعد range filter و پاسخ قیمت اضافه شود. |
| جزئیات عمومی هتل و Resource | PARTIAL | `HotelController`, `HotelResource`, `RoomResource`, `HotelPolicyResource`, `GalleryMediaResource` | `GET /api/v1/hotels/{slug}` | روابط Model موجود؛ Service ندارد | نمونه و فیلدها در `docs/API.md` | تست Resource ندارد | داده‌های موجود برمی‌گردند؛ فیلدهای هتلِ غایب در نیازهای فیلتر/محتوا قابل نمایش نیستند. خروجی عمومی از فیلدهای وضعیت مدیریتی جداست. |
| اتاق و ظرفیت پایه/اضافه | COMPLETE | `HotelRoomController`, `RoomRequest/Resource`, `Hotel`, `Room`; migration 000004 | مدیریت CRUD `/admin/hotels/{hotel}/rooms[/{room}]`; عمومی توکار در جزئیات هتل | `Hotel → Room`; Service ندارد | در `docs/API.md` و route docs اتاق | تست اختصاصی ندارد | ظرفیت پایه و اضافه موجود است و هیچ price calculation بر اساس تعداد نفرات اجرا نمی‌شود؛ قابلیت پرداخت/رزرو خارج از scope است. |
| مشخصات تعداد و نوع تخت اتاق | NOT_IMPLEMENTED | `Room`, `RoomRequest`, `RoomResource`, migration 000004 (ستون تخت ندارد) | در حال حاضر در CRUD `/admin/hotels/{hotel}/rooms[/{room}]` ورودی/خروجی تخت ندارد | Model/Service ندارد | در مستند جاری قبلاً ثبت نشده؛ اکنون roadmap/report شده | تست ندارد | تعداد و نوع تخت باید به مشخصات مدیریتی اتاق و Resource نمایش اتاق افزوده شود؛ این داده برای فیلتر هتل استفاده نمی‌شود. هر schema change منوط به تأیید مالک است. |
| اتصال/جداسازی امکانات هتل و اتاق | COMPLETE | `HotelAmenityController`, `HotelController`, `HotelRequest`, `RoomRequest`, `Amenity`, pivot migration 000005 | `POST/DELETE /admin/hotels/{hotel}/amenities/{amenity}` و `.../rooms/{room}/amenities/{amenity}` | BelongsToMany و pivotها؛ Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | routeها زیر هتل و نقش‌دارند؛ اتاق به هتل scope می‌شود. |
| پلن وعدهٔ غذایی اتاق | COMPLETE | `RoomMealPlanController`, `RoomMealPlanRequest`, Admin/Public Resources, `RoomMealPlan`; migration 000004 | CRUD `/admin/hotels/{hotel}/rooms/{room}/meal-plans[/{mealPlan}]`; خروجی عمومی در جزئیات هتل | `Room → RoomMealPlan`; Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | نام هر پلن در همان اتاق یکتا است؛ قیمت پلن فعلاً ندارد و خارج از schema فعلی نرخ است. |
| قیمت پایهٔ صرفاً نمایشی | NOT_IMPLEMENTED | ستون/Model قیمت پایه یافت نشد | Route ندارد | Model/Service ندارد | در `docs/API.md` پیشین نبود؛ در این گزارش تصمیم ثبت شد | تست ندارد | قیمت پایه فقط برای نمایش است و نباید نرخ روزانه را پر یا جایگزین کند؛ مشخص شود پایه به ازای اتاق/شب/پلن چگونه نمایش داده می‌شود. |
| قیمت کودک و نفر اضافه (مدیریت/نمایش) | NOT_IMPLEMENTED | ستون/Model قیمت کودک یا نفر اضافه وجود ندارد | Route ندارد | Model/Service ندارد | تصمیم در `DECISIONS.md` | تست ندارد | قیمت‌ها باید جداگانه مدیریت و به فرانت‌اند نمایش داده شوند؛ اما در محاسبهٔ نرخ براساس تعداد نفرات دخالت داده نشوند. قالب/واحد نمایش تعیین شود. |
| قیمت روزانه/تقویمی و بازهٔ قیمت | NOT_IMPLEMENTED | فایل/Model/Migration متناظر وجود ندارد | Route ندارد | Model/Service ندارد | در `docs/API.md` غیاب نرخ تقویمی آمده؛ این گزارش قواعد مستقل قیمت را اضافه می‌کند | تست ندارد | نرخ روزانه منبع قیمت اقامت است؛ قیمت پایه جایگزین آن نیست. تقویم/واحد/پلن/تاریخ‌های بدون نرخ و API مدیریت/نمایش را مشخص کنید؛ پس از تأیید مالک schema تغییر کند. |
| قوانین هتل و ترتیب نمایش | COMPLETE | `HotelPolicyController`, `HotelPolicyRequest`, Admin/Public Policy Resources, `HotelPolicy`; migration 000007 | CRUD `/admin/hotels/{hotel}/policies[/{policy}]`; عمومی در جزئیات هتل | `Hotel → HotelPolicy`; Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | ترتیب با `sort_order` انجام می‌شود؛ CRUD محدود به هتل والد است. |
| دسته‌بندی گالری موجود | PARTIAL | `HotelGalleryController`, `GalleryCategoryRequest/Resource`, `GalleryCategory`; migration 000006 | مدیریت: `/admin/hotels/{hotel}/gallery/categories[/{category}]` | `GalleryCategory → media`; Service ندارد | `docs/API.md` و route docs گالری | تست ندارد | همین سیستم باید حفظ و کامل شود؛ سیستم موازی نسازید. schema دسته را سراسری تعریف کرده و route هتل‌محور دسته را به هتل محدود نمی‌کند؛ تصمیم مالکیت را با محصول تطبیق دهید و GET فهرست را صفحه‌بندی کنید. |
| بارگذاری رسانهٔ هتل، فرمت و حجم | PARTIAL | `HotelGalleryController`, `AdminGalleryUploadRequest`, `App\Rules\ValidMediaUpload`, `GalleryMedia`, config Media Library, `Hotel`; migrationهای `media` و 000006 | `POST /api/v1/admin/hotels/{hotel}/gallery/media` با middleware فعلی | MorphMany و Media Library موجود؛ قاعدهٔ قابل‌استفادهٔ مجدد اضافه شد | `docs/API.md` و صفحهٔ مستقل route upload | `HotelGalleryUploadSecurityTest`: ۱۵ passed، ۳ skipped، ۱۳۵ assertion روی SQLite حافظه‌ای | انتخاب سقف از پسوند حذف، نوع واقعی با finfo، image decode، ساختار video، تطبیق پسوند، سقف بایتی، رد فایل خالی/فاقد ساختار مجاز/اجرایی و UUID filename اعمال شده‌اند. تست تصاویر واقعی و کنترل auth/storage موفق شد. سه سناریوی نیازمند نمونه/ابزار واقعی ویدیو (ویدیوی معتبر، ویدیوی بالای سقف، OGG صوتی) skipped شدند. ویدیو با decoder کامل رمزگشایی نمی‌شود؛ راستی‌آزمایی فایل‌های واقعی پیش از production لازم است. |
| فهرست، ترتیب و حذف رسانه | COMPLETE | `HotelGalleryController`, `GalleryMediaResource`, `Hotel::galleryMedia()` | `GET/DELETE /admin/hotels/{hotel}/gallery/media[/{media}]`, `PUT .../gallery/media/order` | Media Library و رابطهٔ polymorphic؛ Service ندارد | در `docs/API.md` | تست ندارد | فهرست صفحه‌بندی و ترتیب/حذف به رسانهٔ همان هتل محدود می‌شود؛ ترتیب یکپارچه میان collectionهاست و باید با UX گالری تطبیق داده شود. |
| ویدیوی صفحهٔ هتل | PARTIAL | همان Controller/Request/Model به‌علاوه `App\Rules\ValidMediaUpload` | بارگذاری فقط از `POST /api/v1/admin/hotels/{hotel}/gallery/media`؛ collection ویدیو و تصویر بر پایهٔ نوع تشخیص‌داده‌شده انتخاب می‌شود | همان رابطهٔ `Hotel` و `GalleryMedia`; اعتبارسنجی عمومی رسانه قابل‌استفادهٔ مجدد است | `docs/API.md` و صفحهٔ route upload | تست واقعی container در محیط جاری skipped | MIME/ساختار container و track ویدیو بررسی و OGG بدون Theora رد می‌شود؛ ولی نمونهٔ واقعی MP4/WebM/Ogg audio برای اجرای موفق سناریوها فراهم نبود. تأیید fixture واقعی قبل از production باقی است. |
| امتیاز میانگین و فهرست عمومی نظرها | COMPLETE | `HotelReview`, `Hotel::approvedReviews()/average_rating`, Public/Admin Review controllers, Resources; migration 000007 | `GET /api/v1/hotels/{slug}/reviews` | `Hotel → HotelReview`; Service ندارد | در `docs/API.md` و route docs | تست میانگین/انتشار ندارد | فقط نظرهای approved در خروجی عمومی‌اند و میانگین بر همین رابطه است. DB constraint امتیاز را به ۱..۵ محدود نمی‌کند؛ Request این بازه را اعتبارسنجی می‌کند. ثبت نظر عمومی جداگانه هنوز NOT_IMPLEMENTED است. |
| فهرست و تأیید/عدم‌تأیید و پاسخ نظر در مدیریت | PARTIAL | `HotelReviewController` Admin, `AdminHotelReviewIndexRequest`, `UpdateHotelReviewRequest`, Admin Resource | `GET/PATCH /admin/hotels/{hotel}/reviews[/{review}]` | `HotelReview`; Service ندارد | در `docs/API.md` و route docs | تست moderation ندارد | فهرست، boolean تأیید و پاسخ مدیر پیاده است؛ schema وضعیت رد مستقل ندارد. وضعیت جدید بدون نیاز/تأیید ایجاد نشود. |
| ثبت نظر عمومی بدون عضویت | NOT_IMPLEMENTED | `StoreHotelReviewRequest` موجود ولی به route/controller وصل نیست؛ `HotelReview` | Route ندارد | Model دارد؛ Service ندارد | `docs/API.md` route را در فهرست آینده علامت زده؛ صفحهٔ route مستقل پس از پیاده‌سازی ایجاد شود | تست ندارد | نیاز قطعی است: API عمومی بدون احراز هویت/عضویت ایجاد نظر کند، نظر برای انتشار نیازمند تأیید بماند و امتیاز فقط از تأییدشده‌ها باشد. فیلدها و ضداسپم قبل از پیاده‌سازی مشخص شوند. |
| ورود مهمان، رزرو آنلاین و پرداخت | OUT_OF_SCOPE | Model/Controller/Migration دامنه‌ای وجود ندارد | Route ندارد | Model/Service ندارد | در `docs/API.md` بیرون از برنامه ذکر شده | تست ندارد | تصمیم فعلی سایت را نمایش قیمت و تماس می‌داند؛ قابلیت‌ها اضافه نشوند مگر محدوده رسماً عوض شود. |
| شماره تماس/سایت/شبکه اجتماعی/نقشهٔ صفحهٔ هتل | OUT_OF_SCOPE | فیلدهای متناظر در `Hotel`/migration نیستند | Route ندارد | Model/Service ندارد | در `DECISIONS.md` صریحاً لازم نیست | تست ندارد | این فیلدها و نمایش نقشه لازم نیستند؛ اضافه نشوند. ماژول تماس با ما یک نیاز مستقل و NOT_IMPLEMENTED است. |
| Audit Log مدیریتی | OUT_OF_SCOPE | Model/جدول/سرویس ممیزی دامنه‌ای یافت نشد | Route ندارد | Model/Service ندارد | در `DECISIONS.md` صریحاً رد/غیرلازم است | تست ندارد | به عنوان feature یا تغییر schema پیشنهاد/اضافه نشود. |
| بنر | NOT_IMPLEMENTED | فایل دامنه‌ای متناظر در `app/` و migrationها نیست | Route ندارد | Model/Service ندارد | در بخش routeهای آیندهٔ `docs/API.md` آمده | تست ندارد | نوع placement، زمان‌بندی، لینک مقصد، ترتیب و وضعیت انتشار را قبل از طراحی تعیین کنید. |
| لندینگ | NOT_IMPLEMENTED | Model/Controller/Migration نیست | Route ندارد | Model/Service ندارد | در `docs/API.md` آینده | تست ندارد | فیلدها/slug/SEO و قرارداد صفحه مشخص نشده؛ نیازمندی محتوا را تکمیل کنید. |
| مقاله | NOT_IMPLEMENTED | Model/Controller/Migration/Resource ندارد | Route ندارد | Model/Service ندارد | فقط در بخش آیندهٔ `docs/API.md` آمده | تست ندارد | مدیریت محتوا، انتشار و SEO لازم است؛ انتخاب چند هتل و چند لندینگ برای هر مقاله نیز در رابطه و API/Resource ارائه شود. |
| ارتباط مقاله با چند هتل منتخب | NOT_IMPLEMENTED | pivot/Model/Resource رابطه‌ای وجود ندارد | Route ندارد | Model/Service ندارد | نیاز در API.md و DECISIONS.md | تست ندارد | مقاله باید چند هتل را انتخاب و در انتهای مقاله به فرانت‌اند ارائه کند؛ is_hunt جداگانه همان هتل ویژهٔ عمومی است و جای رابطهٔ مقاله را نمی‌گیرد. |
| ارتباط مقاله با چند لندینگ منتخب | NOT_IMPLEMENTED | pivot/Model/Resource رابطه‌ای وجود ندارد | Route ندارد | Model/Service ندارد | نیاز در `docs/API.md` و `DECISIONS.md` ثبت شده؛ route مستقل پس از پیاده‌سازی | تست ندارد | لندینگ‌های انتخابی باید همراه محتوای مقاله در API در دسترس فرانت‌اند باشند تا داخل محتوا نمایش داده شوند. |
| GIF اختصاصی مقاله | UNVERIFIED | Model/Controller/Migration/Request ندارد | Route ندارد | Model/Service ندارد | در `DECISIONS.md` تأییدنشده ثبت شده | تست ندارد | هنوز تأیید محصول نیست؛ تا تصمیم صریح به roadmap الزام‌آور تبدیل نشود و از محدودیت ویدیوی هتل تفکیک بماند. |
| جاذبه‌ها | NOT_IMPLEMENTED | Model/Controller/Migration نیست | Route ندارد | Model/Service ندارد | در `docs/API.md` آینده | تست ندارد | فیلدهای مکانی و رابطه با شهر/هتل، انتشار و جست‌وجوی محلی تعریف شوند. |
| استان‌ها | NOT_IMPLEMENTED | `Province`/migration/Controller ندارد | Route ندارد | Model/Service ندارد | در این گزارش roadmap؛ `docs/API.md` باید آینده را ذکر کند | تست ندارد | مدیریت استان و رابطهٔ شهر با استان طبق نیازمندی؛ هر تغییر schema منوط به تأیید مالک است. |
| FAQ هتل (مادر ثابت و سؤال اختصاصی هتل) | NOT_IMPLEMENTED | Model/Controller/Migration/Resource ندارد | Route ندارد | Model/Service ندارد | مستند فعلی قبلاً ثبت نشده؛ اکنون گزارش شده | تست ندارد | دقیقاً دو نوع داده لازم است: سؤال مادر ثابت و سؤال اختصاصی هر هتل. ترتیب/فعال‌بودن/پاسخ مشخص شود؛ سؤال مادر متغیر، placeholder و template engine نسازید. |
| FAQ پویا، سؤال مادر متغیر، placeholder و Template Engine | OUT_OF_SCOPE | پیاده‌سازی ندارد و موردنیاز نیست | Route ندارد | Model/Service ندارد | در `DECISIONS.md` صریحاً غیرلازم است | تست ندارد | فقط سؤال مادر ثابت و سؤال اختصاصی هر هتل در محدوده‌اند؛ موتور یا متغیرسازی ایجاد نشود. |
| SEO برای محتوا | NOT_IMPLEMENTED | فیلدهای SEO در Model/Migration/Resourceهای محتوا وجود ندارد | Route ندارد | Model/Service ندارد | در `docs/API.md` قبلی فهرست نشده؛ در roadmap جدید آمده | تست ندارد | قرارداد title/description/canonical/robots و خروجی هر نوع محتوا را تعریف کنید. |
| Banner | NOT_IMPLEMENTED | Model/Controller/Migration ندارد | Route ندارد | Model/Service ندارد | بخش آینده در `docs/API.md`؛ نیاز در این گزارش تکمیل می‌شود | تست ندارد | مدیریت banner لازم است؛ placement، ترتیب، بازهٔ نمایش، رسانه و مقصد مشخص شود. |
| استوری تصویری/ویدیویی صفحهٔ اصلی | NOT_IMPLEMENTED | Model/Controller/Migration ندارد | Route ندارد | Model/Service ندارد | مستند فعلی ندارد؛ در roadmap درج می‌شود | تست ندارد | مدیریت استوری صفحهٔ اصلی به‌صورت ماژول مجزا؛ ساختار رسانه، ترتیب و مدت/زمان نمایش مشخص شود. |
| تماس با ما (ماژول مستقل سایت) | NOT_IMPLEMENTED | Model/Controller/Migration ندارد | Route ندارد | Model/Service ندارد | مستند فعلی ندارد؛ در roadmap درج می‌شود | تست ندارد | دریافت/مدیریت پیام تماس با ما لازم است؛ این با نمایش شماره تماس هتل فرق دارد. سیاست نگهداری و مدیریت پیام تعیین شود. |
| آمار بازدید | NOT_IMPLEMENTED | Model/Event/Job/Controller ندارد | Route ندارد | Model/Service ندارد | مستند فعلی ندارد؛ در roadmap درج می‌شود | تست ندارد | تعریف بازدید یکتا/غیریکتا، صفحه/موجودیت، بازهٔ گزارش و privacy لازم است. |
| Autocomplete | NOT_IMPLEMENTED | endpoint یا query اختصاصی مشاهده نشد | Route ندارد | Modelها منبع داده‌اند؛ Service ندارد | مستند route ندارد | تست ندارد | موجودیت‌ها (شهر/هتل/مقاله/جاذبه)، حداقل طول، سقف نتیجه، ترتیب و قواعد انتشار تعریف شوند. |
| API صفحهٔ اصلی | NOT_IMPLEMENTED | Controller/Resource تجمیعی ندارد | Route ندارد | Modelهای لازم برای بخش‌های محتوا هنوز نیست؛ Service ندارد | route مستند ندارد؛ در roadmap/`docs/API.md` افزوده شده | تست ندارد | نیازمندی خروجی تجمیعی بخش‌های صفحهٔ اصلی (بنر/استوری/منتخب‌ها و محتوا) و cache را مشخص کنید. |
| robots.txt | PARTIAL | `public/robots.txt` فایل scaffold موجود است | فایل استاتیک عمومی، route API نیست | Model/Service ندارد | رفتار آن مستند نشده | تست ندارد | فایل موجود است اما بررسی/اثبات نشد که مطابق دامنه و sitemap production است؛ محتوا و انتشار باید بازبینی شود. |
| sitemap خودکار | NOT_IMPLEMENTED | generator/job/route مشاهده نشد | Route ندارد | Model/Service ندارد | در `docs/API.md` فقط در فهرست آینده اشاره شده | تست ندارد | منبع URLهای عمومی، حذف محتوای غیرفعال، فرکانس بازسازی، مسیر XML و cache را تعیین کنید. |
| تک‌زبانه‌بودن | COMPLETE | مدل‌ها و migrationهای دامنه فیلد locale/translation ندارند | route ترجمه ندارد | مدل ترجمه/Service ندارد | `docs/API.md` فارسی است؛ DECISIONS تصمیم تک‌زبانه را ثبت کرده | تست لازم/موجود نیست | schema فعلی تک‌زبانه است؛ فایل‌های ترجمهٔ validation/framework به‌تنهایی محتوای چندزبانه محسوب نمی‌شوند. |
| OpenAPI/Swagger | PARTIAL تا اجرای runtime | `config/l5-swagger.php`, `app/OpenApi/*`, `tests/Feature/SwaggerDocumentationTest.php` | ۹۸ نام route و ۱۴۵ operation در منبع ایستا؛ تطبیق واقعی Route Collection با تست Feature نوشته شده اما اجرا نشده | تست تکمیل‌شده، NOT_RUN | OpenAPI 3.1، Bearer Sanctum، Request/Resourceهای نوع‌دار و pagination دقیق | در محیط PHP پروژه باید generation و Feature Test اجرا شوند؛ JSON تولیدشده قبلی بازتولید شود. تصمیم قبلی منع OpenAPI لغو شده است. |
| فرانت‌اند و داشبورد | OUT_OF_SCOPE | viewهای موجود فقط scaffold؛ UI مدیریتی ساخته نشده | صفحهٔ داشبورد route ندارد | Modelهای backend مستقل‌اند؛ Service ندارد | راهنمای API و route docs برای frontend هست | تست UI ندارد | فرانت‌اند را شخص دیگری می‌سازد و محدودهٔ این مرحله فقط backend/API است؛ UI ساخته نشود. |

## ریسک‌ها و ناسازگاری‌های سراسری

- **بارگذاری فایل:** آسیب‌پذیری انتخاب سقف از پسوند اصلاح شد؛ نوع واقعی/ساختار، تطبیق پسوند و حجم بررسی می‌شوند و نام ذخیره UUID است. تست‌های تصویر و دسترسی/عدم ذخیره موفق‌اند؛ تأیید فایل‌های ویدیویی واقعی باقی است چون fixture/ffmpeg در محیط حاضر نبود.
- **مالکیت دستهٔ گالری:** route ظاهر هتل‌محور دارد اما دیتابیس و queryهای دسته‌بندی سراسری‌اند؛ عملیات یک هتل روی دستهٔ مشترک اثر دارد.
- **مستندات و قرارداد:** `docs/API.md` routeهای عمده را مستند می‌کند، اما خروجی خطای دستی و framework یکسان نیست؛ فهرست دسته‌های گالری نیز برخلاف بیشتر فهرست‌ها صفحه‌بندی نمی‌شود.
- **امنیت استقرار:** Sanctum expiration نامحدود است؛ CORS همهٔ originها را مجاز می‌کند؛ مجوز فقط نقش admin است. ساختار Role/Permission و DB بدون تأیید مالک تغییر نمی‌کنند؛ Audit Log در محدوده نیست.
- **اثبات اجرا:** وجود migration و route اثبات نمی‌کند که DB آماده است یا رفتار endpoint درست کار می‌کند. `.env` محلی نیست و تست دامنه وجود ندارد.

## یافتهٔ ساختار تست

`phpunit.xml` محیط آزمون را روی SQLite `:memory:`, Cache/Session آرایه‌ای و `DATABASE_URL` خالی می‌گذارد. `Tests\TestCase` این شرایط را assert می‌کند، Storage محلی/عمومی را به ریشهٔ موقت یکتا محدود و HTTP بیرونی، ایمیل، اعلان و Queue را fake می‌کند. تست‌های دامنه schema را فقط در حافظه می‌سازند و migration اجرا نمی‌کنند. Phase 04-A خطای `requiredForCreate()` را اصلاح کرد؛ Phase 04-B افزود ۷ تست/۱۳۹ assertion؛ Phase 05 افزود ۸ تست/۹۸ assertion برای کاربران و نشست‌ها. اجرای کامل فعلی روی PHP 8.4.22: ۶۳ تست، ۶۰ موفق، ۰ ناموفق، ۳ skipped و ۸۳۰ assertion. اجرای کامل از فایل خالی و موقت `.env.testing` انجام شد تا warningهای ناشی از نبود `.env` حذف شوند؛ فایل موقت پاک شد و باقی نمانده است. سه تست ویدیویی واقعی MP4/WebM و رد OGG صوتی همچنان skipped هستند. MySQL و PHP 8.3 با این نتیجه تأیید نمی‌شوند.

## وابستگی ماژول‌ها

`City` → `Street` و `Hotel`; `AmenityCategory` → `Amenity` → pivotهای `Hotel`/`Room`; `Hotel` → `Room` → `RoomMealPlan`; `Hotel` → `HotelPolicy`/`HotelReview`/رسانهٔ polymorphic; `GalleryCategory` → `media`. احراز هویت `User` به Sanctum و نقش آن به Spatie متکی است. APIهای عمومی به Resourceهای عمومی و APIهای مدیریت به middleware `auth:sanctum` + `role:admin` متکی‌اند. قیمت‌گذاری و محتوای سایت هنوز وابستگی داده‌ای ندارند چون ماژول‌هایشان ساخته نشده است.

## نقشهٔ راه پیشنهادی بر اساس وابستگی‌های واقعی

1. **تکمیل راستی‌آزمایی Media Upload**: اصلاح نوع/ساختار واقعی، سقف حجم، پسوند و نام امن انجام شد؛ قبل از production سه سناریوی ویدیوی واقعی skipped را با fixtureهای MP4/WebM و OGG صوتی اجرا و نتیجه ثبت کنید. آزمون مرز تصویری ۴ MiB انجام و موفق شد.
2. **راستی‌آزمایی روی PHP 8.3**: Composer و lock با هدف `8.3.0` بازحل شده‌اند و audit/platform blockerی نشان نمی‌دهد؛ روی runtime واقعی PHP 8.3 نصب تمیز، `check-platform-reqs` و کل suite را اجرا کنید. در همین محیط runtime 8.3 موجود نبود.
3. **Gate تأیید مالک برای DB و Role/Permission**: پیش از هر migration/schema change، وضعیت دیتابیس واقعی، backup و migration history را مالک تأیید کند؛ Role & Permission فعلی دست‌نخورده بماند. schema جدید تنها پس از تأیید صریح ایجاد شود.
4. **تثبیت قرارداد موجود و معماری**: برای routeهای فعلی صفحهٔ مستقل Markdown موجود است؛ نگهداری مستند هر route جدید را هم در روند توسعه الزامی کنید. قالب خطا/صفحه‌بندی/CORS/token expiration و الزام Service Layer را پیش از گسترش تثبیت کنید. Database Queue هنوز default فعال نیست.
5. **تکمیل هستهٔ اتاق و هویت هتل**: افزودن تعداد و نوع تخت به مشخصات مدیریت/نمایش اتاق؛ بررسی معنای `is_hunt` در برابر «ویژه» بدون فیلد موازی. فیلتر خیابان/منطقه/تخت و اطلاعات مستقیم تماس/وب/شبکه/نقشهٔ هتل ساخته نشوند.
6. **قیمت‌گذاری**: ابتدا مدل و API قیمت تقویمی؛ سپس قیمت پایه صرفاً نمایشی و قیمت کودک/نفر اضافه برای مدیریت/نمایش. نرخ روزانه نباید با base price جایگزین شود و قیمت نفرات نباید در محاسبه براساس شمار افراد دخالت کند. بازهٔ قیمت بعد از نرخ روزانه قابل تکمیل است.
7. **نظرات عمومی**: API ثبت نظر بدون عضویت، اعتبارسنجی/ضداسپم و وضعیت تأیید؛ این مرحله به احراز هویت مهمان وابسته نشود. خروجی عمومی و میانگین فقط از تأییدشده‌ها بماند.
8. **دادهٔ پایهٔ منطقه/نوع**: مدل و مدیریت استان‌ها و انواع هتل، با ارتباط شهر-استان و فهرست نوع‌ها طبق تصمیم مالک DB؛ فیلتر منطقه/خیابان/تخت موردنیاز نیست.
9. **FAQ**: دو نوع مادر ثابت و سؤال اختصاصی هر هتل؛ بدون placeholder، دادهٔ مادر متغیر یا template engine.
10. **محتوا و ارتباطات**: مدیریت لندینگ، مقاله، جاذبه و SEO؛ برای مقاله چند هتل و چند لندینگ و خروجی‌های جایگاه/محتوای موردنیاز فرانت‌اند.
11. **صفحهٔ اصلی و ارتباط با مخاطب**: banner، استوری تصویری/ویدیویی صفحهٔ اصلی، API تجمیعی صفحهٔ اصلی، تماس با ما، آمار بازدید و Autocomplete.
12. **خزیدن موتورهای جست‌وجو**: Sitemap خودکار و نهایی‌کردن `robots.txt` پس از مشخص‌شدن URLهای عمومی و وضعیت انتشار.
13. **تأیید کیفیت و rollout**: پس از مجوز اجرا، تست دامنه/API/security/upload، سپس اجرای migration فقط روی DB تأییدشده و اتصال فرانت‌اند مستقل از روی Markdown.
