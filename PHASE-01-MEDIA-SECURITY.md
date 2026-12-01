# گزارش Phase 01 — امنیت بارگذاری رسانه

## نتیجه

مسیر آپلود موجود هتل حفظ شد و اعتبارسنجی پیش از ورود فایل به Media Library سخت‌گیرانه‌تر شد. تشخیص دستهٔ فایل و سقف حجم دیگر به پسوند یا `Content-Type` اعلام‌شدهٔ کاربر تکیه نمی‌کند. تست‌های تصویر، مجوز دسترسی و عدم ذخیرهٔ فایل ردشده موفق شدند؛ آزمون‌های نیازمند فایل ویدیویی واقعی در محیط فعلی اجرا نشدند و skipped باقی ماندند.

## علت دقیق آسیب‌پذیری

پیش از اصلاح، `AdminGalleryUploadRequest::rules()` پسوند `getClientOriginalExtension()` را می‌خواند و برای `mp4/webm/ogg` سقف ۲۰ MiB و برای سایر پسوندها سقف ۴ MiB انتخاب می‌کرد. پس تصویر واقعی با نامی مانند `photo.mp4` می‌توانست از سقف تصویر عبور کند. `HotelGalleryController::store()` نیز collection تصویر/ویدیو را از همان پسوند انتخاب می‌کرد.

## روش اصلاح

- قاعدهٔ قابل‌استفادهٔ مجدد `App\Rules\ValidMediaUpload` در [ValidMediaUpload.php](app/Rules/ValidMediaUpload.php) افزوده شد. MIME با `fileinfo` از فایل موقت سرور به دست می‌آید؛ MIME multipart کاربر استفاده نمی‌شود.
- محتوای واقعی باید از فرمت‌های مصوب باشد، پسوند با نوع تشخیص‌داده‌شده تطبیق کند و اندازه در سقف همان نوع باشد. سقف‌ها inclusive هستند: تصویر حداکثر 4,194,304 بایت و ویدیو حداکثر 20,971,520 بایت.
- تصاویر JPEG/PNG/WebP با `getimagesizefromstring` بررسی و با GD decode می‌شوند. فایل خالی، ناقص/غیرقابل‌decode، فایل اجرایی، GIF و فرمت‌های دیگر رد می‌شوند.
- MP4/WebM با MIME واقعی و نشانگرهای container/video-track بررسی می‌شوند. OGG فقط با نشانگر stream ویدیویی Theora پذیرفته می‌شود؛ OGG صوتی بدون Theora رد می‌شود.
- `AdminGalleryUploadRequest` قاعدهٔ جدید را اجرا می‌کند. کنترلر collection را از نوع تشخیص‌داده‌شده انتخاب و فایل را با نام UUID و پسوند canonical به Media Library موجود می‌سپارد. مسیر storage همچنان در اختیار Media Library است.
- Route، نام ورودی‌ها، پاسخ موفق و middleware فعلی تغییر نکرده‌اند.

## فایل‌های ایجادشده

- `app/Rules/ValidMediaUpload.php`
- `tests/Feature/HotelGalleryUploadSecurityTest.php`
- `PHASE-01-MEDIA-SECURITY.md`

## فایل‌های تغییرکرده

- `app/Http/Requests/AdminGalleryUploadRequest.php`
- `app/Http/Controllers/Api/V1/Admin/HotelGalleryController.php`
- `docs/routes/api-v1-admin-hotels-gallery-media-store.md`
- `docs/API.md`
- `IMPLEMENTATION-STATUS.md`
- `DECISIONS.md`

## Route و قرارداد

Route تحت تأثیر: `POST /api/v1/admin/hotels/{hotel}/gallery/media`. دسترسی موجود `auth:sanctum` و نقش `admin` حفظ شد. ورودی همچنان multipart با `file` و `gallery_category_id` است.

فرمت‌ها: JPG/JPEG (`image/jpeg`)، PNG (`image/png`)، WebP (`image/webp`)، MP4 (`video/mp4` یا `application/mp4` همراه نشانگرهای ساختاری)، WebM (`video/webm` با ساختار EBML/video)، و OGG ویدیویی با Theora. سقف عکس ۴ MiB و ویدیو ۲۰ MiB است. فایل با پسوند ناسازگار، فرمت غیرمجاز، فایل خالی/نامعتبر و OGG صوتی رد می‌شود.

