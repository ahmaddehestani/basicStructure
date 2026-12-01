# گزارش Phase 02 — سازگاری وابستگی‌ها با PHP 8.3

## نتیجهٔ اجرایی

هدف مصوب **PHP 8.3 و Laravel 13** قابل حفظ است؛ حل آزمایشی Composer در محیط موقت مستقل، مجموعه‌ای سازگار را پیدا کرد. مشکل از constraint اصلی Laravel نیست: Composer روی میزبان PHP 8.4.22 جدیدترین نسخه‌های مجاز را انتخاب کرده و به‌علت نبود `config.platform.php` در `composer.json`، lock شامل پکیج‌هایی شده که PHP 8.4.0 یا 8.4.1 می‌خواهند.

هیچ فایل پروژه‌ای به جز این گزارش تغییر نکرده است. `composer.json`, `composer.lock`, سورس، migration، تنظیمات و دیتابیس دست‌نخورده‌اند. وابستگی‌ها در پروژه نصب/حذف/به‌روزرسانی نشدند. Dry-run فقط در پوشهٔ موقت انجام و آن پوشه پس از اتمام پاک شد.

## محیط و فرمان‌های اجراشده

| بررسی | نتیجه |
|---|---|
| PHP محیط | `8.4.22`; PHP واقعی 8.3 در PATH/محیط جاری پیدا نشد |
| Composer | `2.10.3` |
| Laravel نصب‌شده | `13.44.1`; constraint ریشه `^13.0` |
| تعداد lock | ۱۲۴ پکیج: ۸۷ در بخش production و ۳۷ در بخش dev |
| `composer validate --no-check-publish --no-ansi` | موفق؛ composer.json معتبر |
| `composer prohibits php 8.3.0 --locked` | exit code 1 و ۲۰ مورد ناسازگار (فهرست کامل در جدول پایین) |
| `composer show --locked --format=json` | فهرست lock خوانده شد |
| `composer audit --locked --no-ansi` | «No security vulnerability advisories found» برای lock فعلی |
| `composer check-platform-reqs --lock` | روی PHP 8.4.22 موفق؛ PHP 8.3 را اثبات نمی‌کند |
| `composer check-platform-reqs --lock --no-dev` | روی PHP 8.4.22 موفق |
| `composer check-platform-reqs` و `--no-dev` | وابستگی‌های نصب‌شده روی PHP 8.4.22 موفق |
| `php artisan --version` | Laravel Framework `13.44.1` |
| `php artisan route:list --path=api` | ۶۹ route؛ خواندن فهرست، تغییری نداد |

فرمان درخت کامل `composer prohibits php 8.3.0 --locked --tree` خروجی بسیار طولانی تولید کرد؛ برای شمارش تمیز، همان بررسی بدون `--tree` نیز اجرا و همهٔ ۲۰ مورد آن استخراج شد. دستورهای platform بالا همگی PHP فعلی 8.4.22 را مشاهده می‌کردند؛ اجرای موفق آن‌ها به معنی سازگاری با 8.3 نیست.

## ناسازگاری‌های lock و گزینهٔ سازگار

درخت وابستگی و platform metadata lock به این نتیجه رسیدند. Symfony 8.2 در این lock حداقل `PHP >=8.4.1` می‌خواهد. جدول dry-run ستون Proposed Version را فقط به‌عنوان **نامزد حل** نشان می‌دهد، نه نسخهٔ تأییدشده برای انتشار.

