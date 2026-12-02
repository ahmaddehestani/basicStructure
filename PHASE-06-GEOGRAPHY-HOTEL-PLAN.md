# طرح Phase 06 — جغرافیا و دادهٔ پایهٔ هتل

## وضعیت و محدودهٔ این گزارش

این فایل فقط طرح اجرایی Phase 06 است. در این مرحله هیچ Model، Controller، Route، Migration، تنظیمات، پکیج، تست یا دیتابیسی تغییر نکرده و هیچ تستی اجرا نشده است. منبع وضعیت قبلی، گزارش پذیرفته‌شدهٔ Phase 05 با ۶۳ تست، ۶۰ موفق، صفر ناموفق، ۳ skipped و ۸۳۰ assertion است؛ اعداد تکرار نشده‌اند.

مخزن در `basicStructure` است. working tree از مراحل قبلی تغییرات commit‌نشده دارد؛ آن تغییرات حفظ می‌شوند. `.env` و `.env.testing` در workspace موجود نیستند، دیتابیس MySQL با هویت آزمایشی تأییدشده در دسترس نیست و هیچ دادهٔ واقعی شهر/هتل از دیتابیس قابل مشاهده نبود. بنابراین هر backfill باید پس از تهیهٔ نگاشت مالک داده طراحی شود. PHP هدف 8.3 و Laravel 13 حفظ می‌شوند؛ runtimeهای مرحلهٔ قبلی PHP 8.4.22 بوده و PHP 8.3 واقعی تأییدنشده است.

## ۱. قابلیت‌های موجود که حفظ می‌شوند

- `City` و `Street`، CRUD مدیریتی موجود، فهرست عمومی شهر، فهرست خیابان‌های همان شهر، جست‌وجوی `q` و صفحه‌بندی.
- `Hotel`، CRUD مدیریتی موجود، جست‌وجو در name/description، فیلترهای فعلی شهر، `is_hunt`، وعده و فیلترهای مدیریتی وضعیت.
- قید شهر/خیابان هتل: `street_id` اختیاری است و کلید خارجی مرکب مانع انتخاب خیابان متعلق به شهر دیگر می‌شود. Controller هم حذف شهر/خیابان در حال استفاده را با `409` رد می‌کند.
- `is_active` و `is_published` و شرط نمایش عمومی هر دو؛ Resource عمومی فعلی آن‌ها را افشا نمی‌کند.
- رابطه‌های amenities، اتاق‌ها و ظرفیت، plan وعده، رسانه، policy و review. ساختارهای Amenities و HotelPolicy فعلی برای این مرحله کافی هستند و سیستم موازی لازم نیست.
- `Hotel::approvedReviews()` و میانگین امتیاز از تأییدشده‌ها؛ فیلترهای موجود بازنویسی نمی‌شوند.
- Media Library/جدول `media` و اعتبارسنجی محتوای فایل `ValidMediaUpload`. گالری فعلی دست‌نخورده می‌ماند و هر قابلیت تصویر شاخص/ویدیوی معرفی باید از همان Media Library استفاده کند.
- Auth و middleware موجود: routeهای مدیریت با `auth:sanctum` و `role:admin`.
- الگوی Laravel API Resource، Form Request، `ApiBaseController`، خطاهای JSON Phase 04-B و رفتار partial update Phase 04-A.

## ۲. قابلیت‌های ناقص/پیاده‌نشده

| قابلیت | وضعیت واقعی سورس |
|---|---|
| استان | Model، جدول، رابطه و Route وجود ندارد؛ NOT_IMPLEMENTED. |
| نوع هتل | Model، جدول، رابطه و Route وجود ندارد؛ NOT_IMPLEMENTED. |
| شهر | CRUD و public list موجود است؛ استان، شرح کوتاه/کامل، تصویر شاخص، پرچم‌های صفحهٔ اصلی/وبلاگ و اولویت نمایش وجود ندارد؛ PARTIAL. |
| هویت هتل | فقط `name`, `slug`, `description` و ارتباط شهر/خیابان وجود دارد؛ نوع، تعداد ستاره، نام کامل، آدرس کامل و مشخصات ساختمان/اقامت/قیمت وجود ندارد؛ PARTIAL. |
| تصویر شاخص هتل/شهر | ستون یا collection معنایی جدا وجود ندارد. Hotel Media Library دارد؛ City هنوز `HasMedia` ندارد. قابلیت به شکل مستقل پیاده نشده است. |
| ویدیوی معرفی هتل | بارگذاری ویدیوی گالری در endpoint رسانهٔ هتل ممکن است؛ فیلد/collection و خروجی جداگانهٔ معرفی هتل وجود ندارد؛ PARTIAL. سه تست container واقعی قبلی هنوز skipped هستند. |
| خیابان | CRUD، جست‌وجو، فهرست شهر، محدودیت تعلق به شهر و conflict هنگام حذف موجود است؛ برای Phase 06 تغییری لازم نیست. |
| امکانات و قوانین | امکانات دسته‌بندی‌شده و policy عمومی `title/body/sort_order` موجود است؛ برای دسته‌بندی قوانین خاص اقامت، ساختار عمومی policy قابل استفاده است. |
| جست‌وجوی توسعه‌یافته | فیلتر عمومی موجود فقط `city_id`, `is_hunt`, `meal_plan` و `q` است. فیلتر استان/نوع/ستاره/امکانات هنوز پیاده نشده؛ توسعهٔ جامع طبق roadmap Phase 20 است. |

## ۳. فهرست دقیق فیلدهای فعلی هتل و مقایسه با نیازمندی

### Schema و Model فعلی `hotels`

