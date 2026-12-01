# گزارش نتیجهٔ Phase 02-B — سازگاری وابستگی‌ها با PHP 8.3

## خلاصهٔ اجرا

قید PHP پروژه روی `^8.3` و Laravel روی `^13.0` حفظ شد. Composer برای حل وابستگی‌ها به PHP `8.3.0` مقید شد و `ext-gd` به نیازمندی‌های پروژه افزوده شد؛ اعتبارسنجی محتوای تصاویر Phase 01 از GD استفاده می‌کند. پس از dry-run و audit روی lock موقت، اصلاح هدفمند Composer اجرا شد.

هیچ وابستگی اصلی حذف یا با پکیج دیگری جایگزین نشد. Laravel، Sanctum، Spatie Permission و Media Library در همان نسخه‌های قبلی باقی ماندند. lock جدید هیچ blocker اعلام‌شده‌ای برای PHP 8.3 ندارد و Composer Audit پاک است. با این حال فقط PHP 8.4.22 در محیط موجود بود؛ بنابراین اجرای واقعی PHP 8.3 هنوز **UNVERIFIED** است.

Migration اجرا نشد، دیتابیسی تغییر نکرد، `.env` ساخته نشد و تغییر سورس تجاری انجام نشد. Composer scriptها برای جلوگیری از اجرای publish ضمنی با `--no-scripts` غیرفعال شدند؛ سپس فقط `artisan package:discover` به‌صورت صریح و با تنظیم SQLite حافظه‌ای اجرا شد. `vendor:publish` اجرا نشد.

## محیط، پشتیبان و بازگشت

- PHP موجود: `8.4.22`; فقط همین نسخه در PATH و پوشهٔ runtime محیط پیدا شد. PHP 8.3 مستقل موجود نبود.
- Composer موجود: `2.10.3`.
- پیش از تغییر، وضعیت Git ثبت شد و نسخهٔ موقت قابل‌بازگشت از `composer.json`، `composer.lock` و فهرست lock در پوشهٔ موقت زیر تهیه شد:
  `C:\Users\Mr\AppData\Local\Temp\hotel-phase02b-742678ef7bdc42bc8a2b214b7fa82a5c`
- snapshot شامل وضعیت Git پیش از تغییر نیز هست. تغییرات Commit‌نشدهٔ موجود پیش از Phase 02-B حفظ شدند؛ `git reset`, `checkout` یا commit اجرا نشد.

روش Rollback، در صورت نیاز: نسخه‌های `composer.json` و `composer.lock` را از پوشهٔ snapshot بالا به ریشهٔ `basicStructure` برگردانید، سپس `composer install --no-scripts` را اجرا کنید تا `vendor` از lock قبلی بازسازی شود. این روش فایل‌های کد و مستندات دیگر را دست نمی‌زند.

## تغییر فایل‌های Composer

در `composer.json`:

- `require.php` همچنان `^8.3` است.
- `config.platform.php` برابر `8.3.0` شد تا resolutionهای بعدی با حداقل نسخهٔ هدف سازگار بمانند.
- `ext-gd: *` به requirements اضافه شد؛ این declaration نصب extension نیست، runtimeهای هدف باید GD را فعال داشته باشند.
- constraint لاراول و نسخهٔ Major هیچ پکیجی تغییر نکرد.

در `composer.lock`، resolution هدفمند با ۲۰ downgrade، ۲ پکیج افزوده و ۱ پکیج حذف‌شده انجام شد. تفاوت‌ها دقیقاً با dry-run و حل موقت Phase 02 منطبق بود: **۲۳ package operation، شامل ۲۰ تغییر نسخه، ۲ افزودن و ۱ حذف**. تعداد lock از ۱۲۴ به ۱۲۵ رسید: production از ۸۷ به ۸۸ و dev برابر ۳۷ باقی ماند.

## فهرست نسخه‌های تغییرکرده