| Package | Current Version | PHP Requirement فعلی | Proposed Version در targeted dry-run | نوع | ریسک/یادداشت |
|---|---:|---|---:|---|---|
| `spatie/image` | 3.9.10 | `^8.4` | 3.9.7 | Production، غیرمستقیم از Media Library | متوسط؛ پایین‌آوردن patch در پردازش/تبدیل تصویر regression لازم دارد. نامزد 3.9.7 PHP `^8.2` می‌خواهد و با constraint فعلی Media Library `^3.3.2` سازگار است. |
| `spatie/laravel-query-builder` | 7.3.9 | `^8.4` | 7.3.5 | Production، مستقیم | **متوسط رو به بالا**؛ 7.3.5 PHP `^8.3` و Illuminate 12/13 را می‌پذیرد. نسخهٔ 7.3.6 حداقل PHP را به 8.4 افزایش داده و 7.3.7 اصلاحاتی برای ورودی‌های آرایه‌ای/مدل ناقص افزوده است. قبل از pin کردن، مالک باید بپذیرد که روی PHP 8.3 این اصلاحات بعدی در دسترس نیستند یا برای مصرف این package تصمیم دیگری بگیرد. در سورس فعلی فقط Repository پایه و interface آن type-hint دارند؛ کنترلرهای API از این Repository استفاده نمی‌کنند. |
| `symfony/clock` | 8.2.0 | `>=8.4.1` | 7.4.21 | Production، غیرمستقیم | متوسط؛ نسخهٔ شاخهٔ 7.4 و مجاز در زنجیرهٔ Laravel/Carbon؛ regression زمان/Carbon لازم است. |
| `symfony/console` | 8.2.0 | `>=8.4.1` | 7.4.24 | Production، غیرمستقیم | متوسط؛ در Artisan، commandها و Sanctum اثر دارد؛ route/Artisan smoke test لازم است. |
| `symfony/css-selector` | 8.2.0 | `>=8.4.1` | 7.4.22 | Production، غیرمستقیم | پایین تا متوسط؛ زنجیرهٔ HTML/style؛ smoke test ایمیل/view در صورت استفاده. |
| `symfony/error-handler` | 8.2.0 | `>=8.4.1` | 7.4.22 | Production، غیرمستقیم | متوسط؛ مسیر exception و پاسخ خطای API regression شود. |
| `symfony/event-dispatcher` | 8.2.0 | `>=8.4.1` | 7.4.17 | Production، غیرمستقیم | پایین تا متوسط؛ dispatch/listenerهای framework regression شوند. |
| `symfony/finder` | 8.2.0 | `>=8.4.1` | 7.4.25 | Production، غیرمستقیم | پایین تا متوسط؛ file discovery/commands را smoke test کنید. |
| `symfony/http-foundation` | 8.2.0 | `>=8.4.1` | 7.4.25 | Production، غیرمستقیم | متوسط؛ HTTP request/response و multipart upload مخصوصاً Phase 01 regression شوند. |
| `symfony/http-kernel` | 8.2.0 | `>=8.4.1` | 7.4.25 | Production، غیرمستقیم | متوسط؛ middleware، exception و route dispatch regression شوند. |
| `symfony/mailer` | 8.2.0 | `>=8.4.1` | 7.4.24 | Production، غیرمستقیم | پایین تا متوسط؛ ارسال ایمیل در صورت فعال بودن smoke test شود. |
| `symfony/mime` | 8.2.0 | `>=8.4.1` | 7.4.24 | Production، غیرمستقیم | متوسط؛ MIME تشخیص آپلود و ایمیل regression شود. |
| `symfony/process` | 8.2.0 | `>=8.4.1` | 7.4.24 | Production، غیرمستقیم | پایین تا متوسط؛ Media Library/image optimizer و process invocation regression شود. |
| `symfony/routing` | 8.2.0 | `>=8.4.1` | 7.4.24 | Production، غیرمستقیم | متوسط؛ همهٔ routeها و bindingها regression شوند. |
| `symfony/string` | 8.2.0 | `>=8.4.1` | 7.4.25 | Production، غیرمستقیم | پایین تا متوسط؛ validation/slug/string handling regression شود. |
| `symfony/translation` | 8.2.0 | `>=8.4.1` | 7.4.24 | Production، غیرمستقیم | پایین تا متوسط؛ زبان تک‌زبانه است اما پاسخ validation/translation framework regression شود. |
| `symfony/uid` | 8.2.0 | `>=8.4.1` | 7.4.21 | Production، غیرمستقیم | پایین؛ UUID generation/serialization smoke test شود. |
| `symfony/var-dumper` | 8.2.0 | `>=8.4.1` | 7.4.24 | Production، غیرمستقیم | پایین تا متوسط؛ error/debug output regression شود. |
| `spatie/laravel-ignition` | 2.13.0 | `^8.4` | 2.12.1 | Development، مستقیم `require-dev` | پایین برای production، متوسط برای dev؛ نامزد 2.12.1 PHP `^8.2` و Illuminate 13 و Symfony 7.4 را می‌پذیرد؛ صفحهٔ exception/debug را بررسی کنید. |
| `symfony/yaml` | 8.2.0 | `>=8.4.1` | 7.4.25 | Development، غیرمستقیم از Laravel Sail | پایین تا متوسط؛ فقط ابزار dev؛ commandهای Sail/YAML را بررسی کنید. |