| فیلد فعلی | وضعیت در migration/Model | نیازمندی مرتبط |
|---|---|---|
| `id` | کلید اصلی bigint | حفظ شود. |
| `city_id` | اجباری، FK به `cities` با `RESTRICT`؛ در Model fillable | حفظ شود؛ استان از رابطهٔ شهر به دست می‌آید. |
| `street_id` | nullable، FK مرکب `(city_id, street_id)` به خیابان همان شهر و `RESTRICT` | حفظ شود؛ فیلتر عمومی خیابان/منطقه خارج از نیاز است. |
| `name` | اجباری در Request، string حداکثر ۱۸۰؛ unique نیست | حفظ به عنوان نام کوتاه/نام نمایشی پیشنهادی؛ معنای نام کوتاه باید مالک تأیید کند. |
| `slug` | اجباری، string حداکثر ۲۰۰ و unique سراسری | حفظ؛ قید unique یا دامنهٔ یکتایی تغییر نکند. |
| `description` | nullable، `mediumText`، Request حداکثر ۲۰۰۰۰؛ در خروجی عمومی و مدیریتی فعلی حاضر است | حفظ به عنوان توضیح کامل پیشنهادی؛ افزودن `short_description` جداگانه. |
| `is_hunt` | boolean، default false، در Admin Resource و فیلتر عمومی مصرف می‌شود؛ در Public Resource نمایش داده نمی‌شود | بدون تأیید هم‌معنایی با «هتل ویژه» تغییر یا تکرار نشود. |
| `is_active` | boolean، default false، index مشترک با انتشار | حفظ؛ فقط مدیریت. |
| `is_published` | boolean، default false، index مشترک با فعال بودن | حفظ؛ فقط مدیریت. |
| `created_at`, `updated_at` | timestamps | حفظ. |

`average_rating` ستون نیست؛ accessor/aggregate از reviewهای تأییدشده است. `amenities`, `rooms`, `galleryMedia`, `policies`, `reviews` رابطه‌اند، نه ستون‌های Hotel. تعداد کل اتاق هتل در حال حاضر ذخیره نمی‌شود و نباید با `rooms()->count()` یکی فرض شود.

### فیلدهای لازم که اکنون نداریم

- هویت: نام کامل، شناسهٔ نوع هتل، تعداد ستاره.
- مکان: آدرس کامل؛ province از City رابطه می‌گیرد و نباید در Hotel هم ذخیره شود.
- ساختمان: سال ساخت، سال بازسازی، تعداد طبقات، تعداد کل اتاق هتل.
- اقامت: ساعت ورود و خروج، ردهٔ قیمتی نمایشی.
- محتوا: توضیح کوتاه، تصویر شاخص، ویدیوی معرفی.
- ترتیب: اولویت نمایش هتل.

هیچ‌یک از این داده‌ها در schema فعلی به شکل ستون هتل وجود ندارد. ویژگی‌های فعال/منتشرشده و `is_hunt` موجودند و جایگزین/هم‌معنی جدیدی بدون تصمیم مالک ایجاد نمی‌شود.

## ۴. طرح پیشنهادی موجودیت‌ها و رابطه‌ها

```text
Province 1 ─── * City 1 ─── * Street
                    │
                    └── * Hotel * ─── 1 HotelType
                              │
                              ├── * Room ─── * RoomMealPlan
                              ├── * HotelPolicy
                              ├── * HotelReview
                              ├── * Amenity (pivot موجود)
                              └── * Media (Spatie morph موجود)

City ─── * Media (Spatie morph موجود، برای تصویر شاخص)
```

- `Province` یک‌به‌چند `City`؛ `City` یک‌به‌چند `Hotel` و `Street`.
- `Hotel` به `HotelType` تعلق دارد.
- استان هتل فقط از `hotel.city.province` خوانده شود؛ `province_id` در جدول hotels ذخیره نشود تا امکان ناسازگاری استان و شهر ایجاد نشود.
- رابطه‌های فعلی اتاق، وعده، امکانات، گالری، قانون و نظر حفظ شوند.
- `City` برای تصویر شاخص از Media Library موجود پشتیبانی بگیرد؛ جدول media از قبل polymorphic و دارای `model_type/model_id` است.

### پیشنهاد ستون‌ها (نیازمند تأیید)

- `provinces`: `id`, `name`, `slug`, timestamps؛ `slug` unique. جدول Country ساخته نشود.
- `cities`: افزودن `province_id`، `short_description`, `description`, `is_featured_homepage`, `is_featured_blog`, `sort_order`. `name` و `slug` فعلی حفظ شوند. تصویر شاخص از `media` باشد، نه ستون path.
- `hotel_types`: `id`, `name`, `slug`, timestamps؛ `slug` unique. نوع‌ها در دیتابیس قابل مدیریت باشند؛ نمونه‌هایی مثل hotel و hotel-apartment در سورس hardcode نشوند. وضعیت active یا اولویت نوع فعلاً نیازمندی قطعی نیست.
- `hotels`: افزودن `hotel_type_id`, `full_name`, `star_rating`, `address`, `year_built`, `year_renovated`, `floor_count`, `total_rooms`, `check_in_time`, `check_out_time`, `price_category`, `short_description`, `sort_order`. `name`, `description` فعلی تغییر نام/حذف نشوند. شهر، خیابان و استان تکراری ذخیره نشوند.
- تصویر اصلی هتل و ویدیوی معرفی در collectionهای نام‌دار Media Library؛ فیلد URL/path یا جدول media موازی ساخته نشود.

برای حفظ دادهٔ قبلی، FKهای `cities.province_id` و `hotels.hotel_type_id` در migration افزودنی ابتدا nullable باشند. پس از تهیهٔ نگاشت واقعی و تکمیل backfill، اجباری‌کردن FKها در migration جداگانه و با تأیید مالک بررسی شود. هیچ استان/نوع پیش‌فرضی به صورت ساختگی برای داده‌های قبلی ثبت نشود.

