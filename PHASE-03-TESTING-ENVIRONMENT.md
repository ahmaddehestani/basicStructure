# گزارش Phase 03 — محیط تست و بررسی MySQL

تاریخ بررسی: ۲ دسامبر ۲۰۲۶

## خلاصهٔ اجرا

محیط PHPUnit برای تست ایزوله شد و Feature Testهای پایه برای رفتارهای موجود اضافه شدند. suite با PHP 8.4.22 اجرا شد: **۴۵ تست، ۳۷ موفق، ۵ ناموفق، ۳ skipped و ۴۴۳ assertion**. پنج شکست، خطای validation در سورس فعلی هنگام update را نشان می‌دهند. کد تجاری آن‌ها در این مرحله اصلاح نشد. هیچ migration یا اتصال به MySQL انجام نشد؛ نتیجهٔ MySQL و اجرای واقعی روی PHP 8.3 **UNVERIFIED** است.

## وضعیت محیط اجرایی

| مورد | نتیجه |
|---|---|
| PHP فعال | PHP 8.4.22؛ از `C:\ProgramData\envkit\services\php\8.4.22\php.exe` اجرا شد |
| PHP 8.3 مستقل | پیدا نشد؛ سازگاری runtime واقعی PHP 8.3 تأیید نشده است |
| PHPUnit | 12.5.45؛ suite از `phpunit.xml` پروژه بارگذاری شد |
| Composer | 2.10.3 طبق بررسی سازگاری Phase 02-B؛ در Phase 03 وابستگی یا lock تغییر نکرد |
| Extensionها | `pdo_mysql`، `pdo_sqlite`، GD و Fileinfo در runtime فعال بودند |
| `.env` و `.env.testing` | در پروژه وجود ندارند؛ هیچ فایل env یا مقدار محرمانه ساخته نشد |
| MySQL/MariaDB | process متعلق به مسیر runtime MariaDB 11.8.2 مشاهده شده بود، اما listener قابل اتصال، نسخهٔ server از handshake یا دیتابیس آزمایشی با هویت تأییدشده در دسترس نبود |

در نتیجه هیچ اتصال آزمایشی به MySQL امتحان نشد و هیچ credential فرضی به‌کار نرفت. دیتابیس اصلی یا دیتابیس با هویت نامشخص لمس نشد.

## جداسازی محیط Testing

`phpunit.xml` متغیرهای محیطی را با `force="true"` روی `APP_ENV=testing`، SQLite حافظه‌ای، `DATABASE_URL` خالی، Cache و Session آرایه‌ای، Queue همگام، ایمیل آرایه‌ای و Storage محلی تنظیم می‌کند. اتصال SQLite روی `:memory:` است و host پشتیبان MySQL به پورت غیرقابل‌استفاده هدایت شده است. این کار یک کنترل دفاعی اضافه است؛ انتخاب صریح اتصال SQLite و assertهای TestCase عامل جداسازی اصلی هستند.

`tests/TestCase.php` پیش از اجرای هر تست بررسی می‌کند که محیط `testing`، driver دیتابیس `sqlite` و دیتابیس `:memory:` باشد و URL اتصال خالی باشد. Storage محلی و عمومی برای هر تست به ریشهٔ موقت یکتا محدود و در teardown پاک می‌شوند. درخواست‌های HTTP بیرونی مسدود، Mail/Notification/Queue fake و Cache آرایه‌ای می‌شوند. `tests/CreatesApplication.php` کلید تصادفی فقط در حافظهٔ فرایند تست قرار می‌دهد.

تست‌های دامنه از `tests/Concerns/CreatesProjectTestSchema.php` برای ساخت schema حداقلی در دیتابیس حافظه‌ای استفاده می‌کنند؛ هیچ migration پروژه یا `RefreshDatabase` اجرا نمی‌شود. این schema تست، مدرک اجرای Migration یا سازگاری MySQL نیست. نبود `.env` و عدم استفاده از MySQL باعث شد هیچ رمز یا مقدار محرمانه‌ای لازم یا گزارش نشود.

## Migrationها و وضعیت دیتابیس

۱۶ migration موجود از نظر ایستا و ترتیب وابستگی بررسی شدند. ترتیب کلی جغرافیا، امکانات، هتل، اتاق/پلن، pivotها، رسانه، policy/review و فیلدهای انتشار قابل دنبال‌کردن است. ارتباط ترکیبی شهر/خیابان هتل، حذف آبشاری اتاق و پلن و وابستگی‌ها، محدودیت دستهٔ امکان در حال استفاده، و nullable بودن دستهٔ رسانه بررسی شدند. تعریف‌های کلید خارجی و indexهای دیده‌شده عموماً با روابط دامنه سازگارند.