تمام ۱۷ پکیج Symfony 8.2 توسط Composer 8.3 ناسازگار گزارش شدند. نسخه‌های 7.4 پیشنهادی از solver روی platform 8.3 عبور کردند و Laravel 13 اجازهٔ شاخهٔ Symfony `^7.4` را در constraintها می‌دهد. Symfony 7.4.24/7.4.25 پس از patchهای امنیتی 25 تا 27 نوامبر 2026 منتشر شده‌اند؛ با این حال audit نهایی candidate lock همچنان لازم است.

### زنجیرهٔ ایجاد تعارض

- ریشهٔ پروژه فقط `php: ^8.3` می‌گوید و در `config` مقدار `platform.php` ندارد. Composer روی میزبان 8.4.22 حل کرده است.
- پکیج مستقیم `spatie/laravel-query-builder ^7.0` به 7.3.9 رسیده؛ خود نسخهٔ 7.3.9 `^8.4` می‌خواهد.
- `spatie/laravel-medialibrary 11.23.14` به `spatie/image ^3.3.2` وابسته است؛ Composer جدیدترین image یعنی 3.9.10 را گرفته که `^8.4` می‌خواهد.
- Laravel 13.44.1، Carbon و دیگر والدها Symfony `^7.4 | ^8.0` را مجاز می‌گذارند؛ Composer روی PHP 8.4، سری Symfony 8.2 را انتخاب کرده است. برای Laravel13 و PHP8.3 سری 7.4 مجاز و در dry-run حل شد.
- `spatie/laravel-ignition ^2.0` در `require-dev` به 2.13.0 رسیده که `^8.4` می‌خواهد.
- `laravel/sail` از `require-dev` والد `symfony/yaml` است و با constraint `^7 | ^8` نسخهٔ 8.2 گرفته است.

## پکیج‌های اصلی که سازگارند

| Package | Locked version | PHP constraint در lock | وضعیت |
|---|---:|---|---|
| `laravel/framework` | 13.44.1 | `^8.3` | سازگار؛ dry-run محدود نسخهٔ فعلی 13.44.1 را حفظ کرد. |
| `laravel/sanctum` | 4.5.0 | `^8.2`; Illuminate 12/13 | سازگار؛ تغییر نمی‌کند. |
| `spatie/laravel-permission` | 8.5.1 | `^8.3`; Illuminate 12/13 | سازگار؛ تغییر نمی‌کند. ساختار role/permission هم خارج از scope است. |
| `spatie/laravel-medialibrary` | 11.23.14 | `^8.2`; Illuminate 12/13 | سازگار؛ نسخهٔ اصلی تغییر نمی‌کند، فقط وابستگی `spatie/image` در dry-run پایین می‌آید. |
| `phpunit/phpunit` | 12.5.45 | `>=8.3` | با PHP هدف سازگار؛ روی PHP8.3 واقعی هنوز اجرا نشده است. |
| `laravel/sail` | 1.71.0 | `^8.2`; Illuminate 12/13 | خود Sail سازگار است؛ وابستگی dev آن `symfony/yaml` ناسازگار lock شده است. |

از میان پکیج‌های مستقیم production تنها `spatie/laravel-query-builder` محدودیت PHP8.4 دارد؛ بقیهٔ مستقیم‌های `guzzle`, `framework`, `sanctum`, `tinker`, `media-library`, `permission` با PHP8.3 solver سازگارند. مستقیم ناسازگار dev، `spatie/laravel-ignition` است.

## Dry-run مستقل

دو solver dry-run در پوشه‌های یکتای `%TEMP%` اجرا شدند. در نسخهٔ هدفی که فقط packageهای ناسازگار و Symfony را برای update معرفی می‌کرد و `--with-dependencies` داشت، نتیجه:

- ۲۰ update، ۲ install، ۱ removal در lock شبیه‌سازی‌شده.
- نسخه‌های پیشنهادی جدول بالا انتخاب شدند.
- `laravel/framework 13.44.1`, `sanctum 4.5.0`, `spatie/laravel-permission 8.5.1`, `spatie/laravel-medialibrary 11.23.14` حفظ شدند؛ تغییر Laravel به نسخهٔ اصلی دیگر نیاز نیست.
- `symfony/polyfill-php83` و `symfony/polyfill-uuid` افزوده و `symfony/polyfill-deepclone` حذف می‌شدند.
- در dry-run گسترده‌تر با `--with-all-dependencies` Composer به‌صورت غیرضروری چند update patch دیگر و Laravel `13.45.0` هم پیشنهاد می‌کرد؛ آن مسیر برای برنامهٔ کم‌تغییر انتخاب نشده است.