پاسخ موفق همان قالب فعلی و HTTP `201` است. خطای اعتبارسنجی HTTP `422` با `message` و `errors.file` برمی‌گردد. وضعیت‌های دیگر: `401` بدون احراز هویت، `403` بدون نقش مدیر، `404` هتل ناموجود؛ PHP یا reverse proxy ممکن است برای محدودیت کل درخواست `413` بدهد.

نمونهٔ درخواست و پاسخ/خطا در [مستند route آپلود](docs/routes/api-v1-admin-hotels-gallery-media-store.md) و [docs/API.md](docs/API.md) ثبت شده است.

## تست‌ها و بررسی‌ها

- `HotelGalleryUploadSecurityTest`: **۱۵ passed، ۳ skipped، ۱۳۵ assertion**. نتیجهٔ اجرای نهایی با SQLite حافظه‌ای و disk موقت مستقل بود. schema حداقلی در خود test ساخته شد و اجرای نهایی migration اجرا نکرد. در اجرای اولیهٔ توسعهٔ تست، `RefreshDatabase` باعث اجرای migrationهای موجود فقط روی SQLite حافظه‌ای شد؛ پس از تشخیص تعارض با محدودیت مرحله، harness اصلاح شد. در هیچ مرحله‌ای دیتابیس اصلی استفاده نشد. `.env` فقط به‌صورت فایل خالی موقت برای اجرای آزمون ایجاد و بلافاصله حذف شد؛ اکنون `.env` وجود ندارد.
- سناریوهای پوشش‌داده‌شده و موفق: تصویر واقعی کوچک؛ تصویر بیش از ۴ MiB؛ تصویر بزرگ با پسوند MP4؛ MIME جعلی؛ فایل اجرایی با پسوند تصویر و ویدیو؛ تصویر ناقص؛ فایل خالی؛ GIF واقعیِ غیرمجاز؛ فایل ردشده و عدم ذخیره؛ درخواست بدون ورود؛ کاربر فاقد نقش؛ هتل ناموجود؛ مرز دقیق ۴ MiB؛ حفظ JPG/JPEG/PNG/WebP و ذخیرهٔ موفق با نام UUID.
- **سه سناریوی skipped و موفق محسوب‌نشده:** ویدیوی واقعی زیر ۲۰ MiB، ویدیوی واقعی بالای ۲۰ MiB، و فایل واقعی OGG صوتی. برای دو مورد اول ffmpeg/fixture واقعی فراهم نبود؛ تست OGG صوتی در صورت تعیین مسیر نمونهٔ واقعی با متغیر `MEDIA_TEST_OGG_AUDIO_FIXTURE` اجرا می‌شود.
- بررسی syntax با `php -l` برای چهار فایل PHP تغییر/ایجادشده: بدون خطا.
- Routeها قبل و بعد از تغییر همان routeهای گالری بودند؛ route جدیدی اضافه نشد.
- `git diff --check`: بدون خطا.

## محدودیت‌ها و ریسک باقی‌مانده

- اعتبارسنجی ویدیو در این پیاده‌سازی container و video-track را با MIME واقعی و نشانگرهای ساختاری بررسی می‌کند؛ payload ویدیو با decoder کامل رمزگشایی نمی‌شود. به دلیل نبود fixture و ابزار ویدیو، پذیرش MP4/WebM و رد OGG صوتی در این محیط عملاً تأیید نشده است. پیش از production، این سه آزمون را با فایل‌های واقعی اجرا کنید. اگر الزام رد هر stream خرابِ codec-level قطعی است، افزودن/فراهم‌کردن decoder مانند ffprobe نیازمند تصمیم زیرساختی جداگانه است.
- تنظیمات `upload_max_filesize`, `post_max_size` و reverse proxy باید اجازهٔ درخواست multipart بزرگ‌تر از ۲۰ MiB را بدهند؛ این تنظیمات در این مرحله تغییر نکردند.
- هیچ migration، package، Composer، Laravel، نسخهٔ هدف PHP یا دیتابیس اصلی تغییر نکرد. ماژول رسانهٔ موازی ساخته نشد.