## ۵. جدول تحلیل تغییر schema

| Entity | Existing Structure | Required Change | Reason | Existing Data Impact | Risk |
|---|---|---|---|---|---|
| Province | وجود ندارد | جدول جدید با نام/slug و unique slug | مدیریت استان و اتصال شهر | رکورد موجود برای backfill ندارد؛ فهرست/slug رسمی باید مالک فراهم کند | متوسط؛ حذف/slug باید پایدار باشد. |
| City | جدول `cities(id,name,slug,timestamps)`؛ slug یکتا | افزودن FK nullable `province_id`, دو شرح، دو boolean نمایش و `sort_order`; image از media | نیازمندی شهر | شهرهای موجود province ندارند؛ نام/slug فعلی حفظ می‌شوند. تصویر برای داده‌های قبل null است | زیاد تا زمان دریافت mapping؛ اجباری‌کردن زودهنگام می‌تواند update/public output و migration را بشکند. |
| Street | `city_id`, `name`, FK و uniqueهای فعلی | هیچ تغییر پیشنهادی | نیازمندی‌ها کامل و خارج از فیلترهاست | بدون تغییر | کم؛ فقط حفظ FK و 409 حذف. |
| HotelType | وجود ندارد | جدول جدید id/name/slug و unique slug | نوع‌ها توسط مدیریت تعریف شوند | هتل‌های فعلی نوع ندارند؛ mapping باید مشخص شود | زیاد؛ حذف نوع در حال استفاده و الزام روی رکوردهای قدیمی. |
| Hotel | ستون‌های فهرست‌شده در بخش ۳ | FK nullable نوع، فیلدهای مشخصات/ساختمان/اقامت/نمایش؛ استان از City | کارت و جزئیات هتل کامل‌تر | همهٔ رکوردها برای فیلدهای جدید مقدار ندارند؛ nullable تا backfill. `name`, slug و statuses دست‌نخورده | زیاد؛ تغییر contract، مقادیر نامشخص و data backfill. |
| Media | Spatie `media` با morph، collection، mime, size, order, JSON؛ FK دستهٔ گالری nullable | جدول جدید لازم نیست؛ relation/collection معنایی برای شهر و media شاخص/ویدیو | ذخیرهٔ امن با سیستم موجود | فایل قبلی حذف نمی‌شود؛ رسانه‌های قبلی ممکن است ویدیوی متعدد یا نقش مبهم داشته باشند | متوسط/زیاد؛ نباید cover/video اشتباهاً به گالری عمومی وارد شوند. |
| Amenities / policies / reviews | Model/table/Resourceهای موجود و رابطه‌های Hotel | schema جدید لازم نیست | دسته‌ها، اتصال و policyهای عنوان/متن کافی‌اند | داده حفظ می‌شود | کم؛ فقط eager load و Resource درست. |
| Hotel ↔ Province | province از city قابل محاسبه است | عمداً `hotels.province_id` اضافه نشود | جلوگیری از duplicate و ناسازگاری | دادهٔ جداگانه ندارد | کم؛ eager-load `city.province` لازم است. |

### Migrationهای پیشنهادی پس از تأیید

1. Migration تازه برای `provinces`؛ unique روی `slug`.
2. Migration افزودنی `cities`: `province_id` nullable + FK `RESTRICT`; ستون‌های محتوایی/نمایش/ترتیب؛ index candidate روی `(province_id, name)` و در صورت نیاز `(is_featured_homepage, sort_order)` و `(is_featured_blog, sort_order)`.
3. Migration تازه برای `hotel_types`؛ unique slug.
4. Migration افزودنی `hotels`: `hotel_type_id` nullable + FK `RESTRICT` و ستون‌های مشخصات جدید. Indexهای candidate روی `hotel_type_id`, `star_rating` و `(is_active,is_published,sort_order,name)`؛ قبل از ایجاد، queryهای نهایی و index موجود `(is_active,is_published)` بررسی شوند تا indexهای تکراری ساخته نشوند.
5. بعد از backfill و گزارش nullهای باقی‌مانده، در صورت تأیید مالک migration جداگانهٔ `province_id` و `hotel_type_id` را non-null کند.

Slugهای موجود شهر و هتل global unique باقی می‌مانند. روی نام شهر/نوع uniqueness جدید تحمیل نشود تا تا زمان تحلیل دادهٔ موجود، duplicateهای فعلی خطر migration نسازند. Indexهای contains search (`LIKE '%q%'`) با B-tree حل نمی‌شوند؛ Fulltext/search optimization در Phase 20 جداگانه بررسی شود. Charset باید تنظیم فعلی `utf8mb4` را حفظ کند.

## ۶. حفظ و Backfill اطلاعات قبلی

1. قبل از migration، schema واقعی و شمار رکوردهای شهر/هتل در دیتابیس آزمایشی اختصاصی/تأییدشده بررسی شود؛ اکنون دسترسی به آن تأیید نشده است.
2. مالک فهرست استان‌ها و نگاشت قطعی هر شهر به استان را تحویل دهد. تطبیق بر اساس حدس نام، slug یا رشتهٔ آدرس مجاز نیست.
3. مالک برای هر هتل موجود نوع را تعیین کند؛ تا آن زمان FK nullable می‌ماند و پاسخ relation می‌تواند `null` باشد.
4. ابتدا Migration افزودنی nullable و سپس backfill کنترل‌شده اجرا شود؛ رکوردهای فعلی حذف/بازنویسی نشوند. counts قبل/بعد و orphan/nullها بررسی شوند.
5. پس از تکمیل mapping، اجباری‌کردن FKها جداگانه بررسی و فقط با تأیید مالک انجام شود. اگر دادهٔ legacy قابل تعیین نیست، constraint اجباری نشود.
6. تصاویر/ویدیوهای قدیمی به عنوان تصویر شاخص یا ویدیوی معرفی خودکار انتخاب نشوند. انتخاب رسانهٔ اصلی و cardinality باید توسط مدیر/مالک روشن شود.
7. همهٔ Migrationها فقط روی دیتابیس خالی اختصاصی و پس از تأیید schema اجرا شوند؛ Migration موجود و DB اصلی در این مرحله دست‌نخورده‌اند.

