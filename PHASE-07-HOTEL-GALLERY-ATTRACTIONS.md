# گزارش Phase 07 — گالری هتل، جاذبه‌ها و تکمیل هتل

## وضعیت تحویل

Phase 07 **بخشی تکمیل و بخشی متوقف بر تصمیم schema** است. تغییرات مستقل از دیتابیس اعمال شده‌اند؛ هیچ migration ساخته یا اجرا نشده، هیچ اتصال دیتابیسی انجام نشده، و دستورات PHP، Composer، Artisan و تست اجرا نشده‌اند. مخزن در `basicStructure` است و وضعیت اولیهٔ Git پیش از کار بدون تغییر ثبت شده بود؛ فایل‌های Commit‌نشدهٔ موجود حفظ شدند.

## بررسی سورس واقعی

- دسته‌بندی گالری موجود است: `gallery_categories` با `name`, `slug`, `sort_order` و اتصال nullable از `media.gallery_category_id`.
- رسانه از Spatie Media Library و رابطهٔ polymorphic هتل استفاده می‌کند. جدول `media` دارای morph غیرnullable، `collection_name` و `order_column` است. route حذف موجود، رکورد و فایل Media Library را حذف می‌کند.
- امکانات و دسته‌هایشان و pivotهای `amenity_hotel` و `amenity_room` موجودند؛ هیچ‌کدام ستون `is_active` ندارند.
- قوانین هتل و CRUD مرتب‌سازی موجود است، اما schema فقط `title`, `body`, `sort_order` دارد و نوع استاندارد/سفارشی را ذخیره نمی‌کند.
- هیچ مدل، جدول، route یا تستی برای جاذبه‌ها در سورس فعلی پیدا نشد.
- جزئیات عمومی هتل هتل غیرفعال/منتشرنشده را پنهان می‌کند و رابطه‌های فعلی را eager-load می‌کند؛ رسانه و امکانات در خروجی فعلی فهرست تخت هستند.
- استفاده‌ای از cache برای جزئیات هتل پیدا نشد؛ پیاده‌سازی cache به Phase 16 موکول می‌شود.

## تغییرات کد انجام‌شده

- `POST /api/v1/admin/hotels/{hotel}/gallery/media` ورودی قبلی `file` را حفظ می‌کند و `files[]` برای بارگذاری یک یا چند تصویر اضافه شده است. در حالت دسته‌ای، همهٔ فایل‌ها پیش از ذخیره اعتبارسنجی می‌شوند؛ فایل‌های نامعتبر یا ارسال هم‌زمان دو شکل ورودی با `422` رد می‌شوند. فیلد `file` همچنان یک تصویر یا ویدیوی قبلی را می‌پذیرد.
- `PATCH /api/v1/admin/hotels/{hotel}/gallery/media/{media}/category` برای انتقال رسانهٔ متعلق به همان هتل به یک دستهٔ دیگر یا بدون دسته (`null`) اضافه شده است. احراز هویت از گروه route موجود `auth:sanctum` و `role:admin` ارث می‌برد.
- یک Form Request و route doc مستقل افزوده شدند؛ Resource پاسخ همچنان `GalleryMediaResource` است. OpenAPI attribute و schema درخواست مرتبط نیز اضافه/به‌روز شدند.
- پنج تست Feature برای بارگذاری چندتصویری، رد batch نامعتبر بدون ذخیره، منع استفادهٔ هم‌زمان از `file` و `files[]`، تغییر دسته، و جلوگیری از تغییر دستهٔ رسانهٔ متعلق به هتل دیگر نوشته شدند؛ اجرا نشده‌اند.
- مستندات `docs/API.md`، صفحهٔ بارگذاری، فهرست route docs، Swagger attributes، `IMPLEMENTATION-STATUS.md` و `DECISIONS.md` به‌روز شدند.
- فایل‌های `PRD.md`, `SRS.md`, `ROUTES.md` در ریشه یا زیر `docs/` وجود نداشتند؛ بدون منبع نیازمندی مصوب، این اسناد ساخته یا با محتوای فرضی پر نشدند.

## طرح پیشنهادی migration — هنوز ساخته یا اجرا نشده

تأیید مالک برای **آماده‌سازی طرح** دریافت شد؛ این تأیید اجازهٔ اعمال تغییر schema نیست.