| Package | نسخهٔ قبل | نسخهٔ جدید | PHP موردنیاز نسخهٔ جدید | دلیل تغییر | ریسک/پیگیری |
|---|---:|---:|---|---|---|
| `spatie/image` | 3.9.10 | 3.9.7 | `^8.2` | وابستگی Media Library بود و نسخهٔ قفل‌شده PHP 8.4 می‌خواست. | متوسط؛ آزمون پردازش تصویر اجرا شد، اما تبدیل‌ها و عملکردهای رسانه‌ای گسترده‌تر باید در regressionهای بعدی پوشش داده شوند. |
| `spatie/laravel-query-builder` | 7.3.9 | 7.3.5 | `^8.3` | constraint نسخهٔ قبلی `^8.4` بود؛ 7.3.5 با Laravel 13 و PHP 8.3 سازگار است. | بالا؛ اصلاح hardening ورودی‌های 7.3.7 در 7.3.5 نیست. در سورس فعلی فقط Repository پایه و interface آن type-hint دارند و Controllerهای API از آن استفاده نمی‌کنند؛ تا بررسی/ارتقای امن‌تر، برای ورودی کنترل‌نشده به آن تکیه نشود. |
| `spatie/laravel-ignition` | 2.13.0 | 2.12.1 | `^8.2` | پکیج dev قبلی PHP 8.4 می‌خواست. | پایین برای production، متوسط برای محیط توسعه؛ صفحهٔ debug در PHP 8.3 واقعی بررسی نشده است. |
| `symfony/clock` | 8.2.0 | 7.4.21 | `>=8.2` | سری 8.2 حداقل PHP 8.4.1 می‌خواست؛ سری 7.4 با Laravel 13 و platform 8.3 حل شد. | متوسط؛ رفتار زمان/Carbon در اجرای واقعی 8.3 پوشش داده نشده است. |
| `symfony/console` | 8.2.0 | 7.4.24 | `>=8.2` | رفع شرط PHP نامعتبر lock. | متوسط؛ Artisan و commandها روی 8.4 smoke شدند، نه روی 8.3. |
| `symfony/css-selector` | 8.2.0 | 7.4.22 | `>=8.2` | رفع شرط PHP نامعتبر lock. | پایین تا متوسط؛ قابلیت‌های view/email استفاده‌شده در برنامه جداگانه تست نشده‌اند. |
| `symfony/error-handler` | 8.2.0 | 7.4.22 | `>=8.2` | رفع شرط PHP نامعتبر lock. | متوسط؛ خطاها و route bootstrap روی PHP 8.4 بررسی شدند. |
| `symfony/event-dispatcher` | 8.2.0 | 7.4.17 | `>=8.2` | رفع شرط PHP نامعتبر lock. | پایین تا متوسط؛ eventهای دامنه regression مستقل ندارند. |
| `symfony/finder` | 8.2.0 | 7.4.25 | `>=8.2` | رفع شرط PHP نامعتبر lock. | پایین تا متوسط؛ Artisan route listing موفق بود. |
| `symfony/http-foundation` | 8.2.0 | 7.4.25 | `>=8.2` | رفع شرط PHP نامعتبر lock. | متوسط؛ درخواست‌های آپلود Phase 01 تست شدند؛ اجرای PHP 8.3 باز است. |
| `symfony/http-kernel` | 8.2.0 | 7.4.25 | `>=8.2` | رفع شرط PHP نامعتبر lock. | متوسط؛ route dispatch و suite تست روی 8.4 موفق بودند. |
| `symfony/mailer` | 8.2.0 | 7.4.24 | `>=8.2` | رفع شرط PHP نامعتبر lock. | پایین تا متوسط؛ مسیر ارسال ایمیل در این مرحله استفاده نشد. |
| `symfony/mime` | 8.2.0 | 7.4.24 | `>=8.2` | رفع شرط PHP نامعتبر lock. | متوسط؛ مسیر MIME رسانه در تست‌های Phase 01 پوشش دارد؛ PHP 8.3 واقعی هنوز تست نشده است. |
| `symfony/process` | 8.2.0 | 7.4.24 | `>=8.2` | رفع شرط PHP نامعتبر lock. | پایین تا متوسط؛ تست ویدیو به علت نبود ffmpeg واقعی skip شد. |
| `symfony/routing` | 8.2.0 | 7.4.24 | `>=8.2` | رفع شرط PHP نامعتبر lock. | متوسط؛ فهرست ۷۴ route بدون خطا تولید شد. |
| `symfony/string` | 8.2.0 | 7.4.25 | `>=8.2` | رفع شرط PHP نامعتبر lock. | پایین تا متوسط؛ validation و پردازش‌های متنی در suite فعلی محدودند. |
| `symfony/translation` | 8.2.0 | 7.4.24 | `>=8.2` | رفع شرط PHP نامعتبر lock. | پایین تا متوسط؛ خطاهای validation در تست‌های موجود بررسی شدند. |
| `symfony/uid` | 8.2.0 | 7.4.21 | `>=8.2` | رفع شرط PHP نامعتبر lock. | پایین؛ تولید UUID در upload test موفق بود. |
| `symfony/var-dumper` | 8.2.0 | 7.4.24 | `>=8.2` | رفع شرط PHP نامعتبر lock. | پایین تا متوسط؛ رفتار debug روی PHP 8.3 واقعی بررسی نشده است. |
| `symfony/yaml` | 8.2.0 | 7.4.25 | `>=8.2` | وابستگی dev از Sail؛ نسخهٔ قبلی حداقل PHP 8.4.1 می‌خواست. | پایین؛ بخش dev است و commandهای YAML/Sail به‌طور اختصاصی تست نشدند. |
| `symfony/polyfill-php83` | — | 1.43.0 | `>=7.2` | وابستگی افزوده‌شده توسط resolution جدید Symfony. | پایین؛ polyfill است و رفتار برنامه تغییر نکرده است. |
| `symfony/polyfill-uuid` | — | 1.43.0 | `>=7.2` | وابستگی افزوده‌شده توسط resolution جدید Symfony. | پایین؛ polyfill است و رفتار برنامه تغییر نکرده است. |
| `symfony/polyfill-deepclone` | 1.43.2 | — | — | در graph جدید دیگر لازم نبود و Composer حذفش کرد. | پایین؛ هیچ قابلیت مستقیم پروژه‌ای به آن متکی نیست. |

