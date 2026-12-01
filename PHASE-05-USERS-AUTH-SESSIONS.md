# گزارش Phase 05 — مدیریت کاربران، احراز هویت و نشست‌ها

## خلاصهٔ اجرا

Phase 05 در `basicStructure` تکمیل شد. ورود موجود Sanctum، Bearer Token، rate limit ورود، `me`، خروج از نشست جاری و گروه middleware موجود حفظ شدند. چهار route مدیریتی کاربر و سه route مدیریت نشست به همان گروه `auth:sanctum` و `role:admin` اضافه شدند. Role & Permission، schema، migrationها، Composer و نسخه‌های PHP/Laravel تغییر نکردند.

اجرای کامل تست‌ها روی PHP 8.4.22 و محیط ایزولهٔ SQLite حافظه‌ای: **۶۳ تست، ۶۰ موفق، ۰ ناموفق، ۳ skipped و ۸۳۰ assertion**. سه تست skipped رسانهٔ واقعی از Phase 01 هستند. route:list تعداد **۷۶ route `/api/v1`** نشان می‌دهد: ۶۸ route در بخش `/admin` (که login عمومی و ۶۷ مسیر دیگر محافظت‌شده‌اند) و ۸ مسیر عمومی/سلامت. تعداد فایل‌های route docs و ردیف‌های فهرست مستقل نیز هرکدام ۷۶ است.

## قابلیت‌های حفظ‌شده

- ورود ایمیل/گذرواژه و صدور Bearer Token با Sanctum.
- rate limit پنج تلاش login در دقیقه.
- خروج فعلی که فقط Personal Access Token همین درخواست را حذف می‌کند.
- دریافت کاربر جاری از `GET /api/v1/admin/auth/me`.
- bootstrap مدیر موجود (`php artisan admin:create`) و middlewareهای `auth:sanctum` و نقش `admin`.
- قالب‌های موفق `ApiBaseController` و Resourceها، JSON خطاهای Phase 04-B، Form Requestهای Phase 04-A و اصلاحات Media Upload.

## قابلیت‌های جدید

### مدیریت کاربران

- `GET /api/v1/admin/users`: فهرست صفحه‌بندی‌شده، جست‌وجو فقط در `name` و `email` با `q`، ترتیب ثابت نام/شناسه و اندازهٔ صفحهٔ پیش‌فرض ۲۰ و سقف ۱۰۰.
- `GET /api/v1/admin/users/{user}`: جزئیات محدود به `AdminUserResource`.
- `POST /api/v1/admin/users`: ایجاد حساب عادی با ایمیل یکتا و گذرواژهٔ حداقل ۱۲ نویسه به‌همراه تأیید؛ cast موجود `hashed` در `User` hash می‌کند.
- `PATCH /api/v1/admin/users/{user}`: ویرایش جزئی نام و ایمیل؛ مقادیر حذف‌شده از درخواست حفظ می‌شوند.
- `password`, `remember_token`, roleها، permissionها و tokenها در Resource کاربر دیده نمی‌شوند. ارسال فیلدهای `role`, `roles`, `permissions` یا `password` در ویرایش رد می‌شود. هیچ کاربر تازه‌ای خودکار نقش مدیر نمی‌گیرد.

### نشست‌های Sanctum

- `GET /api/v1/admin/auth/sessions`: فهرست صفحه‌بندی‌شدهٔ ۲۰تایی از توکن‌های کاربر جاری، شامل `id`, `name`, `created_at`, `last_used_at`, `expires_at`, `is_current`.
- `DELETE /api/v1/admin/auth/sessions/{session}`: حذف فقط توکنی که در رابطهٔ `tokens()` کاربر جاری قرار دارد؛ شناسهٔ متعلق به کاربر دیگر `404` می‌دهد.
- `POST /api/v1/admin/auth/logout-all`: حذف تمام Personal Access Tokenهای کاربر جاری، شامل توکن همین درخواست.
- `SessionResource` هیچ Bearer token خام، token hash یا ability حساس را افشا نمی‌کند. توکن خام فقط در پاسخ صدور login موجود ارائه می‌شود.

