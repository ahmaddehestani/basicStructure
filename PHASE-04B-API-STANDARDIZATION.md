# گزارش Phase 04-B — یکسان‌سازی پاسخ‌ها و Exceptionهای API

## خلاصه

Phase 04-B در `basicStructure` تکمیل شد. خطاهای مسیرهای `/api/*` اکنون مستقل از هدر `Accept` به‌صورت JSON پاسخ داده می‌شوند؛ خطاهای احراز هویت API به صفحهٔ ورود redirect نمی‌شوند. قالب موفق `ApiBaseController`، کلیدهای Resource، صفحه‌بندی، status codeها و headerهای HTTP موجود حفظ شده‌اند. قواعد دائمی حفظ دست‌خط پروژه و استفاده از Laravel API Resources در `REFERENCE-STYLE.md` و `DECISIONS.md` ثبت شدند.

## الگوی قبل و تغییر انجام‌شده

پیش از این مرحله، خطاهای دستی بعضی endpointها، خطاهای Validation و Exceptionهای Laravel قرارداد یکسانی نداشتند. برخی پاسخ‌های 4xx به رفتار مذاکرهٔ محتوا وابسته بودند و Middleware احراز هویت برای درخواست فاقد JSON ممکن بود redirect وب تولید کند. این مرحله فقط نحوهٔ رندر خطاهای API را یکپارچه کرد؛ منطق دامنه و routeها تغییر نکردند.

در `app/Exceptions/Handler.php`، مسیرهای `/api/*` برای JSON rendering مشخص شدند. پاسخ Validation همچنان `message` و `errors` دارد؛ سایر خطاها `message` عمومی و متناسب با status code دارند. Status code و headerهای Exceptionهای HTTP، از جمله `Allow` و `Retry-After`، حفظ می‌شوند. جزئیات Exception، SQL، مسیر فایل و stack trace در بدنهٔ پاسخ عمومی قرار نمی‌گیرند. Exceptionهای Query از روی نوع خود به 409 تبدیل نمی‌شوند؛ خطای ناشناخته 500 می‌ماند.

در `app/Http/Middleware/Authenticate.php`، درخواست API به مسیر login وب هدایت نمی‌شود؛ API پاسخ 401 JSON می‌دهد. رفتار مسیرهای وب حفظ شده است. پاسخ‌های دستی کنترلر، از جمله 409های شناخته‌شده، دست‌نخورده باقی مانده‌اند.

## قرارداد پاسخ

- موفقیت: envelope قبلی `ApiBaseController` شامل `data` و `message`؛ paginator همچنان `data`, `links`, `meta`, `message` دارد.
- Validation: 422 با `message` و `errors` به تفکیک فیلد.
- Authentication: 401؛ Authorization: 403 (یا status صریح Exception).
- 404، 405، 409، 413، 415، 429، 503 و 500 status متناسب دارند. پیام‌های عمومی برای مواردی که متن Exception ممکن است اطلاعات داخلی افشا کند استفاده می‌شوند.
- 405، 429 و سایر HttpExceptionها headerهای استاندارد خود را حفظ می‌کنند.
- پاسخ‌های غیر API، پاسخ‌های صریح `HttpResponseException` و پاسخ‌های دستی موجود در مسیر موفقیت با این callback جایگزین نمی‌شوند.
- خطای نامعتبر بودن محتوای فایل در منطق فعلی آپلود همچنان Validation 422 است؛ 413 مربوط به محدودیت اندازهٔ بدنهٔ درخواست در لایهٔ HTTP/زیرساخت است.

## Laravel API Resources و دست‌خط پروژه

خروجی‌های داده‌ای دامنه از Resourceها و Collectionهای موجود استفاده می‌کنند؛ تغییر این مرحله هیچ Controller دامنه‌ای را برای ساخت دستی JSON بازنویسی نکرد. Resourceهای عمومی و مدیریتی جدا باقی ماندند و رابطه‌های شرطی با قرارداد فعلی Resourceها حفظ شدند. مسیرهای Health و پاسخ‌های ساده/بدون محتوا از این الزام مستثنا هستند.

`docs/API-CONVENTIONS.md` قرارداد envelope، صفحه‌بندی، نمونه‌های Resource و قالب خطا را توضیح می‌دهد. نمونه‌های JSON خروجی در `docs/API.md` با Resourceهای جاری تطبیق داده شدند، از جمله افزودن فیلدهای واقعی RoomResource به نمونهٔ اتاق. هر یک از ۶۹ مستند مستقل route در `docs/routes/` به قرارداد مشترک خطا ارجاع می‌دهد. تعداد routeها یا قرارداد موفق endpointها تغییر نکرد.