| Package اصلی | نسخهٔ قبل | نسخهٔ جدید | نتیجه |
|---|---:|---:|---|
| `laravel/framework` | 13.44.1 | 13.44.1 | Major Laravel 13 حفظ شد. |
| `laravel/sanctum` | 4.5.0 | 4.5.0 | احراز هویت Sanctum حفظ شد. |
| `spatie/laravel-permission` | 8.5.1 | 8.5.1 | Role & Permission حفظ شد. |
| `spatie/laravel-medialibrary` | 11.23.14 | 11.23.14 | Media Library حفظ شد؛ فقط `spatie/image` به نسخهٔ سازگار رفت. |

## نتیجهٔ بررسی‌ها

| فرمان/بررسی | نتیجه | Exit code |
|---|---|---:|
| Dry-run محدود با PHP platform `8.3.0` | ۲ نصب، ۲۰ به‌روزرسانی، ۱ حذف؛ package اصلی Laravel تغییر نکرد | 0 |
| `composer validate --strict` پس از بازسازی lock | `composer.json` و lock معتبر و هماهنگ | 0 |
| `composer prohibits php 8.3.0 --locked --tree` | «There is no installed package depending on php in versions not matching 8.3.0»؛ blocker یافت نشد | 0 |
| `composer audit --locked` | هیچ advisory شناخته‌شده‌ای در lock گزارش نشد | 0 |
| `composer audit --locked --no-dev` | هیچ advisory برای وابستگی‌های production گزارش نشد | 0 |
| `composer check-platform-reqs --lock` | موفق روی runtime واقعی PHP 8.4.22، شامل `ext-gd` | 0 |
| `composer check-platform-reqs --lock --no-dev` | موفق روی runtime واقعی PHP 8.4.22 | 0 |
| `composer check-platform-reqs` و `--no-dev` | وابستگی‌های نصب‌شده موفق روی PHP 8.4.22 | 0 |
| `php artisan package:discover --ansi` | موفق؛ با SQLite حافظه‌ای، migration اجرا نشد | 0 |
| `php artisan --version` | Laravel Framework `13.44.1` | 0 |
| `php artisan route:list --json` | موفق؛ ۷۴ route | 0 |
| PHPUnit کل suite (`--testdox --no-coverage`) | ۲۰ تست، ۱۷ موفق، ۳ skipped، ۱۳۷ assertion | 0 |
| `git diff --check` | بدون خطای whitespace | 0 |

`composer check-platform-reqs`، چه با lock چه با `vendor`، runtime واقعی را می‌سنجد؛ بنابراین موفقیت آن در این محیط اثبات PHP 8.3 نیست. فرمان آزمایشی `composer prohibits ... --no-dev` پشتیبانی نمی‌شود (exit 1، چون این option برای `prohibits` وجود ندارد). بررسی full-lock موفق است و تفکیک production/dev با `audit --no-dev` و `check-platform-reqs --no-dev` انجام شد.

فرمان `composer validate --strict` یک بار بلافاصله پس از تغییر `composer.json` و پیش از بازسازی lock با exit 2 هشدار stale lock داد؛ پس از update هدفمند موفق شد. این وضعیت موقت با نوشتن lock هماهنگ رفع شد.

## تست Regression و ایمنی دیتابیس