## ۷. Routeهای پیشنهادی

Baseline ثبت‌شده در Phase 05 و routeهای موجود `routes/api/v1.php`: **۷۶ route زیر `/api/v1`**؛ ۸ route عمومی/سلامت و ۶۸ route با prefix متنی `/admin` که login عمومی و ۶۷ مسیر دیگر تحت middleware مدیریت هستند. هر ۷۶ مورد در آن مرحله صفحهٔ مستقل Markdown داشته‌اند. Routeهای استان و نوع هتل در سورس فعلی نیستند. اضافه‌کردن ۱۳ endpoint اصلی جدول زیر، شمار را به ۸۹ می‌رساند؛ در صورت تصویب ۶ عملیات upload/delete رسانه، شمار پیشنهادی ۹۵ خواهد بود. این شمارش تخمین از route:list پذیرفته‌شدهٔ Phase 05 است؛ در مرحلهٔ اجرایی دوباره با `artisan route:list` تطبیق داده شود.

### Routeهای عمومی جدید

| Method | Endpoint | رفتار |
|---|---|---|
| `GET` | `/api/v1/provinces` | فهرست صفحه‌بندی‌شده، جست‌وجوی نام با `q`. بدون احراز هویت. |
| `GET` | `/api/v1/provinces/{province:slug}/cities` | شهرهای همان استان، `q`, `page`, `per_page`. بدون احراز هویت. |
| `GET` | `/api/v1/hotel-types` | فهرست نوع‌ها برای فیلتر/نمایش؛ `q`, `page`, `per_page`. بدون احراز هویت. |

### Routeهای مدیریتی جدید

همگی در گروه موجود `/api/v1/admin`, با `auth:sanctum` و `role:admin`:

| Method | Endpoint | رفتار |
|---|---|---|
| `GET/POST` | `/api/v1/admin/provinces` | فهرست/ایجاد استان |
| `GET` | `/api/v1/admin/provinces/{province}` | جزئیات |
| `PUT/PATCH` | `/api/v1/admin/provinces/{province}` | ویرایش جزئی مطابق apiResource پروژه |
| `DELETE` | `/api/v1/admin/provinces/{province}` | حذف فقط وقتی شهر وابسته ندارد؛ در غیر این صورت 409 |
| `GET/POST` | `/api/v1/admin/hotel-types` | فهرست/ایجاد نوع |
| `GET` | `/api/v1/admin/hotel-types/{hotelType}` | جزئیات |
| `PUT/PATCH` | `/api/v1/admin/hotel-types/{hotelType}` | ویرایش جزئی |
| `DELETE` | `/api/v1/admin/hotel-types/{hotelType}` | حذف فقط وقتی هتل وابسته ندارد؛ در غیر این صورت 409 |

### Routeهای فعلی که تکمیل می‌شوند، نه route موازی

- `GET /api/v1/cities`: `CityResource` عمومی همراه province (و فیلدهای عمومی مصوب)؛ جست‌وجوی نام فعلی حفظ شود.
- `/api/v1/admin/cities` و `{city}`: province، محتوا، feature flags و sort order با Admin City Resource/Request.
- `GET/POST /api/v1/admin/hotels`, `GET/PUT/PATCH /api/v1/admin/hotels/{hotel}`: type و master fields در Request/Resourceهای موجود تکمیل شوند.
- `GET /api/v1/hotels` و `/hotels/{hotel:slug}`: Resource عمومی با اطلاعات کارت/جزئیات جدید و فیلترهای فعلی حفظ شوند؛ path/name route جدید نسازید.

### Routeهای لازم رسانه (پیشنهاد طراحی، نیازمند تأیید قرارداد)

`HotelRequest` فعلی JSON است و endpoint گالری موجود برای upload به `gallery_category_id` نیاز دارد؛ بنابراین مستقیماً تصویر شاخص شهر/هتل یا ویدیوی معرفی را تعیین نمی‌کند. برای reuse امن Media Library بدون مخلوط‌کردن با گالری، پیشنهاد:

- `POST/DELETE /api/v1/admin/cities/{city}/featured-image`
- `POST/DELETE /api/v1/admin/hotels/{hotel}/featured-image`
- `POST/DELETE /api/v1/admin/hotels/{hotel}/video`

بارگذاری با Form Request و `ValidMediaUpload`؛ تصویر فقط JPG/JPEG/PNG/WebP حداکثر ۴ MiB و ویدیو فقط MP4/WebM/OGG ویدیویی حداکثر ۲۰ MiB. برای مجموعهٔ تصویری/ویدیویی تک‌عضوی، جایگزینی فایل قبلی باید روشن باشد. این collectionها در همان جدول Spatie ثبت شوند و از relation گالری عمومی جدا بمانند. اگر این سه endpoint (۶ روش) پذیرفته شوند، باید route docs مستقل داشته باشند. مسیر نهایی و سیاست جایگزینی از تصمیم‌های باز هستند.

## ۸. Modelها و روابط پیشنهادی