این خروجی فقط سازگاری متادیتای dependency solver با platform `8.3.0` را نشان می‌دهد. نه lock موقت نگه داشته شد، نه package نصب شد، و نه اجرای برنامه با PHP8.3 اثبات شد.

## تغییرهای پیشنهادی پس از تأیید

### `composer.json`

1. افزودن `config.platform.php: "8.3.0"` برای اینکه updateهای بعدی از حد پایینِ نسخهٔ مصوب فراتر نروند. این مقدار جای اجرای واقعی روی PHP8.3 را نمی‌گیرد و به Global Composer دست نمی‌زند.
2. افزودن `ext-gd: "*"` به `require` production. کد Phase 01 از `imagecreatefromstring` و `imagedestroy` استفاده می‌کند و تست واقعی PNG/JPEG/WebP نیز GD لازم دارد؛ Composer فعلی این extension را در platform requirements الزام نمی‌کند. PHP فعلی GD دارد؛ وجود آن روی runtime PHP8.3 استقرار تأیید نشده. `ext-fileinfo` در requirements فعلی از وابستگی‌ها الزام شده است.
3. constraint اصلی `php: ^8.3` و `laravel/framework: ^13.0` حفظ شود؛ تغییر target یا نسخهٔ اصلی Laravel لازم نیست.

### `composer.lock`

بازحل هدفمند با PHP platform 8.3: نسخه‌های Proposed در جدول، dependencyهای لازم Symfony 7.4، polyfillهای ذکرشده و hash متناسب با تغییر config/ext. lock را update کلی نکنید؛ تغییرات نامرتبطی را که dry-run گسترده پیشنهاد می‌کند وارد نکنید.

## ارزیابی آسیب‌پذیری و ریسک

- Audit رسمی Composer روی lock فعلی در زمان بررسی هیچ advisory شناخته‌شده‌ای گزارش نکرد. این نتیجه به نسخه‌های candidate تعمیم داده نمی‌شود؛ بعد از ایجاد lock تأییدشده باید `composer audit --locked` دوباره اجرا شود.
- Symfony 7.4.24/7.4.25 در شاخهٔ پشتیبانی‌شدهٔ PHP8.3 بعد از patchهای امنیتی اخیر قرار دارند؛ انتخاب candidate مشخص‌شده از dry-run است و نباید با pin دستی قدیمی‌تر جایگزین شود.
- Query Builder 7.3.5 از نظر metadata با PHP8.3 و Laravel13 سازگار است، اما 7.3.7 ورودی‌های آرایه‌ای/field mapping ناقص را robustتر مدیریت می‌کند و release note می‌گوید requirements آن مانند 7.3.6 مانده است؛ 7.3.6 حداقل PHP را به 8.4 برده. این اصلاحات security advisory ثبت‌شده‌ای در `composer audit` فعلی نیستند، اما hardening مهمی‌اند. چون فقط repository پایه به آن type-hint دارد و فعالانه به نظر نمی‌رسد، مالک باید انتخاب کند: پذیرش موقت 7.3.5 با عدم استفاده از Query Builder برای ورودی‌های کنترل‌نشده، یا بازنگری جداگانهٔ مصرف/وابستگی آن. تغییر target به PHP8.4 بدون تأیید مجاز نیست.
- ارتقای Symfony 8.2 به 7.4 کاهش major در dependency tree است، اما dry-run آن را با constraint Laravel 13 حل کرد. ریسک اصلی تفاوت رفتار componentهاست و باید با آزمون‌های regression پوشش داده شود.
- نامزدهای Spatie پایین‌تر از patch فعلی‌اند، نه major downgrade. Media Library، Permission، Sanctum و PHPUnit در targeted dry-run تغییر نکردند.

## اثر بر قابلیت‌ها

