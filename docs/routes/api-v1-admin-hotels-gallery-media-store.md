# api.v1.admin.hotels.gallery.media.store
**روش:** `POST`
**URI:** `/api/v1/admin/hotels/{hotel}/gallery/media`
**نام route:** `api.v1.admin.hotels.gallery.media.store`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
بارگذاری رسانهٔ هتل با `multipart/form-data`، پس از تشخیص نوع واقعی فایل از محتوای آن. نام فایل و MIME ارسالی کاربر مرجع تشخیص نیستند؛ پسوند اصلی ناسازگار با محتوا رد می‌شود.
## ورودی
**پارامتر مسیر:** `hotel` باید موجود باشد؛ هتل ناموجود `404` می‌دهد. دستهٔ گالری در schema سراسری است.

فرم `multipart/form-data`: `gallery_category_id` (اجباری، باید در `gallery_categories` موجود باشد) و یکی از `file` یا `files[]`. فیلد `file` برای سازگاری قبلی، یک تصویر یا ویدیو می‌پذیرد. فیلد `files[]` یک یا چند تصویر می‌پذیرد؛ هم‌زمانی این دو فیلد مجاز نیست.

| محتوا | پسوند | MIME تشخیص‌داده‌شده/ساختار لازم | سقف |
|---|---|---|---:|
| JPEG | `jpg`, `jpeg` | `image/jpeg` و decode موفق | ۴ MiB / 4,194,304 بایت |
| PNG | `png` | `image/png` و decode موفق | ۴ MiB / 4,194,304 بایت |
| WebP | `webp` | `image/webp` و decode موفق | ۴ MiB / 4,194,304 بایت |
| MP4 | `mp4` | `video/mp4` یا `application/mp4`، ftyp/moov و video handler | ۲۰ MiB / 20,971,520 بایت |
| WebM | `webm` | `video/webm`, EBML/WebM و video track | ۲۰ MiB / 20,971,520 بایت |
| OGG ویدیویی | `ogg` | OGG با Theora video stream؛ OGG صوتی رد می‌شود | ۲۰ MiB / 20,971,520 بایت |

MIME اعلام‌شده در multipart نادیده گرفته می‌شود. تصویر باید decode شود؛ برای ویدیو ساختار container و video track بررسی می‌شود. فایل فاقد ساختار مجاز، تصویر خراب/خالی، اجرایی، فرمت دیگر یا فایل با پسوند نامتجانس رد می‌شود. ویدیو در این مرحله با decoder کامل رمزگشایی نمی‌شود و fixture واقعی برای تست ویدیو در محیط موجود نبود؛ آزمون کامل stream ویدیو هنوز نیازمند راستی‌آزمایی محیطی است. سقف حجم inclusive است. فایل ردشده وارد Media Library یا disk نمی‌شود. نام ذخیره‌شده UUID تصادفی با پسوند canonical است و مسیر ذخیره را Media Library تعیین می‌کند.

نمونه:

```sh
curl -X POST 'https://api.example.test/api/v1/admin/hotels/12/gallery/media' \
  -H 'Authorization: Bearer <token>' -H 'Accept: application/json' \
  -F 'gallery_category_id=3' -F 'file=@hotel.webp;type=image/webp'
```

نمونهٔ چندتصویری:

```sh
curl -X POST 'https://api.example.test/api/v1/admin/hotels/12/gallery/media' \
  -H 'Authorization: Bearer <token>' -H 'Accept: application/json' \
  -F 'gallery_category_id=3' -F 'files[]=@hotel-1.webp' -F 'files[]=@hotel-2.jpg'
```
## پاسخ و خطا
`201 Created`: یک فایل در فیلد `file` پاسخ قبلی را حفظ می‌کند (`data` یک Resource شامل `id`, `name`, `mime_type`, `url`, `category` است). برای `files[]` مقدار `data` آرایه‌ای از همان Resourceهاست. `401` بدون Bearer معتبر، `403` بدون نقش `admin`, `404` هتل ناموجود، `422` ورودی یا فایل نامعتبر. پیش از ذخیره، تمام فایل‌های دسته‌ای اعتبارسنجی می‌شوند؛ خطای یک فایل مانع ذخیرهٔ همهٔ فایل‌های همان درخواست است. `413` ممکن است از PHP/reverse proxy پیش از Laravel صادر شود.

نمونهٔ خطای validation:

```json
{"message":"The given data was invalid.","errors":{"file":["فایل باید رسانهٔ معتبر و مجاز با پسوند سازگار باشد و از سقف حجم همان نوع بیشتر نباشد."]}}
```

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelGalleryController@store`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/HotelGalleryController.php`
**تست:** `tests/Feature/HotelGalleryUploadSecurityTest.php`. آزمون‌ها با SQLite حافظه‌ای و disk موقت اجرا شدند؛ فایل‌های تصویر واقعی با GD ساخته شدند. نمونهٔ ویدیویی واقعی در محیط فعلی در دسترس نبود و تست‌های وابسته به ffmpeg/نمونهٔ OGG audio گزارش skipped شده‌اند؛ به عنوان موفق محسوب نمی‌شوند.
مستند مشترک API: [docs/API.md](../API.md).