تمام routeهای جدید در گروه مدیریتی موجود هستند و همان نقش `admin` را لازم دارند. API پاسخ‌های منبع/فهرست از `AdminUserResource`, `SessionResource` و `Resource::collection` می‌سازد؛ مدل یا Eloquent Collection مستقیماً پاسخ نشده و JSON دادهٔ دامنه در Controller به‌صورت دستی ساخته نشده است. فهرست/ابطال نشست یک Service کوچک `UserSessionService` دارد تا scope مالکیت در یک محل اعمال شود؛ CRUD سادهٔ کاربر طبق الگوی CRUD فعلی در Controller و Form Request انجام می‌شود.

## وضعیت سیاست‌ها و ریسک‌های امنیتی

- `config/sanctum.php`، `expiration = null` دارد؛ توکن‌ها expiration سراسری ندارند. `expires_at` اختصاصی هر توکن همچنان توسط Sanctum بررسی می‌شود؛ تست درخواست واقعی با توکن منقضی 401 گرفت.
- اعتبارسنجی/تست نشان می‌دهد خروج جاری، ابطال یک token، خروج همه، عدم دسترسی به نشست مالک دیگر و رد token منقضی عمل می‌کنند.
- کد پکیج نصب‌شده فرمان `sanctum:prune-expired` را دارد؛ زمان‌بندی خودکار برای پاک‌سازی توکن‌ها در پروژه تنظیم نشده است. توکن‌های بدون تاریخ انقضا تا revoke دستی باقی می‌مانند.
- تغییر رمز توسط مدیر، حذف حساب، فعال/غیرفعال‌سازی حساب و سیاست ویرایش/حفاظت از حساب‌های مدیر، مصوبه ندارند؛ endpointی برای آن‌ها اضافه نشد. حداقل طول ۱۲ برای ساخت حساب از فرمان موجود ساخت مدیر پیروی می‌کند.
- ساختار Role & Permission، Guard، migrationها و مجوزهای Spatie تغییر نکردند؛ permission جدید یا Authorization موازی ایجاد نشد. دسترسی همچنان با نقش `admin` کنترل می‌شود.
- حساب‌های ساخته‌شده از API بدون role هستند؛ API انتساب role/permission ندارد. مالک باید سیاست مدیریت حساب مدیران و حساب‌های غیرفعال/حذف‌شده را در صورت نیاز تعیین کند.
- آزمون نشتی رمز/توکن، جلوگیری از ارتقای نقش، مالکیت نشست و hash رمز انجام شد. احراز هویت دومرحله‌ای، reset password و revocation خودکار پس از تغییر رمز وجود ندارد و خارج از این مرحله باقی ماندند.

## فایل‌های ایجادشده و تغییرکرده

ایجادشده:

- `app/Http/Controllers/Api/V1/Admin/UserController.php`
- `app/Http/Requests/AdminUserIndexRequest.php`
- `app/Http/Requests/AdminUserRequest.php`
- `app/Http/Resources/SessionResource.php`
- `app/Services/UserSessionService.php`
- `tests/Feature/AdminUserSessionManagementTest.php`
- هفت route doc مستقل برای فهرست/جزئیات/ایجاد/ویرایش کاربران و فهرست/ابطال نشست و خروج همه در `docs/routes/`
- `PHASE-05-USERS-AUTH-SESSIONS.md`

تغییریافته:

- `routes/api/v1.php`: هفت route جدید.
- `app/Http/Controllers/Api/V1/Admin/AuthController.php`: سه عملیات نشست.
- `docs/routes/api-v1-admin-auth-logout.md`: تفکیک رفتار خروج جاری از خروج همه.
- `docs/routes/README.md`: جدول ۷۶ route.
- `docs/API.md`, `docs/API-CONVENTIONS.md`: قرارداد، ورودی‌ها، pagination و schema Resource.
- `DECISIONS.md`, `IMPLEMENTATION-STATUS.md`: سیاست‌های ثبت‌شده و وضعیت/نتیجهٔ تست جاری.