| حوزه | اثر مورد انتظار و آزمون regression |
|---|---|
| Authentication و Sanctum Bearer Token | نسخهٔ Sanctum و Laravel ثابت می‌ماند؛ login/logout/me و `auth:sanctum` را روی PHP8.3 واقعی تست کنید. |
| Role & Permission | نسخه و schema Spatie ثابت است؛ ورود admin، middleware `role:admin` و رد user بدون role را regression کنید؛ ساختار مجوز تغییر نکند. |
| Media Library و Phase 01 | Media Library ثابت، `spatie/image` از 3.9.10 به نامزد 3.9.7 می‌رود؛ upload/delete/media metadata و اعتبارسنجی محتوایی را تست کنید. GD باید در runtime باشد. سه تست Phase01 وابسته به نمونه/ابزار ویدیو همچنان بازند: ویدیوی واقعی زیر ۲۰MiB، ویدیوی واقعی بالای ۲۰MiB، OGG صوتی واقعی. پیش از تحویل ماژول‌های ویدیویی تکمیل شوند؛ در Phase 01 موفق محسوب نشده‌اند. |
| Modelها و روابط / Migrationهای فعلی | schema و migrations تغییر نمی‌کنند؛ migration اجرا نکنید. boot مدل‌ها و روابط و تست‌های DB در DB آزمایشی ایزوله regression شوند. |
| API Resources، Form Requests، Middleware و Routeها | کد و قرارداد مسیر عوض نمی‌شوند؛ خطاهای validation/JSON، route:list و endpointهای عمومی/مدیریتی regression شوند. |
| Queue، Cache، Scheduler | از Composer versions پیشنهادی تغییری در تنظیمات File Cache، Database Queue یا scheduler لازم نیست؛ command/queue dispatch و schedule:list را در محیط تست بررسی کنید. تنظیم پیش‌فرض Queue فعلی همچنان `sync` است و این Phase آن را تغییر نمی‌دهد. |
| Unit/Feature tests | PHPUnit 12.5.45 با PHP>=8.3 سازگار است؛ کل suite باید روی PHP8.3 واقعی اجرا شود. سه سناریوی رسانهٔ واقعی بالا نیازمند fixtureهای معتبرند؛ test skip معادل pass نیست. |

## طرح اصلاح پس از تأیید

1. مالک تأیید کند PHP8.3 و Laravel13 قطعی می‌مانند، `config.platform.php=8.3.0` و `ext-gd` به composer.json افزوده شوند، و تصمیم Query Builder 7.3.5 پذیرفته/بررسی شود.
2. در branch یا worktree ایزوله و با PHP8.3 واقعی، فقط `config.platform` و `ext-gd` را اعمال و composer update هدفمند از نتیجهٔ solver اجرا کنید؛ `composer.lock` را بازبینی کنید تا تغییرهای خارج از فهرست حل‌شده وارد نشده باشند.
3. در نصب مستقل PHP8.3 `composer validate`, `composer check-platform-reqs --lock`, `composer check-platform-reqs --no-dev`, `composer check-platform-reqs`, `composer audit --locked` را اجرا کنید. `composer check-platform-reqs` باید runtime واقعی ببیند و platform config را جایگزین نمی‌کند.
4. `php artisan --version`, `php artisan route:list`, Unit/Feature suite و regressionهای Auth, Roles, APIs, Models, Media Library, Phase01 را اجرا کنید. برای DB فقط database آزمایشیِ تأییدشده به کار رود؛ migration production اجرا نشود.
5. هر سه تست media ویدیویی skipped را با fixtureهای واقعی و ابزار لازم تکمیل کنید. سپس diff Composer، `git diff --check` و فهرست routeها را بررسی کنید. بدون PHP8.3 واقعی، criterion سازگاری اجرایی UNVERIFIED باقی می‌ماند.

## موارد نیازمند تأیید مالک

1. تأیید استفاده از `config.platform.php: 8.3.0` و ثبت extension `ext-gd` در requirements production.
2. پذیرش `spatie/laravel-query-builder 7.3.5` با توجه به اینکه نسخه‌های 7.3.6+ به PHP8.4 نیاز دارند و 7.3.7 اصلاحات ورودی نامعتبر دارد؛ یا تصویب بازنگری مستقل در وابستگی/کاربرد آن. این گزارش PHP8.3 target را تغییر نمی‌دهد.
3. فراهم‌کردن محیط runtime واقعی PHP8.3 و fixtureهای معتبر Phase01 قبل از تأیید نهایی سازگاری.

## منابع اولیهٔ نسخه/امنیت

- [composer.json پکیج Query Builder 7.3.5](https://raw.githubusercontent.com/spatie/laravel-query-builder/7.3.5/composer.json) و [یادداشت انتشار 7.3.7](https://github.com/spatie/laravel-query-builder/releases/tag/7.3.7)
- [composer.json پکیج Spatie Image 3.9.7](https://raw.githubusercontent.com/spatie/image/3.9.7/composer.json)
- [composer.json پکیج Laravel Ignition 2.12.1](https://raw.githubusercontent.com/spatie/laravel-ignition/2.12.1/composer.json)
- [انتشار Symfony 7.4.25](https://github.com/symfony/symfony/releases/tag/v7.4.25)، [اعلان patch شاخهٔ 7.4 برای CVE-2026-108082](https://github.com/advisories/GHSA-r925-mgvr-h9cc)