- `Province`: fillable name/slug؛ `cities(): HasMany`.
- `City`: `province(): BelongsTo`, رابطه‌های streets/hotels فعلی حفظ شوند؛ برای Media Library تصویر شاخص `HasMedia`/`InteractsWithMedia` به همین مدل افزوده شود.
- `HotelType`: رابطهٔ `hotels(): HasMany`.
- `Hotel`: `hotelType(): BelongsTo`؛ رابطهٔ `city`, `street`, amenities, rooms, gallery, policies, reviews موجود باقی بماند. استان از eager loaded city/province به دست آید.
- City و Hotel رسانه را در collectionهای نمایشی نام‌دار روی جدول Spatie موجود نگه دارند. Media polymorphic FK جدید نمی‌خواهد.

## ۹. Controller، Request و Resource

### Controllers و Requests

- Controller عمومی تازه برای province index/cities-by-province و hotel type index.
- Admin Province و HotelType Controller از `ApiBaseController` و الگوی `Route::apiResource` استفاده کنند.
- `CityController` و Admin City Controller فعلی توسعه داده شوند؛ `StreetController` بازنویسی/تغییر نکند.
- Admin/Public Hotel Controller فعلی تکمیل شود. Queryها فقط نام ستون ثابت و فیلترهای Form Request validated را مصرف کنند؛ sort/include/column خام از client پذیرفته نشود.
- Form Requestهای Province، HotelType و City/Hotel موجود تکمیل شوند. `requiredForCreate()` و PATCH partial حفظ شوند.
- به‌روزرسانی رسانه از upload Request موجود/قانون `ValidMediaUpload` استفاده کند؛ اعتبارسنجی تصویر-فقط و ویدیو-فقط باید از یک validator امن مشترک مشتق شود، نه از MIME client یا سیستم ذخیره‌سازی جدید.

### Resources

- `ProvinceResource`, `HotelTypeResource` برای خروجی سادهٔ عمومی/مدیریتی در صورت یکسان‌بودن schema قابل استفادهٔ مشترک.
- `CityResource` عمومی فعلی حفظ شود و فقط دادهٔ عمومی لازم، با nested `ProvinceResource::make($this->whenLoaded('province'))` اضافه گردد.
- `AdminCityResource` برای description، feature flags و sort order؛ فیلد مدیریتی به `CityResource` عمومی نشت نکند.
- `AdminHotelResource` برای فیلدهای مدیریتی/ویرایش و رابطهٔ `hotel_type`/city.
- `HotelResource` عمومی برای جزئیات، با `whenLoaded` و Resourceهای nested استان/نوع/شهر/خیابان/رسانه.
- برای رسانهٔ شاخص یک `MediaResource` محدود به `id`, `name`, `mime_type`, `url` مناسب‌تر از استفادهٔ صوری از `GalleryMediaResource` است؛ `GalleryMediaResource` مخصوص category گالری بماند.

## ۱۰. Public Hotel API و فهرست کارت

### Public detail

برای هتل فعال و منتشرشده، Resource عمومی می‌تواند شامل شناسه، نام کوتاه/کامل، slug، نوع، ستاره، استان (از City)، شهر، خیابان nullable، آدرس، اطلاعات ساختمان و ورود/خروج، price category، توضیح کوتاه/کامل، تصویر شاخص، ویدیوی معرفی، امکانات، اتاق/planها، policy، میانگین و تعداد نظر تأییدشده باشد. `is_active` و `is_published` داخلی بمانند. `is_hunt` تا تأیید معنایی با «ویژه» همچنان در response عمومی افشا نشود. قوانین کودکان/زوجین/foreign/pets/smoking می‌توانند با همان `HotelPolicy(title,body,sort_order)` مدیریت شوند؛ نوع قانون structured/filterable فعلاً خواسته نشده است.

### Hotel list

برای کارت: id/name/slug، نام شهر/استان، نوع، ستاره، تصویر شاخص، average rating، count نظر تأییدشده و در صورت تأیید معنایی، نشان ویژه. `HotelResource` فعلی برای index هم استفاده می‌شود و در حال حاضر `description` کامل را برمی‌گرداند؛ این فیلد بخشی از قرارداد v1 فعلی است. پیشنهاد سازگار: کلیدها حذف/rename نشوند، `short_description` برای کارت افزوده و فقط `city.province`, `hotelType`, media شاخص و aggregate لازم eager-load شود؛ اتاق‌ها و کل گالری در list بارگذاری نشوند. حذف `description` کامل برای سبک‌شدن response قراردادشکن است و باید به نسخه/endpoint جدید موکول یا با مالک هماهنگ شود.

برای تعداد نظرها از relation تأییدشدهٔ موجود `approvedReviews` استفاده شود (`withCount`) و برای میانگین همان relation (`withAvg`). ترتیب فعلی نام هتل حفظ شود تا زمانی که `sort_order` تأیید شود. پیشنهاد `sort_order ASC, name ASC` برای نمایش، با پیش‌فرض صفر برای داده‌های موجود، در صورت تأیید اولویت؛ ties ترتیب نام فعلی را نگه می‌دارند.

## ۱۱. Street، Amenities و Policies

- Routeهای شهر/خیابان فعلی و unique/FKهای آن حفظ شوند. خیابان برای نمایش نشانی است، نه فیلتر هتل. نقشه/مختصات/route خارجی اضافه نشود.
- Amenity category و pivotهای hotel/room دست‌نخورده بمانند.
- `HotelPolicy.title/body/sort_order` برای قوانین کودکان، پذیرش زوجین/مسافر خارجی، حیوانات خانگی، دخانیات و موارد اختصاصی کفایت می‌کند. تا وقتی نوع دادهٔ ساختاری یا فیلتر قانون لازم نشده، enum، دستهٔ اجباری یا جدول قانون دوم نسازید.

## ۱۲. فیلدهای پیشنهادی و اعتبارسنجی (نیازمند تأیید مالک)