Charset اتصال در `config/database.php` از `utf8mb4` و collation از `utf8mb4_unicode_ci` استفاده می‌کند که برای متن فارسی مناسب است؛ collation واقعی schema به default دیتابیس وابسته می‌ماند. امتیاز review در سطح Form Request به بازهٔ ۱ تا ۵ محدود شده، اما migration قید check متناظر ندارد. هیچ‌یک از این نکات با اجرای MySQL راستی‌آزمایی نشدند.

**وضعیت MySQL: UNVERIFIED.** نه نسخهٔ server، نه اتصال، نه schema اولیه و نه اجرای migration روی MySQL تأیید نشد. مالک باید یک دیتابیس اختصاصی، خالی و تأییدشدهٔ آزمایشی و مشخصات اتصال مجاز را آماده کند؛ سپس فقط همان مقصد برای اجرای migrationها بررسی شود. `migrate:fresh`، `migrate:reset`، rollback، wipe، drop و seeder مخرب اجرا نشدند.

## تست‌های اضافه‌شده و نتیجه

| فایل | پوشش اصلی |
|---|---|
| `tests/Feature/AdminAuthenticationTest.php` | ورود، رمز نادرست، کاربر غیرمدیر، rate limit، me، خروج و مجوز |
| `tests/Feature/GeographyApiTest.php` | فهرست عمومی شهر/خیابان، CRUD شهر/خیابان، ورودی نامعتبر و حذف شهر در حال استفاده |
| `tests/Feature/HotelApiTest.php` | ایجاد/ویرایش وضعیت هتل، اعتبار خیابان شهر، انتشار عمومی، جست‌وجو، فیلتر شهر و شکار و صفحه‌بندی |
| `tests/Feature/HotelRoomApiTest.php` | ایجاد/فهرست/ویرایش ظرفیت اتاق، ظرفیت نامعتبر، مرزبندی هتل و پلن وعده |
| `tests/Feature/AmenityApiTest.php` | دسته/امکان، فهرست عمومی، اتصال و جداسازی امکانات هتل و اتاق و حذف دستهٔ درحال‌استفاده |
| `tests/Feature/HotelPolicyApiTest.php` | فهرست و ایجاد/ویرایش/ترتیب قوانین و مرزبندی هتل |
| `tests/Feature/HotelReviewApiTest.php` | نمایش نظرهای تأییدشده، میانگین، پاسخ مدیر، وضعیت تأیید و مجوز |
| `tests/Feature/HotelGalleryUploadSecurityTest.php` | تست‌های امنیت Media Upload از Phase 01 |

**نتیجهٔ PHPUnit روی PHP 8.4.22 + SQLite حافظه‌ای:** ۴۵ تست، ۳۷ موفق، ۵ ناموفق، ۳ skipped، ۴۴۳ assertion؛ exit code برابر ۱.

پنج شکست در سناریوهای update شهر، خیابان، هتل، policy و meal plan رخ دادند. همه به `ApiFormRequest::requiredForCreate()` برمی‌گردند: این متد در متدهای غیر POST رشتهٔ `sometimes|required` برمی‌گرداند، اما قواعد در آرایه به‌صورت یک عنصر قرار می‌گیرند و Laravel متد ناموجود `validateSometimes|required` را فراخوانی می‌کند؛ پاسخ endpoint در این حالت ۵۰۰ بود. این نقص تجاری در Phase 03 اصلاح نشد و باید به‌عنوان کار اصلاحی جداگانه تأیید شود.

سه تست ویدیویی Phase 01 همچنان skipped ماندند: ویدیوی واقعی زیر سقف ۲۰ مگابایت، ویدیوی واقعی بالای سقف و رد OGG صوتی به‌عنوان ویدیو. نمونهٔ معتبر یا ابزار ffmpeg/ffprobe در دسترس نبود. این موارد موفق محسوب نمی‌شوند. اعتبارسنجی ساختار کانتینر ویدیو نیز با رمزگشایی کامل stream یکسان نیست.

تست‌ها روی SQLite اجرا شدند؛ هیچ نتیجه‌ای از آن‌ها به‌عنوان تأیید MySQL ثبت نمی‌شود. اجرای suite روی PHP 8.3 نیز ممکن نبود.

## بررسی Query Builder