## تست‌ها و نتیجهٔ واقعی

تست جدید `tests/Feature/ApiExceptionResponseTest.php` شامل ۷ سناریوی Feature و ۱۳۹ assertion است. موارد زیر را بررسی می‌کند:

- حفظ ساختار Resource و paginator و پاسخ‌های create/update/delete.
- JSON بودن خطاهای API بدون `Accept`، نبود redirect برای درخواست احراز هویت‌نشده و رد کاربر فاقد نقش.
- Validation و upload نامعتبر با 422.
- 404/405 و header `Allow`، محدودیت ورود و `Retry-After`، 409 موجود، CORS.
- 400، 413، 415 و 503، پنهان‌سازی خطای 500، و اینکه QueryException به‌طور کلی 409 نمی‌شود.
- حفظ پاسخ HTML برای 404 وب.

نتیجهٔ اجرای هدفمند: ۷ تست، ۱۳۹ assertion، بدون شکست. نتیجهٔ اجرای کامل فعلی: **۵۵ تست، ۷۳۲ assertion، ۰ ناموفق، ۳ skipped**؛ بنابراین ۵۲ تست موفق و ۳ تست skipped هستند. سه مورد skipped همان تست‌های نیازمند فایل ویدیویی واقعی/ابزار مربوط به MP4، WebM و رد OGG صوتی‌اند؛ این مرحله آن‌ها را موفق اعلام نمی‌کند.

برای مقایسه، اجرای همین مجموعهٔ قبلی بدون تست جدید در محیط فعلی ۴۸ تست، ۵۹۳ assertion و ۳ skipped داد. گزارش Phase 04-A عدد ۴۸ تست و ۵۷۴ assertion ثبت کرده بود؛ اختلاف ۱۹ assertion در مجموعهٔ پیشین با شمار ثبت‌شدهٔ قبلی وجود دارد، اما هیچ تستی در اجرای فعلی شکست نخورده است. گزارش حاضر اعداد اجرای فعلی را ملاک می‌گیرد.

## فایل‌های ایجاد/تغییریافته در Phase 04-B

ایجادشده:

- `docs/API-CONVENTIONS.md`
- `tests/Feature/ApiExceptionResponseTest.php`
- `PHASE-04B-API-STANDARDIZATION.md`

تغییریافته:

- `app/Exceptions/Handler.php`
- `app/Http/Middleware/Authenticate.php`
- `docs/API.md`
- `docs/routes/README.md` و ۶۹ صفحهٔ مستقل route برای ارجاع به قالب مشترک خطا
- `REFERENCE-STYLE.md`
- `DECISIONS.md`
- `IMPLEMENTATION-STATUS.md`

فایل‌های دیگری که در `git status` تغییرکرده یا untracked هستند از مراحل قبلی‌اند؛ آن‌ها حفظ شدند و جزو تغییرات Phase 04-B محسوب نمی‌شوند. هیچ فایلی stage، commit یا deploy نشد.

## بررسی‌های نهایی و محدودیت‌ها

- `git diff --check`: موفق؛ خروجی خطایی نداشت.
- تست خودکار اجرا شد چون در معیار پذیرش این مرحله لازم بود.
- Migration یا دیتابیس اجرا/تغییر نشد؛ اتصال MySQL آزمایشی در این محیط تأییدشده نیست.
- Runtime PHP 8.3 در محیط موجود نیست؛ نتیجهٔ تست با runtime فعلی، سازگاری اجرایی PHP 8.3 را اثبات نمی‌کند.
- OpenAPI/Swagger/Postman، dependency، schema، route تجاری و قابلیت دامنه‌ای جدیدی اضافه نشد.

## نتیجه

Phase 04-B تکمیل است. پاسخ‌های موفق و قراردادهای قبلی حفظ شده‌اند، خطاهای API JSON و امن شده‌اند، مستندات مشترک و routeها به‌روز هستند و تست‌های جدید و کامل اجرا شده‌اند. MySQL، PHP 8.3 و سه سناریوی ویدیویی همچنان تأییدنشده/skipped هستند. در این مرحله وارد Phase 05 نشدم.