تست‌ها با `DB_CONNECTION=sqlite` و `DB_DATABASE=:memory:`، cache/session آرایه‌ای، queue همگام و یک `APP_KEY` تصادفیِ فقط-در-حافظه اجرا شدند. هیچ `.env` ساخته نشد. تست Phase 01 خودش schema محدود را با `Schema::create` در SQLite حافظه‌ای می‌سازد؛ migration اجرا نمی‌کند. فایل‌های رسانه از disk آزمایشی موقت استفاده کردند.

نتیجهٔ تست امنیت رسانه با baseline گزارش Phase 01 سازگار است: **۱۵ تست موفق، ۳ skipped، ۱۳۵ assertion**. دو تست نمونهٔ موجود نیز موفق شدند؛ در نتیجه کل suite **۱۷ موفق، ۳ skipped، ۱۳۷ assertion** دارد. تست نخستِ suite به‌علت نبود APP_KEY در محیط، خطای محیطی داد؛ اجرای مجدد با کلید تصادفی فقط در process موفق شد و هیچ کلیدی روی دیسک نوشته نشد.

سه تست skipped همان سناریوهای ویدیوی واقعی‌اند: ویدیوی معتبر کوچک‌تر از ۲۰ MiB، ویدیوی واقعی بزرگ‌تر از ۲۰ MiB و فایل صوتی واقعی OGG. ffmpeg یا fixture واقعی OGG در محیط حاضر نبود؛ این سناریوها موفق اعلام نشده‌اند و پیش از handoff ماژول ویدیو باید دوباره اجرا شوند. همهٔ سناریوهای اجرایی تصویر، فایل جعلی/خراب، سقف ۴ MiB، نام UUID، احراز هویت/نقش، هتل نامعتبر و عدم ذخیرهٔ فایل ردشده موفق شدند.

پیش از Artisan/test بررسی شد: `.env` وجود ندارد، مسیرهای database/cache/queue بررسی شدند، و تست رسانه SQLite حافظه‌ای را الزام می‌کند و schema را دستی می‌سازد. hookهای مربوط به update در Composer عبارت‌اند از `post-autoload-dump` (اجرای `package:discover`) و `post-update-cmd` (اجرای `vendor:publish --tag=laravel-assets --force`); hookهای `post-root-package-install` و `post-create-project-cmd` نیز به‌ترتیب `.env` نمونه می‌سازند و کلید برنامه تولید می‌کنند. هیچ‌یک migration اجرا نمی‌کند. برای update از `--no-scripts` استفاده شد؛ سپس `package:discover` صریح با SQLite حافظه‌ای اجرا شد. `vendor:publish` و hookهای ساخت پروژه اجرا نشدند تا `.env`/کلید فرضی ساخته یا assets برنامه با force بازنویسی نشوند. تست‌ها نیز با SQLite حافظه‌ای بودند؛ اتصال به MySQL رخ نداد.

## وضعیت معیارهای پذیرش و کارهای باز

- Laravel همچنان `13.44.1` و constraint آن `^13.0` است؛ PHP هدف همچنان `^8.3` است.
- در lock جدید blocker ناسازگار با PHP `8.3.0` باقی نمانده و پکیج اصلی جدیدی به `^8.4` نیاز ندارد.
- Security Audit روی lock کامل و production پاک است.
- Sanctum، Permission و Media Library حفظ شدند؛ آزمون‌های موجود Phase 01 regression نشان ندادند.
- هیچ migration یا تغییر دیتابیس انجام نشد؛ تغییرات برنامه به Composer و دو گزارش وضعیت محدود ماند.
- اجرای تمیز روی PHP 8.3 واقعی هنوز باز است، چون runtime در این محیط موجود نیست. برای پذیرش نهایی، روی PHP 8.3 واقعی نصب از lock، `check-platform-reqs`, suite و `composer audit` را اجرا کنید.
- تصمیم Query Builder: نسخهٔ 7.3.5 برای PHP 8.3 لازم شد. این نسخه hardening انتشارهای 7.3.6/7.3.7 را ندارد؛ تا ارزیابی گزینهٔ سازگارتر، package در مسیر ورودی کاربر به کار نرود. نسخهٔ Laravel یا PHP برای رفع این مورد تغییر داده نشد.
- سه تست رسانه‌ای skipped در بالا همچنان بازند.

## فایل‌های تغییرکرده در این مرحله

- `composer.json`
- `composer.lock`
- `IMPLEMENTATION-STATUS.md`
- `DECISIONS.md`
- `PHASE-02B-PHP-COMPATIBILITY-RESULT.md` (این گزارش)

فایل‌های قبلاً تغییرکرده در working tree حفظ شدند و به این مرحله نسبت داده نمی‌شوند. Commit یا Deploy انجام نشد.