| داده | قاعدهٔ پیشنهادی اولیه | ابهام/نیاز به تصمیم |
|---|---|---|
| Province/Type name و slug | name الزامی؛ slug الزامی و unique، مطابق Request شهر فعلی (slug خود رکورد در PATCH قابل قبول) | سقف طول می‌تواند مطابق شهر ۱۵۰/۱۸۰ باشد؛ تصمیم بگیرید slug را دستی وارد می‌کنند یا generator بعداً لازم است. |
| City province | POST جدید required/existing؛ PATCH اگر ارائه شد existing؛ street/hotel mismatch در سطح city/province کنترل شود | nullable بودن رکورد legacy تا backfill. |
| City short/full descriptions | هر دو nullable در legacy؛ text/string validation با سقف مشخص | سقف کاراکتر و required بودن را مالک تعیین کند؛ نام پیشنهادی `short_description` و `description`. |
| City homepage/blog flags | دو boolean مستقل؛ `sort_order` عدد صحیح غیرمنفی | آیا sort_order مشترک بین دو لیست است یا هر لیست ترتیب جدا می‌خواهد؟ |
| Hotel name | `name` فعلی حفظ و نام کوتاه تلقی شود؛ `full_name` فیلد تازه | full_name برای ایجاد الزامی است؟ حداکثر طول و نمایش عمومی؟ |
| Hotel type | id معتبر؛ POST جدید الزامی، PATCH قابل ارسال و nullable فقط برای رکورد قدیمی تا backfill | نام/slugها و نوع‌های اولیه؛ نوع‌ها active/inactive هم نیاز دارند؟ |
| Star rating | nullable integer؛ پیشنهاد ۱..۵ | آیا ۰/بدون‌ستاره یا نوع‌هایی مثل hotel-apartment هم محدودهٔ دیگری دارند؟ |
| Address | nullable string؛ فقط نمایش؛ حداکثر طول مشخص | آیا خطوط چندگانه/کدپستی بخشی از نشانی است؟ کدپستی در نیاز فعلی نیامده. |
| سال‌ها | `year_built`/`year_renovated` nullable؛ سال چهاررقمی، حداکثر سال جاری؛ renovation ≥ build year اگر هر دو هستند | تقویم شمسی یا میلادی؟ دیتابیس باید کدام را نگه دارد؟ |
| تعداد طبقات/کل اتاق‌ها | nullable unsigned integer؛ در صورت ورود حداقل ۱؛ مستقل از شمار Room rows | حداکثر عملی/SQL type و پذیرش صفر تعیین شود. |
| زمان ورود/خروج | nullable `TIME`؛ API `HH:mm` و Rule `date_format:H:i` | آیا timezone محلی ایران قطعی است؟ ساعت 24 یا 00:00 مجاز است؟ |
| price category | nullable string با کدهای ثابت `economy`, `mid_range`, `luxury` و اعتبارسنجی allow-list در Request؛ فیلتر عمومی ساخته نشود | فارسی/label ارائه‌شده به فرانت‌اند، نام‌های دقیق و امکان افزودن سطح چهارم را تأیید کنید. |
| image/video media | استفاده از Secure Media Rule؛ تصویر فقط image و ویدیو فقط video؛ cardinality یک مورد و replace رفتار | سقف‌های Phase01 حفظ شوند؛ آیا تصویر شاخص و ویدیوی معرفی دقیقاً تک‌فایل هستند؟ |
| hotel sort order | nullable تا migration/backfill یا default صفر؛ integer غیرمنفی با ترتیب کوچک‌تر=اول | آیا تمام فهرست عمومی از اولویت تبعیت کند یا فقط جایگاه‌های ویژه؟ |
| `is_hunt` | بدون تغییر/فیلد تکراری | آیا دقیقاً معادل «هتل ویژه/featured» است و آیا در Public Resource نمایش داده شود؟ |

برای slug uniqueness مطابق schema فعلی سراسری بماند؛ unique براساس province/type جدید بدون تحلیل collision داده ایجاد نشود. Requestها فیلد ناشناختهٔ Mass Assignment را وارد `validated()` نکنند. PUT/PATCH همان partial-update فعلی باقی بماند.

## ۱۳. Query، eager loading و N+1

- index هتل: شرط فعال/منتشرشده، `with(['city.province','hotelType'])`, بارگذاری Media شاخص، `withAvg(approvedReviews, rating)` و `withCount(approvedReviews)`؛ هیچ اتاق/gallery/policy کامل در index eager-load نشود.
- show هتل: city/province، نوع، street، امکانات/دسته، rooms/amenities/mealPlans، gallery، policy و summary media در queryهای eager-load؛ از lazy-load داخل Resource جلوگیری شود.
- City list: province و فقط Media شاخص در صورت نیاز eager-load شود؛ متن طولانی و media collection کامل بارگیری نشود.
- sort/query فیلد ثابت در سورس باشد. Query Builder فعال‌سازی نشده/مصرف کنترل‌نشده نداشته؛ ورودی raw ستون/SQL نپذیرد.
- آزمون `preventLazyLoading` یا شمارش query در تست Feature متناسب اضافه شود تا N+1 جدید دیده شود.

## ۱۴. تفکیک route مستندات

13 route domain جدید اصلی (CRUD پنج‌تایی Province، CRUD پنج‌تایی HotelType، سه GET عمومی) باید هرکدام صفحهٔ Markdown مستقل بگیرند. اگر ۶ روش پیشنهادی رسانه تصویب شود، برای هر URI جدید صفحهٔ مستقل لازم است. مستندهای فعلی که باید به‌روزرسانی شوند:

