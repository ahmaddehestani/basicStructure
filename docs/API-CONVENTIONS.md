# قرارداد مشترک API

راهنمای Swagger UI و OpenAPI 3.1 در [`SWAGGER.md`](SWAGGER.md) است. متادیتای ریشه در `app/OpenApi/ApiDefinition.php` و عملیات Attribute در `app/OpenApi/ApiDocumentation.php` نگهداری می‌شوند؛ schemaهای Form Request، Laravel API Resource، envelope پاسخ و pagination در کلاس‌های schema زیر `app/OpenApi/` تعریف شده‌اند. هر عملیات باید با Route و صفحهٔ مستقل همان route منطبق باشد.

این سند قرارداد فعلی را از روی routeها، `ApiBaseController` و Laravel API Resourceهای موجود ثبت می‌کند. مستند مستقل هر endpoint در [`routes/README.md`](routes/README.md) باقی می‌ماند. نمونه‌های این فایل از کلیدهای Resource واقعی پیروی می‌کنند؛ فیلدهای رابطه تنها وقتی در Resource آمده‌اند که relation بارگذاری شده باشد.

## نشانی و نسخه

- Base URL محلی: `http://localhost:8000/api/v1`
- Base URL استقرار: دامنهٔ API به‌همراه `/api/v1`؛ دامنهٔ production در پروژه تعیین نشده است.
- نسخهٔ فعلی: `v1`.

## هدرهای درخواست

برای مصرف‌کنندهٔ فرانت‌اند ارسال `Accept: application/json` توصیه می‌شود. خطاهای مسیرهای زیر `/api/*` حتی بدون این هدر JSON هستند و به صفحهٔ ورود redirect نمی‌شوند.

در درخواست JSON، `Content-Type: application/json` ارسال شود. بارگذاری فایل از `multipart/form-data` استفاده می‌کند و header مرز multipart را به client HTTP بسپارید. مسیرهای مدیریتی، جز login، به `Authorization: Bearer <token>` نیاز دارند. Token فقط در پاسخ login قرار می‌گیرد؛ نمونهٔ مستند از token واقعی استفاده نمی‌کند.

## پاسخ موفق

پاسخ یک منبع یا عملیات عادی از `ApiBaseController::successResponse` استفاده می‌کند:

```json
{
  "data": {
    "id": 12,
    "name": "شیراز",
    "slug": "shiraz"
  },
  "message": "City retrieved successfully."
}
```

`data` همان خروجی Resource است، بدون wrapper داخلی پیش‌فرض Resource؛ `message` پیام فعلی endpoint است. عملیات GET و update عموماً `200` می‌دهند و ایجاد `201 Created`.

حذف‌های موجود فعلاً `200 OK` با `data: []` و `message` می‌دهند؛ قرارداد `204 No Content` در Route فعلی استفاده نشده است. پاسخ‌های حذف‌شده را با JSON parse کنید.

پاسخ لیست صفحه‌بندی‌شده از Resource Collection و paginator لاراول استفاده می‌کند. شکل اصلی `data`, `links`, `meta`, `message` است:

```json
{
  "data": [
    {"id": 12, "name": "شیراز", "slug": "shiraz"}
  ],
  "links": {
    "first": "http://localhost/api/v1/cities?page=1",
    "last": "http://localhost/api/v1/cities?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "links": [
      {"url": null, "label": "&laquo; Previous", "active": false},
      {"url": "http://localhost/api/v1/cities?page=1", "label": "1", "active": true},
      {"url": null, "label": "Next &raquo;", "active": false}
    ],
    "path": "http://localhost/api/v1/cities",
    "per_page": 20,
    "to": 1,
    "total": 1
  },
  "message": "Cities retrieved successfully."
}
```

`page` شمارهٔ صفحه است. در endpointهای دارای صفحه‌بندی قابل تنظیم، `per_page` پیش‌فرض ۲۰ و مقدار مجاز ۱ تا ۱۰۰ است. اندازه‌های ثابت موجود تغییر نکرده‌اند: اتاق ۲۰، قانون هتل ۵۰ و رسانهٔ گالری ۳۰ ردیف؛ دسته‌های گالری و ترتیب‌دهی رسانه صفحه‌بندی ندارند. برای رفتار هر مسیر به صفحهٔ Route مراجعه کنید.