هیچ Model، Migration، فایل تنظیمات، وابستگی، composer manifest/lock یا دیتابیسی تغییر نکرد. تغییرات پیشین مالک حفظ شدند؛ stage، commit یا deploy انجام نشد.

## مستندات Route

برای هر route جدید صفحهٔ Markdown مستقل وجود دارد:

- `docs/routes/api-v1-admin-users-index.md`
- `docs/routes/api-v1-admin-users-store.md`
- `docs/routes/api-v1-admin-users-show.md`
- `docs/routes/api-v1-admin-users-update.md`
- `docs/routes/api-v1-admin-auth-sessions-index.md`
- `docs/routes/api-v1-admin-auth-sessions-destroy.md`
- `docs/routes/api-v1-admin-auth-logout-all.md`

نمونهٔ پاسخ‌ها مطابق کلیدهای واقعی Resource هستند. نمونه‌های paginator ساختار واقعی Laravel شامل `data`, `links`, `meta`, `message` را نشان می‌دهند. فایل‌ها Swagger، OpenAPI یا Postman نیستند.

## تست‌ها و بررسی‌ها

تست جدید `tests/Feature/AdminUserSessionManagementTest.php` شامل ۸ تست و ۹۸ assertion است. پوشش:

- جست‌وجو، صفحه‌بندی، show/create/update، ایمیل تکراری، ورودی نامعتبر، hash گذرواژه و حفظ فیلد ارسال‌نشده.
- عدم افشای فیلدهای حساس و رد تلاش role/password.
- جلوگیری از دسترسی کاربر غیرمدیر.
- درخواست‌های واقعی با Bearer: فهرست نشست، علامت‌گذاری current، ابطال یک نشست، رد token پس از revoke، خروج همه و عدم اعتبار tokenهای حذف‌شده.
- عدم مشاهده/ابطال نشست کاربر دیگر و رد توکن منقضی.

نتیجهٔ suite کامل: **۶۳ تست؛ ۶۰ موفق؛ ۰ ناموفق؛ ۳ skipped؛ ۸۳۰ assertion**. تست‌ها از SQLite `:memory:` و Storage موقت مستقل Phase 03 استفاده کردند؛ هیچ Migration اجرا نشد. برای اجرای نهایی، فایل خالی و موقت `.env.testing` به‌علت نبود فایل env محلی ساخته و بلافاصله پاک شد؛ هیچ رمز یا setting محرمانه‌ای در آن نبود و `Test-Path .env.testing` پس از اجرا false بود. اجرای PHP بومی بدون آن فایل warningهای phpdotenv در نبود `.env` می‌داد؛ نتیجهٔ نهایی فوق از اجرای پاک تست env به‌دست آمده است.

Routeهای runtime با `artisan route:list --path=api/v1 --json` شمرده شدند: ۷۶؛ فایل‌های مستقل `docs/routes/api-*.md`: ۷۶؛ ردیف‌های فهرست‌شده در `docs/routes/README.md`: ۷۶. فایل‌های PHP جدید/تغییریافته lint شدند.

## موارد تأییدنشده و تحویل

- Runtime تست PHP: `8.4.22`; PHP واقعی `8.3` در این محیط در دسترس نبود. سازگاری اجرایی PHP 8.3 تأیید نمی‌شود.
- MySQL آزمایشی تأییدشده در دسترس نیست؛ اتصال MySQL یا migration انجام نشد. موفقیت SQLite به معنی تأیید MySQL نیست.
- سه تست رسانه‌ای MP4/WebM و OGG صوتی از Phase 01 همچنان skipped هستند.
- مدت اعتبار کلی Bearer token، سیاست تغییر رمز و ابطال نشست‌ها پس از آن، مدیریت حساب مدیران، حذف/غیرفعال‌سازی کاربر و زمان‌بندی پاک‌سازی توکن منقضی برای تصمیم مالک باز می‌مانند.
- `git diff --check`: موفق و بدون خروجی.

Phase 05 پایان یافت. Phase 06 شروع نشده و برای ادامه به تأیید مالک نیاز دارد.