1. **وضعیت گالری و اتصال مجدد assetها:** افزودن `is_active` به `gallery_categories`. برای اتصال یک رکورد Media Library به بیش از یک هتل و جداسازی بدون حذف فایل، به‌جای تغییر رفتار Media Library یک association مانند `hotel_gallery_media` پیشنهاد می‌شود: `hotel_id`, `media_id`, `gallery_category_id` nullable, `is_active`, `sort_order`, timestamps و unique(`hotel_id`, `media_id`). باید فقط collectionهای رسانه‌ای مجاز به این ارتباط وصل شوند و گالری فعلی با backfill از `media.model_type/model_id`, `collection_name`, `gallery_category_id`, `order_column` حفظ شود. ستون legacy `media.gallery_category_id` فعلاً حذف نشود.
2. **امکانات فعال:** افزودن `is_active` با default مشخص به `amenity_categories` و `amenities`. API عمومی سپس فقط امکان و دستهٔ فعال را برگرداند و آن‌ها را در جزئیات هتل بر اساس دسته و گروه بدون دسته (در صورت وجود) ارائه کند. لازم است مالک تعیین کند آیا غیرفعال‌کردن دسته، امکانات فرزندش را نیز در خروجی عمومی پنهان کند (پیشنهاد: بله).
3. **جاذبه‌ها:** جدول `attractions`: `id`, `city_id` FK, `name`, `type` متنی، `address`, `description`, `is_active`, `sort_order`, timestamps و indexهای شهر/فعالیت/ترتیب؛ تصویر شاخص از collection موجود Spatie Media Library برای مدل Attraction استفاده کند. جدول pivot `hotel_attraction`: FKهای هتل/جاذبه، فاصله nullable، `drive_minutes` nullable، `walk_minutes` nullable، `sort_order`, timestamps و unique(`hotel_id`, `attraction_id`). واحد فاصله هنوز تعیین نشده؛ نام/نوع ستون فاصله نباید پیش از انتخاب واحد نهایی شود.
4. **نوع قانون هتل:** افزودن فیلد ساختاریافته برای نوع‌های `children`, `couples`, `foreign_travellers`, `pets`, `smoking` و `custom`. طرح اولیه می‌تواند `type` رشته‌ای با validation محدود و default/backfill=`custom` باشد؛ قید یکتایی بر hotel/type پیشنهاد نمی‌شود تا چند قانون از یک نوع ممکن بماند، مگر مالک خلاف آن را بخواهد.

پس از تأیید نهایی طرح، migrationها باید جداگانه ساخته شوند؛ پیش از اجرا لازم است DB تأییدشدهٔ تست و backup طبق تصمیم‌های پروژه بررسی شود. هیچ migration یا تغییری در نقش‌ها/دیتابیس عملیاتی در این Phase انجام نشده است.

## بخش‌های معوق

- فعال/غیرفعال‌کردن دسته‌ها و رسانه‌ها و نمایش گروه‌بندی‌شدهٔ فقط رسانه‌های فعال.
- اتصال asset موجود به چند هتل، و جداسازی بدون حذف asset؛ route حذف فعلی همچنان Media Library asset را حذف می‌کند.
- ماژول جاذبه و اتصال‌های یکتا با فاصله و زمان‌ها.
- نوع‌بندی ساختاریافتهٔ قوانین هتل.
- فیلتر و گروه‌بندی امکانات فعال در خروجی عمومی، تفکیک و حفظ گروه‌های امکانات هتل و اتاق.
- eager load شرطی/فقط موارد فعال پس از اضافه‌شدن statusها.

## بررسی‌ها و تست

- فایل‌ها و migrationهای مرتبط، Modelها، Resourceها، Controllerها، Form Requestها، routeهای واقعیِ تعریف‌شده در `routes/api/v1.php`، مستندات route، OpenAPI attributes، تست گالری و تنظیمات cache به‌صورت ایستا بررسی شدند.
- تعداد پایه از کاتالوگ قبلی ۹۸ route است؛ یک PATCH مدیریتی اضافه شده، بنابراین انتظار ایستا ۹۹ route و ۱۴۶ عملیات OpenAPI است. اجرای `route:list` ممنوع/انجام‌نشده است و تعداد runtime هنوز تأیید نشده.
- پنج تست جدید نوشته شدند ولی اجرا نشدند؛ تعداد تست اجراشده و موفق/ناموفق در این Phase صفر است و تست‌ها UNVERIFIED هستند.
- `git diff --check` اجرا شد و خطای whitespace گزارش نکرد؛ Git فقط هشدار استاندارد تغییر احتمالی CRLF به LF را برای تعدادی از فایل‌های tracked نشان داد.

## تصمیم موردنیاز مالک

1. انتخاب واحد فاصلهٔ جاذبه تا هتل: متر یا کیلومتر (پیشنهاد فنی: ذخیره‌سازی canonical بر حسب متر).
2. تأیید نهایی schema پیشنهادی فوق، به‌ویژه جدول association برای reuse/detach Media Library asset و backfill دادهٔ گالری فعلی.
3. تأیید اینکه غیرفعال‌کردن دستهٔ امکانات باید امکانات زیرمجموعه را نیز از API عمومی پنهان کند (پیشنهاد: بله).