## Resourceهای فعلی

فیلدهای زیر فقط کلیدهایی هستند که Resourceهای جاری تعریف می‌کنند. رابطه‌هایی که `whenLoaded` دارند ممکن است در بعضی پاسخ‌ها حذف شوند؛ اگر relation بارگذاری شده اما رکورد رابطه وجود ندارد، مقدار آن `null` است.

| Resource | فیلدهای خروجی |
|---|---|
| `ProvinceResource` | `id`, `name`, `slug`, `featured_image` (در صورت بارگذاری) |
| `AdminProvinceResource` | `id`, `name`, `slug`, `description`, `sort_order`, `featured_image`, timestamps |
| `CityResource` | `id`, `name`, `slug`, `short_description`, `province`, `featured_image` (روابط در صورت بارگذاری) |
| `CityDetailResource` | `CityResource` به‌علاوهٔ `description` کامل |
| `AdminCityResource` | `id`, `province_id`, `name`, `slug`, توضیح کوتاه/کامل، پرچم‌ها و ترتیب‌های Featured، `province`, `featured_image` |
| `HotelTypeResource` | `id`, `name`, `slug` (فقط نوع فعال در عمومی) |
| `AdminHotelTypeResource` | `id`, `name`, `slug`, `is_active`, `sort_order`, timestamps |
| `StreetResource` | `id`, `name` |
| `AdminStreetResource` | `id`, `name`, `city` (`CityResource` در صورت بارگذاری) |
| `AmenityCategoryResource` | `id`, `name`, `slug`, `sort_order` |
| `AmenityResource` | `id`, `name`, `slug`, `category` (`AmenityCategoryResource` در صورت بارگذاری) |
| `HotelListResource` عمومی | کارت فهرست: `id`, `name`, `slug`, `city`, `province`, `hotel_type`, `star_rating`, `address`, `short_description`, `featured_image`, `is_hunt`, `average_rating`, `reviews_count`; description کامل و وضعیت مدیریتی ندارد |
| `HotelResource` عمومی | `id`, `name`, `full_name`, `slug`, `description`, `short_description`, `star_rating`, `address`, ساختمان/ظرفیت کل، `check_in_time`, `check_out_time`, `is_hunt`, `average_rating`, `city`, `province`, `hotel_type`, mediaهای شاخص/ویدیو و روابط بارگذاری‌شدهٔ `street`, `amenities`, `rooms`, `gallery`, `policies`; وضعیت‌های مدیریتی برگردانده نمی‌شوند |
| `AdminHotelResource` | Resource مدیریتی هتل شامل فیلدهای هویت، نوع، نشانی، ساختمان، زمان، sort_order، `is_hunt`, `is_active`, `is_published`, میانگین امتیاز، روابط شهر/استان/نوع/خیابان و mediaهای شاخص |
| `MediaResource` | `id`, `name`, `mime_type`, `size`, `url`; مسیر ذخیره‌سازی داخلی برگردانده نمی‌شود |
| `RoomResource` | `id`, `name`, `description`, `base_capacity`, `extra_capacity`, `amenities`, `meal_plans` (در صورت بارگذاری) |
| `RoomMealPlanResource` عمومی | `name`, `description` |
| `AdminRoomMealPlanResource` | `id`, `name`, `description` |
| `HotelPolicyResource` عمومی | `title`, `body`, `sort_order` |
| `AdminHotelPolicyResource` | `id`, `title`, `body`, `sort_order` |
| `HotelReviewResource` عمومی | `author_name`, `rating`, `body`, `manager_reply`, `created_at` |
| `AdminHotelReviewResource` | `id`, `author_name`, `rating`, `body`, `is_approved`, `manager_reply`, `manager_replied_at`, `created_at` |
| `GalleryCategoryResource` عمومی | `id`, `name`, `slug` |
| `AdminGalleryCategoryResource` | `id`, `name`, `slug`, `sort_order` |
| `GalleryMediaResource` | `id`, `name`, `mime_type`, `url`, `category` (`GalleryCategoryResource` در صورت بارگذاری) |
| `AdminUserResource` | `id`, `name`, `email` |
| `SessionResource` | `id`, `name`, `created_at`, `last_used_at`, `expires_at`, `is_current`؛ هیچ token خام یا hash برنمی‌گرداند |

