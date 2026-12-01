# گزارش Phase 04-A — اصلاح خطای اعتبارسنجی ویرایش

تاریخ: ۲ دسامبر ۲۰۲۶

## نتیجه

علت هر پنج شکست Phase 03 در helper مشترک `requiredForCreate()` تأیید شد. اصلاح انجام شد، تمام ۹ Form Request مصرف‌کننده بررسی و مسیرهای ایجاد/ویرایش با تست Regression پوشش داده شدند. پنج تست قبلی به‌صورت مستقل سبز شدند و کل suite اکنون **۴۸ تست، ۴۵ موفق، صفر ناموفق، ۳ skipped و ۵۷۴ assertion** دارد.

## علت دقیق پنج شکست

`app/Http/Requests/ApiFormRequest.php:10-13` در متد `requiredForCreate()` برای درخواست غیر POST رشتهٔ `sometimes|required` برمی‌گرداند. مصرف‌کنندگان این رشته را داخل آرایهٔ قواعد قرار می‌دادند؛ Laravel وقتی رشته‌ای شامل `|` در یک عضو آرایه باشد آن را به چند قاعده تجزیه نمی‌کند، بنابراین validator آن را نام یک قاعدهٔ واحد می‌دید و خطای `BadMethodCallException` با پیام `Method Illuminate\Validation\Validator::validateSometimes|required does not exist` ایجاد می‌کرد. این یک نقص در helper مشترک و شکل انتقال قواعد بود؛ تشخیص HTTP Method صحیح بود و فراخوانی‌ها نیز در سطح فیلدهای مورد انتظار قرار داشتند.