- عمومی: `api-v1-cities-index.md`, `api-v1-hotels-index.md`, `api-v1-hotels-show.md`.
- مدیریت: پنج route شهر (`index/store/show/update/destroy`) و چهار route فعلی هتل (`index/store/show/update`).
- Upload: route docs موجود گالری فقط اگر قراردادش به‌طور واقعی تغییر کند؛ در پیشنهاد فعلی جدا و محفوظ می‌ماند.
- فهرست مرکزی `docs/routes/README.md`, `docs/API.md`, `docs/API-CONVENTIONS.md`.

هر نمونه باید مطابق Resource و pagination واقعی باشد؛ مدیریت/عمومی جدا بمانند. Swagger/OpenAPI/Postman اضافه نشوند. تعداد routeهای جدید پس از تصمیم endpointهای رسانه مشخص می‌شود: ۱۳ route اصلی و در صورت تصویب upload/delete جداگانه ۶ route دیگر. routeهای فعلی همگی حفظ می‌شوند.

## ۱۵. ماتریس پیشنهادی Route/Model/Resource

| بخش | Route/Controller | Request/Model | Resource |
|---|---|---|---|
| Province public | `GET /provinces`; `GET /provinces/{province:slug}/cities` | `PublicIndexRequest`؛ Province/City | `ProvinceResource`, `CityResource` |
| Province admin | `apiResource('provinces')` در گروه Admin | ProvinceRequest/Index؛ Province | ProvinceResource یا AdminProvinceResource اگر فیلد مدیریتی افزوده شود |
| Hotel types public/admin | public index؛ admin `apiResource('hotel-types')` | HotelTypeRequest/Index؛ HotelType | HotelTypeResource (بدون وضعیت داخلی) |
| City current public/admin | Routeهای فعلی حفظ؛ index eager-load province | PublicIndexRequest/CityRequest و تکمیل City model | CityResource عمومی و AdminCityResource مدیریتی |
| Hotel current public/admin | Routeهای فعلی حفظ و تکمیل؛ Admin middleware موجود | تکمیل HotelRequest/index request و Hotel model | HotelResource عمومی، AdminHotelResource مدیریتی |
| Presentation media | Routeهای پیشنهادی city/hotel image/video با auth admin | request رسانه و Media Library موجود؛ بدون جدول تازه | MediaResource عمومیِ محدود |
| Street/Amenities/Policies | Routeهای فعلی، بدون route موازی | Model/Request فعلی | Resources فعلی |

Service فقط برای backfill/تعیین رسانهٔ singleton یا منطق چندمرحله‌ای لازم پیشنهاد می‌شود؛ CRUD ساده مطابق سورس و بدون لایهٔ بی‌نیاز توسعه یابد.

## ۱۶. عدم سازگاری و اثر API

- افزودن کلیدهای جدید Resource در v1 از نظر ساختار additive است، اما ممکن است مصرف‌کننده strict-schema داشته باشد؛ با فرانت‌اند هماهنگ شود.
- `CityResource` فعلی در HotelResource تو در تو نیز مصرف می‌شود. اضافه کردن همهٔ فیلدهای مدیریتی به آن، اطلاعات پنل را به public نشت می‌دهد؛ AdminCityResource جدا لازم است.
- `HotelResource` فعلی هم در list و هم show مصرف می‌شود. list فعلی `description` کامل را برمی‌گرداند و تنها relation city و aggregate را eager-load می‌کند؛ حذف یا تغییر معنای این کلید breaking است. پیشنهاد این طرح حفظ آن تا نسخه/تصمیم سازگار است.
- افزودن استان به هتل از nested city انجام شود. `is_active/is_published` پنهان بمانند؛ `is_hunt` فقط پس از تأیید معنا و انتشار.
- در list برای اطلاعات کارت فقط type/city/province/summary media و average/count بارگذاری شود؛ اتاق‌ها، کل گالری و متن اضافه fetch نشوند.
- تغییر ordering از alphabetical به `sort_order` رفتار قبلی را تغییر می‌دهد؛ پیش‌فرض صفر با tie-break نام، و ترتیب اولویت فقط در صورت تأیید فعال شود.

## ۱۷. برنامهٔ مراحل بعد از تأیید schema

1. **تصمیم‌ها و data mapping:** مالک نوع‌ها، مقادیر/limits، استان‌ها، نگاشت شهر/هتل، معنای `is_hunt` و سیاست media را تعیین کند.
2. **Schema review:** Migrationها و FK/indexهای پیشنهادی روی کاغذ با دادهٔ آزمایشی/نسخه MySQL هدف بازبینی و صریحاً تأیید شوند؛ هیچ migration موجود و Role & Permission تغییر نکند.
3. **Models و Request/Resource:** Province/HotelType و روابط/validationهای City/Hotel؛ سپس پاسخ‌های عمومی/مدیریتی با Resourceهای مجزا.
4. **API جغرافیا/نوع:** CRUD admin و list public، حذف امن 409، data fixtures فقط در تست.
5. **Hotel master data:** Form Requestهای create/update، statusها، نوع/ستاره/ساختمان/اقامت/اولویت؛ محاسبهٔ استان صرفاً از City.
6. **Presentation media:** upload امن collectionهای یک‌عضوی و Resource؛ گالری دسته‌بندی‌شدهٔ موجود تغییر نکند.
7. **Public resources/query:** hotel index summary و detail به همراه aggregate، eager loading و شرط انتشار فعلی.
8. **Data backfill:** فقط در DB اختصاصی مجاز پس از migration؛ گزارش rows mapping/null/duplicates؛ بعد از بررسی جداگانهٔ nullability.
9. **Test و مستند:** Feature tests ایزوله SQLite، migration/MySQL tests فقط روی DB اختصاصی تأییدشده، docs مستقل هر Route، سپس `git diff --check`.