فهرست‌های مدیریت شهر/خیابان/امکانات/هتل و پاسخ‌های تغییر از Resource مدیریتی/موجود استفاده می‌کنند. پاسخ‌های عمومی هتل فقط Resource عمومی را دارند. Login علاوه بر `data.token` و `data.token_type`، `data.user` را از `AdminUserResource` می‌سازد. Health check پاسخ وضعیت ساده است و منبع دامنه نیست.

## Pagination

در خروجی paginator:

- `links`: URLهای `first`, `last`, `prev`, `next`.
- `meta.current_page`: صفحهٔ جاری؛ `last_page`: آخرین صفحه؛ `per_page`: اندازه صفحه؛ `total`: کل رکوردها.
- `meta.from` و `meta.to`: بازهٔ رکوردهای صفحه و در صفحهٔ خالی `null`.
- `meta.path`: مسیر پایه؛ `meta.links`: لینک صفحه‌ها به همراه `url`, `label`, `active`.

برخی درخواست‌های فهرست، `page` و `per_page` را در Form Request اعتبارسنجی می‌کنند. مسیرهای ثابت یا فهرست‌های بدون paginator رفتار جداگانهٔ خود را دارند؛ اندازهٔ ثابت به `per_page` قابل تنظیم تبدیل نشده است.

## قالب خطا