| تست Phase 03 | Route و روش تست‌شده | Form Request | نتیجهٔ قبلی و رفتار مورد انتظار |
|---|---|---|---|
| `test_admin_can_create_update_and_delete_a_city` در `tests/Feature/GeographyApiTest.php:29` | `PUT /api/v1/admin/cities/{city}` | `CityRequest` (`app/Http/Requests/CityRequest.php:17-18`) | update معتبر به‌جای پاسخ موفق با Exception و ۵۰۰ شکست می‌خورد؛ فیلدهای ارسال‌شده باید اعتبارسنجی و فیلدهای حذف‌شده حفظ شوند. |
| `test_admin_can_manage_streets_within_their_city` در `tests/Feature/GeographyApiTest.php:68` | `PUT /api/v1/admin/streets/{street}` | `StreetRequest` (`app/Http/Requests/StreetRequest.php:19-23`) | update معتبر ۵۰۰ می‌داد؛ شناسهٔ شهر و نام باید اعتبارسنجی و ارتباط خیابان با شهر حفظ شود. |
| `test_admin_can_create_and_update_hotel_status_and_reject_a_street_from_another_city` در `tests/Feature/HotelApiTest.php:9` | `PATCH /api/v1/admin/hotels/{hotel}` | `HotelRequest` (`app/Http/Requests/HotelRequest.php:19,26-27`) | update وضعیت معتبر ۵۰۰ می‌داد؛ فیلدهای ارسالی باید اعتبارسنجی شوند، مقادیر غایب ثابت بمانند و قاعدهٔ شهر/خیابان پابرجا باشد. |
| `test_admin_can_create_update_and_order_hotel_policies` در `tests/Feature/HotelPolicyApiTest.php:9` | `PUT /api/v1/admin/hotels/{hotel}/policies/{policy}` | `HotelPolicyRequest` (`app/Http/Requests/HotelPolicyRequest.php:24-26`) | ویرایش عنوان/متن/ترتیب ۵۰۰ می‌داد؛ قانون باید در محدودهٔ هتل بماند و فیلدهای ارائه‌شده اعتبارسنجی شوند. |
| `test_admin_can_manage_meal_plans_and_cannot_cross_scope_them` در `tests/Feature/HotelRoomApiTest.php:57` | `PATCH /api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | `RoomMealPlanRequest` (`app/Http/Requests/RoomMealPlanRequest.php:28-33`) | تغییر نام پلن ۵۰۰ می‌داد؛ پلن باید در محدودهٔ هتل/اتاق بماند و نام ارسال‌شده اعتبارسنجی شود. |

## روش اصلاح

متد پایه اکنون آرایهٔ قواعد برمی‌گرداند: در POST فقط `required`، و در روش‌های ویرایش `sometimes` و `required` به‌عنوان دو قاعدهٔ جدا. تمام مصرف‌کنندگان با spread این قواعد را در آرایهٔ اصلی خود قرار می‌دهند. در نتیجه POST فیلدهای اصلی را همچنان اجباری می‌داند؛ در PUT/PATCH فیلد غایب را نادیده می‌گیرد و هر فیلد ارسال‌شده را با قواعد نوع، بازه، nullable، Unique و Foreign Key همان Request بررسی می‌کند.

منطق Controller، Model، Resource، Middleware، Permission و schema تغییر نکرد. دادهٔ اعتبارسنجی‌شده در update فقط شامل فیلدهای ارائه‌شده است؛ بنابراین PATCH مقادیر فیلدهای غایب را تغییر نمی‌دهد. Routeهای PUT نیز مطابق قرارداد و پیاده‌سازی فعلی رفتار جزئی دارند. مقدارهای `false` و صفر از «ارسال‌نشده» تفکیک و حفظ می‌شوند.

## Form Requestهای بررسی‌شده

helper مشترک توسط این Requestها مصرف می‌شود و همه بررسی شدند:

- `AmenityCategoryRequest`
- `AmenityRequest`
- `CityRequest`
- `GalleryCategoryRequest`
- `HotelPolicyRequest`
- `HotelRequest`
- `RoomMealPlanRequest`
- `RoomRequest`
- `StreetRequest`

در همهٔ محل‌ها قواعد به آرایهٔ قواعد جداگانه flatten شدند. Requiredهای ایجاد، validation شناسه‌های خارجی، Uniqueها، محدودیت‌های nullable و scopeهای وابسته به route حفظ شدند.

## تست‌ها و نتایج واقعی

ابتدا پنج تست شکست‌خورده جداگانه اجرا شدند؛ هر پنج مورد موفق شدند:

- ایجاد/ویرایش شهر: ۱ تست، ۱۲ assertion
- مدیریت خیابان: ۱ تست، ۹ assertion
- ایجاد/ویرایش هتل: ۱ تست، ۱۴ assertion
- قوانین هتل: ۱ تست، ۱۲ assertion
- پلن وعده: ۱ تست، ۱۰ assertion

`tests/Feature/FormRequestUpdateValidationTest.php` سه تست Regression با **۱۳۵ assertion** اضافه می‌کند: فیلدهای الزامی ایجاد در هر ۹ Request، ویرایش جزئی و حفظ مقادیر حذف‌شده، پوشش PUT و PATCH، پذیرش false و صفر معتبر، nullable مجاز، رد null نامجاز، Unique با نادیده‌گرفتن رکورد جاری و رد مقدار تکراری، Foreign Key نامعتبر، ظرفیت نامعتبر و حفظ scopeهای مدیریتی.

| اجرا | نتیجه |
|---|---|
| پنج تست Phase 03 جداگانه | ۵ موفق، صفر ناموفق، صفر skipped، ۵۷ assertion |
| تست Regression جدید | ۳ موفق، صفر ناموفق، صفر skipped، ۱۳۵ assertion |
| کل suite (`phpunit --testdox --no-coverage`) | ۴۸ تست، ۴۵ موفق، صفر ناموفق، ۳ skipped، ۵۷۴ assertion، exit code ۰ |

سه skipped همان سناریوهای ویدیویی Phase 01 هستند: MP4/WebM واقعی زیر و بالای ۲۰ مگابایت و رد OGG صوتی. fixture معتبر یا ffmpeg/ffprobe در دسترس نبود؛ موفق محسوب نمی‌شوند. تست‌ها از پیکربندی Phase 03 استفاده کردند: SQLite حافظه‌ای، schema تستی در حافظه و Storage موقت. هیچ Migration یا اتصال MySQL اجرا نشد.

تست‌های موجود احراز هویت بدون توکن و کاربر بدون نقش را همچنان بررسی کردند. تست‌های دسترسی cross-hotel برای اتاق، پلن و قانون نیز در suite موفق‌اند؛ این مرحله Middleware یا کنترل مالکیت را تغییر نداد.

## مستندات

۲۱ صفحهٔ مستقل Markdown در `docs/routes/` برای POST و PUT/PATCH منابع مصرف‌کننده helper به‌روزرسانی شد. صفحات اکنون فیلدهای اجباری POST، فیلدهای اختیاری و nullable، یکتایی و Foreign Keyهای مهم، رفتار فیلد ارسال‌نشده، پذیرش صفر/false و نمونهٔ درخواست ویرایش را مشخص می‌کنند. وضعیت تست routeها نیز از شکست Phase 03 به نتیجهٔ واقعی Phase 04-A تغییر کرد. `IMPLEMENTATION-STATUS.md` با آمار جدید suite و وضعیت اصلاح به‌روز شد؛ `docs/API.md` نیازی به تغییر قرارداد نداشت.

## فایل‌های تغییرکرده

**منطق اعتبارسنجی:**

- `app/Http/Requests/ApiFormRequest.php`
- ۹ Form Request فهرست‌شده در بالا

**تست و مستندات:**

- ایجاد `tests/Feature/FormRequestUpdateValidationTest.php`
- به‌روزرسانی ۲۱ فایل Route زیر `docs/routes/`
- به‌روزرسانی `IMPLEMENTATION-STATUS.md`
- ایجاد این گزارش

تغییرات Commit‌نشدهٔ مراحل قبل حفظ شدند. در Phase 04-A هیچ migration، جدول، تنظیمات، وابستگی Composer، نسخهٔ PHP/Laravel، ساختار Role & Permission، Controller یا Model تجاری تغییر نکرد. Commit و Deploy انجام نشد.

## وضعیت باقی‌مانده

- سه تست رسانه‌ای skipped تا آماده‌شدن fixture ویدیویی معتبر باقی می‌مانند.
- runtime موجود PHP 8.4.22 است؛ اجرای واقعی روی PHP 8.3 هنوز تأیید نشده.
- دیتابیس MySQL آزمایشی با هویت و اتصال تأییدشده در دسترس نبود؛ MySQL و migrationهای آن UNVERIFIED هستند.
- تست‌های موفق SQLite مدرک سازگاری MySQL نیستند.
- پاسخ‌های خطای عمومی API و قالب یکپارچهٔ آن خارج از این مرحله‌اند و برای Phase 04-B باقی می‌مانند.

## بررسی نهایی

`git diff --check`: **موفق؛ خطای whitespace گزارش نشد.**