پکیج دقیق `spatie/laravel-query-builder` نسخهٔ 7.3.5 در lock است. استفادهٔ فعلی محدود به type hint/نوع بازگشتی `Spatie\QueryBuilder\QueryBuilder` در `app/Repositories/BaseRepository.php` و interface آن است؛ `BaseRepository::query()` خود Eloquent query می‌سازد و controllerهای API آن را فراخوانی نمی‌کنند. هیچ `AllowedFilter`، `AllowedSort`، `AllowedInclude`، `AllowedFields`، `QueryBuilder::for()`، ورودی sort/include/fields کنترل‌نشده یا raw query متکی به ورودی کاربر پیدا نشد. فیلترهای موجود در controllerها/Form Requestها دستی و بر ستون‌های ثابت‌اند.

تست فهرست هتل ورودی `sort=-name` را نیز می‌فرستد؛ endpoint ترتیب کنترل‌شدهٔ خودش را حفظ می‌کند. بر اساس مسیرهای مصرف فعلی، ریسک ثبت‌شده در Phase 02-B قابل بهره‌برداری از ورودی API پیدا نشد؛ پکیج فعلاً در جریان درخواست‌ها dormant است. این بررسی جایگزین بازبینی هر مصرف آینده نیست و کد/وابستگی تغییر نکرد.

## تطبیق Route و مستندات

Route runtime با متغیرهای فرایندی ایزوله برای SQLite و بدون اتصال دیتابیس استخراج شد:

- ۷۴ route کل برنامه
- ۶۹ route قرارداد API زیر `/api/v1`؛ شامل ۸ عمومی و ۶۱ مدیریتی. Route ورود مدیر زیر پیشوند مدیریتی است، اما برای ورود middleware احراز هویت نمی‌خواهد.
- ۵ route غیر API: سه route توسعه‌ای Ignition، route کوکی CSRF پکیج Sanctum و route ریشهٔ scaffold.
- برای هر ۶۹ route API یک فایل Markdown مستقل زیر `docs/routes/` وجود دارد؛ route API مستندِ منسوخ یا فاقد مستند پیدا نشد. فهرست/لینک‌های README نیز با فایل‌ها تطبیق داده شد. وضعیت آزمون ۴۰ صفحهٔ Route برای منعکس‌کردن کلاس‌های تست و خطاهای مشاهده‌شده به‌روزرسانی شد.

Routeهای داخلی Framework، پکیج و scaffold بخشی از قرارداد فرانت‌اند نیستند و مستند مستقل تجاری برای آن‌ها الزامی تلقی نشد. `docs/routes/README.md` دربارهٔ پوشش مستندات و نتایج تست Phase 03 به‌روز شد؛ قرارداد عمومی `docs/API.md` در این مرحله تغییر محتوایی نداشت.

## فایل‌های Phase 03

**ایجادشده:**

- `PHASE-03-TESTING-ENVIRONMENT.md`
- `tests/Concerns/CreatesProjectTestSchema.php`
- `tests/Support/DomainApiTestCase.php`
- هفت فایل Feature Test ذکرشده در جدول بالا

**تغییریافته:**

- `phpunit.xml`
- `tests/TestCase.php`
- `tests/CreatesApplication.php`
- `tests/Feature/AdminAuthenticationTest.php` (پاک‌کردن guard بین درخواست پس از logout در test harness)
- `IMPLEMENTATION-STATUS.md`
- `DECISIONS.md`
- `docs/routes/README.md`
- ۴۰ صفحهٔ Route زیر `docs/routes/` برای ثبت تست‌های مربوط یا نتیجهٔ ناموفق آن‌ها

فایل‌های نامرتبط و تغییرات Commit‌نشدهٔ مراحل قبل حفظ شدند. `composer.json`، `composer.lock`، تنظیمات دیتابیس، کد تجاری و migrationهای قبلی در Phase 03 تغییر نکردند. هیچ migration، DB write، نصب وابستگی، commit یا deploy انجام نشد.

## موارد حل‌نشده و اقدام مالک

1. تهیهٔ دیتابیس آزمایشی MySQL اختصاصی، خالی و مجاز به همراه نشانی اتصال/کاربر محدود؛ پس از آن تست اتصال و migrationها فقط روی همان مقصد.
2. اجرای Composer platform checks و کل suite روی PHP واقعی 8.3؛ runtime فعلی فقط 8.4.22 است.
3. تأیید جداگانهٔ اصلاح `requiredForCreate()` و افزودن regression test برای updateهای پنج منبع Form Request؛ تا تأیید، کد تجاری بدون تغییر باقی می‌ماند.
4. تهیهٔ fixtureهای مصنوعی واقعی MP4/WebM و OGG audio یا دسترسی به ابزار موجود برای سه تست skipped رسانه.
5. اگر MySQL مقصد charset/collation دیتابیس پیش‌فرض متفاوت دارد، پیش از پذیرش متن فارسی در MySQL نتیجهٔ واقعی بررسی شود.

## بررسی نهایی

`git diff --check`: **موفق، بدون whitespace error**.