هر خطای Exception در API با JSON و status واقعی برمی‌گردد. خطای اعتبارسنجی شامل `message` و `errors` است:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["The name field is required."]
  }
}
```

سایر خطاها `message` دارند و جزئیات داخلی/`errors` را به‌صورت ساختگی اضافه نمی‌کنند:

```json
{"message": "Forbidden."}
```

هیچ `error_code`, `code` یا `success` موازی به پاسخ اضافه نشده است. برای branching سمت client از HTTP Status Code استفاده کنید، نه تطبیق متن message. خطاهای دستی فعلی مانند conflict نیز `{message}` می‌مانند. متن پیام‌های Field Validation از Laravel/Form Request می‌آید و برای نمایش مستقیم به کاربر نهایی طراحی نشده است.

## HTTP Status Codes

| Status | معنی |
|---|---|
| `200` | دریافت، ویرایش یا حذف موفق طبق Route موجود |
| `201` | ایجاد موفق |
| `204` | در Routeهای فعلی استفاده نشده |
| `400` | درخواست بدساخت/نامعتبر |
| `401` | احراز هویت لازم است یا ناموفق است |
| `403` | هویت معتبر است ولی نقش/مجوز کافی نیست |
| `404` | مسیر یا منبع موجود نیست؛ scope هتل نیز منبع خارج از والد را 404 می‌کند |
| `405` | HTTP Method برای مسیر پشتیبانی نمی‌شود؛ header `Allow` حفظ می‌شود |
| `409` | تعارض دامنهٔ فعلی، مانند حذف شهر/خیابان/دستهٔ درحال‌استفاده |
| `413` | اندازهٔ کل درخواست از محدودیت وب‌سرور/PHP یا HttpException برنامه فراتر است |
| `415` | نوع رسانهٔ درخواست در لایه‌ای آن را رد کرده است؛ آپلود معتبرنشدهٔ فعلی معمولاً `422` است |
| `422` | خطای Form Request/Validation؛ آپلود فایل غیرمجاز نیز طبق قرارداد فعلی `422` دارد |
| `429` | عبور از rate limit؛ header `Retry-After` حفظ می‌شود |
| `500` | خطای داخلی؛ پیام عمومی، بدون stack trace یا جزئیات اتصال/SQL |
| `503` | سرویس موقتاً در دسترس نیست |

خطاهای Exception مسیر API بدون `Accept` هم JSON هستند. مسیرهای غیر API همچنان از رفتار قبلی HTML/JSON برحسب header درخواست پیروی می‌کنند. CORS در این مرحله تغییر نکرده است؛ تنظیم موجود originهای `*` را می‌پذیرد.

## احراز هویت و Rate Limit

- مسیر Login: `POST /api/v1/admin/auth/login`؛ Bearer Token لازم ندارد و در middleware با سقف ۵ درخواست در دقیقه است.
- مسیرهای مدیریت دیگر: `Authorization: Bearer <token>` و نقش `admin`.
- API به‌طور کلی middleware `throttle:api` با سقف ۶۰ درخواست در دقیقه دارد؛ در عبور از محدودیت `429` و `Retry-After` دریافت می‌شود.
- پاسخ `401` خطای JSON است و API به route وب Login redirect نمی‌شود؛ `403` برای نبود نقش/دسترسی است.

## Nullable، اعداد، Boolean و زمان

- مقدار nullable وقتی relation/فیلد موجود در Resource واقعاً null است به شکل JSON `null` می‌آید؛ relation شرطیِ بارگذاری‌نشده ممکن است اصلاً در خروجی نباشد.
- شناسه، ظرفیت، امتیاز، `sort_order`، شمارنده و `per_page` عدد JSON هستند؛ `is_hunt`, `is_active`, `is_published`, `is_approved`, و `active` مقدار boolean واقعی `true/false` دارند.
- `average_rating` عدد گرد شده تا دو رقم یا `null` است. JSON client باید آن را number بخواند، نه رشتهٔ قالب‌بندی‌شده.
- نظر عمومی `created_at` را به‌صورت تاریخ `YYYY-MM-DD` تولید می‌کند. Resource مدیریت تاریخ‌های مدل را به serialization پیش‌فرض Laravel/Carbon واگذار می‌کند. قرارداد timezone یا تاریخ دامنه‌ای دیگری در پروژه تصویب نشده است؛ فرانت‌اند نباید از این سند timezone تازه‌ای استنباط کند.
- تاریخ تقویمی قیمت/رزرو هنوز در API پیاده‌سازی نشده است.

## نمونهٔ درخواست و پاسخ معتبر

در OpenAPI، required بودن ورودی‌های ایجاد از قواعد `requiredForCreate()` گرفته می‌شود؛ schemaهای ویرایش فقط فیلدهای قابل‌ارسال را تعریف می‌کنند و آن‌ها را required نمی‌کنند. nullable با نوع `null` نمایش داده می‌شود. در Resourceها، فیلدهای scalar که همیشه برگردانده می‌شوند required هستند؛ روابطی که با `whenLoaded` شرطی‌اند اختیاری‌اند و در صورت مقدار تهی بودن فیلدهای واقعاً nullable به شکل `null` می‌آیند. شناسه‌هایی که Form Request از پارامتر route تزریق می‌کند بخشی از JSON body نیستند.

نمونه‌های endpoint در `docs/routes/*.md` نگهداری می‌شوند و باید از خروجی واقعی همان Resource استخراج شوند. Feature Test Swagger هم Route Collection را با method/pathهای OpenAPI در هر دو جهت مقایسه می‌کند و schema ارجاع‌شده را کنترل می‌کند. تا اجرای تست در محیط PHP پروژه، نتیجهٔ runtime قطعی نیست.

```http
GET /api/v1/cities?page=1&per_page=20
Accept: application/json
```

نمونهٔ پاسخ منبع شهر با `CityResource`:

```json
{
  "data": {"id": 12, "name": "شیراز", "slug": "shiraz"},
  "message": "City retrieved successfully."
}
```

نمونهٔ route در دسترس `GET /api/v1/health` در [`API.md`](API.md) است. پاسخ موفق و فیلدها باید پیش از مستندسازی با Resource و eager-load همان endpoint تطبیق داده شوند.