## ۱۸. برنامه تست پیشنهادی پس از تأیید

- Province CRUD، search/pagination، uniqueness، ورودی نامعتبر، نقش/احراز هویت؛ حذف با شهر وابسته `409` و داده حفظ شود.
- City create/update با province، nested response، فیلتر cities-by-province، نگاشت legacy و حفظ مقدار در PATCH؛ province حذف شهر را cascade نکند.
- HotelType CRUD، جست‌وجو/صفحه‌بندی، نوع حذف‌شده/ناموجود، حذف نوع استفاده‌شده `409`، و عدم hardcode نوع‌ها.
- Hotel create/update، name/full_name و slug، city/street/type تعلق صحیح، stars/range، سال/ترتیب/شمارش/زمان/price category، nullability legacy و عدم Mass Assignment.
- Public hotel list/detail فقط active+published، nested استان/نوع، تصویر/video درست، approved count/average، پنهان‌بودن admin fields، عدم load گالری/اتاق در index و عدم N+1.
- Feature media: نمونهٔ واقعی فایل‌های مجاز/نامعتبر، type mismatch، حجم مرزی 4/20 MiB، replace/delete، عدم ذخیرهٔ فایل ردشده؛ ویدیوی واقعی MP4/WebM و OGG Theora در صورت fixture معتبر. OGG audio باید رد شود.
- Regression برای APIهای شهر، خیابان، هتل، Amenities، Policy، Review، Phase04A validation، Phase04B exception، Phase05 Auth/Sessions و Phase01 upload.
- تست‌ها روی SQLite in-memory/storage موقت؛ migrationها فقط روی MySQL test DB خالی و تأییدشده، نه دیتابیس عملیاتی.

## ۱۹. تصمیم‌ها و پاسخ‌های لازم از مالک

1. آیا `is_hunt` دقیقاً همان «هتل ویژه» است؟ آیا باید public card آن را نشان دهد؟ تا پاسخ، فیلد جدید یا تغییر معنای API انجام نشود.
2. فهرست مرجع استان‌های ایران و نگاشت قطعی شهرهای موجود به استان چیست؟ آیا دیتابیس محیط اجرا دارای شهر/هتل واقعی است؟ مالک باید mapping تحویل دهد.
3. نوع‌های آغازین هتل چیست؟ آیا hotel type فقط CRUD name/slug است یا نیاز به فعال/غیرفعال‌سازی/ترتیب دارد؟ آیا hotel type فعلیِ استفاده‌شده قابل حذف باشد؟ (پیشنهاد: حذف با `409`.)
4. آیا `name` فعلی نام کوتاه است و `full_name` nullable/required باشد؟ `full_name` در list و detail نمایش داده شود؟
5. تعداد ستاره دقیقاً integer 1..5 است؟ برای هتل آپارتمان/اقامتگاه بدون ستاره `null` قبول است؟
6. سال ساخت/بازسازی با تقویم شمسی یا میلادی ذخیره شود؟ سال بازسازی پیش از ساخت ممنوع است؟
7. محدودیت طول شرح‌های کوتاه/کامل شهر و هتل چیست؟ کدام فیلدها برای POST الزامی‌اند؟
8. فلگ شهر homepage و blog مستقل هستند؟ یک `sort_order` مشترک یا اولویت مستقل لازم است؟ اولویت کوچک‌تر مقدم باشد؟
9. تعداد طبقات/کل اتاق و price category دقیقاً چه valueها، min/max و nullable دارند؟ کدهای انگلیسی economy/mid_range/luxury مناسب‌اند؟
10. ساعت ورود/خروج محلی ایران و قالب `HH:mm` تأیید است؟ آدرس فقط متن ساده و عمومی باشد؟
11. تصویر شاخص شهر، تصویر شاخص هتل و ویدیوی معرفی هتل هرکدام دقیقاً تک‌فایل‌اند؟ آپلود جایگزین قبلی را حذف کند؟ Routeهای شش‌گانهٔ پیشنهادی رسانه پذیرفته‌اند؟ سقف/فرمت Phase01 بدون تغییر حفظ شود؟
12. آیا پاسخ `GET /hotels` در v1 باید `description` فعلی را حفظ کند (پیشنهاد این گزارش) یا حذف آن/Resource فهرست جداگانه با اثر compatibility پذیرفته شود؟
13. اولویت `sort_order` بر ترتیب فعلی نام در public list تأیید می‌شود؟ tie-break نام باشد؟
14. حذف استان دارای شهر و نوع هتل دارای هتل با `409` و FK `RESTRICT` پذیرفته است؟
15. آیا در policyها فقط عنوان/متن آزاد کافی است؟ (ساختار موجود پیشنهاد می‌شود.)

## نتیجه

از نظر کد، هستهٔ CRUD شهر/خیابان/هتل، Amenities/Policies، انتشار و Media Library قابل استفادهٔ مجدد است. نیاز اصلی Phase 06 ایجاد Province و HotelType و افزودن مشخصات/رابطه‌های افزایشی برای City/Hotel است. مهم‌ترین موانع پیش از migration: نگاشت رکوردهای شهر/هتل موجود، مقادیر نوع و star/price/year، معنا و انتشار `is_hunt`, سیاست عکس/ویدیوی شاخص و تصمیم دربارهٔ قرارداد فهرست هتل v1. چون MySQL و دادهٔ واقعی قابل بررسی نیستند، data impact نهایی و migration safety هنوز UNVERIFIED است.

این گزارش تحویل طرح است؛ هیچ پیاده‌سازی Phase 06 در این مرحله انجام نشده است. ادامهٔ کار پس از بررسی و تأیید schema و پاسخ به تصمیم‌های بالا انجام شود.
