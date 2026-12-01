# راهنمای API پروژه

## وضعیت این مستند

این سند وضعیت backend را از API قابل‌فراخوانی جدا می‌کند. endpoint سلامت، routeهای عمومی و API مدیریت احراز هویت‌شدهٔ شهر، خیابان، امکانات، هتل و بخش‌های وابسته به هتل آماده‌اند.

## نیازمندی‌ها و راه‌اندازی

- PHP نسخهٔ 8.3 یا بالاتر با افزونه‌های لازم Laravel، از جمله `pdo_mysql`
- Composer نسخهٔ 2
- MySQL در دسترس محیط توسعه

از ریشهٔ پروژه (`basicStructure`) وابستگی‌ها را نصب و فایل تنظیمات محلی را از نمونه بسازید:

```sh
composer install
cp .env.example .env
php artisan key:generate
```

در PowerShell می‌توان به‌جای دستور کپی از `Copy-Item .env.example .env` استفاده کرد. فایل `.env` محلی است و نباید commit یا برای فرانت‌اند ارسال شود.

برای اجرای برنامه در محیط توسعه:

```sh
php artisan serve
```

آدرس محلی پیش‌فرض معمولاً `http://127.0.0.1:8000` است. برای دیدن routeهای ثبت‌شده نیز می‌توان از `php artisan route:list --path=api` استفاده کرد.

## تنظیم اتصال MySQL

ابتدا در MySQL یک پایگاه داده و کاربر برنامه بسازید و دسترسی همان پایگاه داده را به آن کاربر بدهید. سپس مقادیر `DB_HOST`، `DB_PORT`، `DB_DATABASE` و `DB_USERNAME` را در فایل محلی `.env` مطابق محیط خود تنظیم کنید و رمز کاربر را فقط در همان فایل محلی و خارج از کنترل نسخه قرار دهید. در `.env.example` رمز واقعی یا مقدار محرمانه قرار نمی‌گیرد.

برای اجرای migrationهای عمومی موجود در اسکلت Laravel:

```sh
php artisan migrate
```

این migrationها جدول‌های شهر، خیابان، امکانات، هتل، اتاق، پلن وعدهٔ غذایی، دسته‌بندی گالری، قوانین و نظرات را ایجاد می‌کنند. جدول عمومی `media` موجود در پروژه با شناسهٔ دسته‌بندی گالری تکمیل می‌شود. قیمت‌گذاری تقویمی، رزرو، پرداخت و جداول محتوا در این مرحله وجود ندارند. اتصال واقعی به MySQL تا زمانی که تنظیمات محلی انجام و دستور بالا اجرا نشده باشد تأییدشده محسوب نمی‌شود.

## مدل‌ها و روابط پیاده‌سازی‌شده

| جدول | کاربرد و رابطه‌ها |
|---|---|
| `cities` | شهر؛ هر شهر چند خیابان و چند هتل دارد. |
| `streets` | خیابان متعلق به یک شهر؛ هتل می‌تواند خیابان نداشته باشد. کلید خارجی مرکب مانع اتصال هتل به خیابانی از شهر دیگر می‌شود. |
| `amenity_categories` | دسته‌بندی امکانات با ترتیب نمایش. |
| `amenities` | امکان متعلق به یک دسته؛ امکان می‌تواند به چند هتل و اتاق وصل شود. |
| `hotels` | هتل متعلق به شهر و به‌صورت اختیاری خیابان؛ `is_hunt` برای تعیین «هتل شکار»، و `is_active` و `is_published` برای کنترل نمایش عمومی دارد. API عمومی فقط هتل‌هایی را برمی‌گرداند که هر دو وضعیت فعال باشند. |
| `rooms` | اتاق متعلق به هتل، با `base_capacity` و `extra_capacity`. ظرفیت نفر اضافه فقط مشخصهٔ ظرفیت است و ستون قیمت اضافه ندارد. |
| `room_meal_plans` | پلن وعدهٔ غذایی متعلق به اتاق؛ در این مرحله قیمت ندارد. |
| `gallery_categories` | دسته‌بندی مشترک رسانه‌های گالری. |
| `media` | جدول رسانهٔ polymorphic موجود پروژه؛ رسانهٔ هتل از طریق رابطهٔ چندریختی به هتل و از طریق `gallery_category_id` به دستهٔ گالری وصل می‌شود. |
| `hotel_policies` | قانون متعلق به هتل، با ترتیب نمایش. |
| `hotel_reviews` | نظر متعلق به هتل با امتیاز ۱ تا ۵، نام نویسنده، متن، وضعیت تأیید و پاسخ مدیر. |

روابط Eloquent متناظر در مدل‌ها تعریف شده‌اند. `Hotel::average_rating` فقط از نظرهای تأییدشده میانگین می‌گیرد؛ اگر نظر تأییدشده‌ای وجود نداشته باشد مقدار آن `null` است و مقدار میانگین تا دو رقم اعشار گرد می‌شود.

Form Requestهای مدل‌ها داده‌های ایجاد و ویرایش را اعتبارسنجی می‌کنند. ثبت عمومی نظر پیاده‌سازی نشده است؛ `UpdateHotelReviewRequest` فقط در مدیریت برای تغییر تأیید و پاسخ مدیر استفاده می‌شود.

## آدرس پایه و اتصال فرانت‌اند

آدرس پایهٔ API محلی:

```text
http://127.0.0.1:8000/api/v1
```

در محیط‌های دیگر، بخش دامنه را با URL محیط API جایگزین کنید. فرانت‌اند درخواست HTTP به همین آدرس می‌فرستد؛ endpoint سلامت با `GET /health` قابل فراخوانی است. برای دریافت JSON، هدر `Accept: application/json` را ارسال کنید.

تنظیمات CORS در `config/cors.php` قرار دارد. پیش از اتصال محیط واقعی فرانت‌اند، مبدأهای مجاز را به دامنه‌های همان محیط محدود کنید. API مدیریت از توکن Bearer در هدر Authorization استفاده می‌کند؛ جریان cookie در این مرحله فعال نشده است.

## ورود و مجوزهای مدیریت

برای ساخت اولین مدیر، پس از نصب وابستگی‌ها، تنظیم MySQL و اجرای migrationها (`php artisan migrate`) دستور تعاملی زیر را اجرا کنید:

```sh
php artisan admin:create
```

فرمان نام، ایمیل و گذرواژه را از اپراتور می‌گیرد؛ فیلد گذرواژه به‌صورت مخفی دریافت می‌شود، حداقل ۱۲ نویسه می‌خواهد و در کد یا خروجی چاپ نمی‌شود. فرمان فقط وقتی هیچ کاربری با نقش `admin` وجود ندارد، نخستین مدیر را می‌سازد. ثبت‌نام عمومی وجود ندارد. این مرحله فقط نقش `admin` را به کار می‌برد و نقش دیگری ایجاد نمی‌کند.

ورود از `POST /api/v1/admin/auth/login` با `email` و `password` انجام می‌شود. `device_name` اختیاری و برای نام‌گذاری توکن است. پاسخ، توکن را فقط هنگام ورود برمی‌گرداند؛ آن را محرمانه نگه دارید و در درخواست‌های محافظت‌شده بفرستید:

```http
Authorization: Bearer <token>
Accept: application/json
```

`POST /api/v1/admin/auth/logout` توکن جاری را باطل می‌کند و `GET /api/v1/admin/auth/me` اطلاعات پایهٔ کاربر جاری را می‌دهد. این سه endpoint و تمام APIهای مدیریت با `auth:sanctum` و نقش `admin` محافظت شده‌اند؛ درخواست بدون احراز هویت `401` و کاربر احرازشدهٔ بدون نقش مدیر `403` می‌گیرد.

تنظیم فعلی Sanctum برای انقضای خودکار توکن مقداری تعیین نکرده است؛ تا زمان تعیین سیاست عمر توکن، آن را فقط در محیط امن نگه دارید و برای خروج، endpoint خروج را فراخوانی کنید.

نمونهٔ بدنهٔ ورود:

```json
{
  "email": "admin@example.test",
  "password": "<گذرواژهٔ مدیر>",
  "device_name": "hotel-dashboard"
}
```

نمونهٔ پاسخ ورود (توکن نمونه نیست و در این مستند درج نشده است):

```json
{
  "data": {
    "token": "<توکن فقط در پاسخ واقعی ورود>",
    "token_type": "Bearer",
    "user": {
      "id": 1,
      "name": "مدیر",
      "email": "admin@example.test"
    }
  },
  "message": "Login successful."
}
```

## API مدیریت آماده

همهٔ فهرست‌های مدیریت صفحه‌بندی‌شده‌اند و از `page` و `per_page` (پیش‌فرض ۲۰، حداکثر ۱۰۰) استفاده می‌کنند. عملیات ایجاد/ویرایش از Form Requestهای مدل‌ها اعتبارسنجی می‌شوند. برای update هر دو روش `PUT` و `PATCH` در دسترس‌اند.

| منبع | فهرست و فیلترها | عملیات مدیریتی | ورودی ایجاد/ویرایش |
|---|---|---|---|
| شهرها | `GET /api/v1/admin/cities`؛ `q` | `POST`, `GET /{city}`, `PUT/PATCH /{city}`, `DELETE /{city}` | `name`, `slug` |
| خیابان‌ها | `GET /api/v1/admin/streets`؛ `q`, `city_id` | `POST`, `GET /{street}`, `PUT/PATCH /{street}`, `DELETE /{street}` | `city_id`, `name` |
| دسته‌بندی امکانات | `GET /api/v1/admin/amenity-categories`؛ `q` | `POST`, `GET /{amenity_category}`, `PUT/PATCH /{amenity_category}`, `DELETE /{amenity_category}` | `name`, `slug`, `sort_order` |
| امکانات | `GET /api/v1/admin/amenities`؛ `q`, `category_id` | `POST`, `GET /{amenity}`, `PUT/PATCH /{amenity}`, `DELETE /{amenity}` | `amenity_category_id`, `name`, `slug` |
| هتل‌ها | `GET /api/v1/admin/hotels`؛ `q`, `city_id`, `is_hunt`, `is_active`, `is_published` | `POST`, `GET /{hotel}`, `PUT/PATCH /{hotel}` | `city_id`, `street_id`، `name`, `slug`, `description`, سه فیلد وضعیت و `amenity_ids` |

در بدنهٔ هتل، `street_id` اختیاری و nullable است؛ خیابان باید به همان شهر تعلق داشته باشد. مقادیر `amenity_ids` آرایه‌ای از شناسهٔ امکانات است. فقط Resource مدیریتی هتل `is_hunt`، `is_active` و `is_published` را نشان می‌دهد؛ Resource عمومی این فیلدها را افشا نمی‌کند. حذف شهری که خیابان یا هتل دارد، خیابانی که به هتل وصل است، و دسته‌ای که امکان دارد با `409` رد می‌شود.

نمونهٔ ایجاد هتل:

```http
POST /api/v1/admin/hotels
Authorization: Bearer <token>
Content-Type: application/json
```

```json
{
  "city_id": 3,
  "street_id": 8,
  "name": "نام هتل",
  "slug": "hotel-slug",
  "description": "توضیح عمومی هتل",
  "is_hunt": false,
  "is_active": true,
  "is_published": false,
  "amenity_ids": [2, 4]
}
```

پاسخ موفق از قالب مشترک پروژه (`data` و `message`) استفاده می‌کند. خطاهای اعتبارسنجی با HTTP `422` و جزئیات فیلدها در `errors` هستند.

## API مدیریت بخش‌های وابسته به هتل آماده

تمام مسیرهای این بخش زیر `/api/v1/admin/hotels/{hotel}` هستند و `auth:sanctum` به‌همراه نقش `admin` لازم دارند. شناسهٔ هتل، اتاق و منبع فرزند در URL بررسی و به والد محدود می‌شود؛ دسترسی به اتاق، پلن، قانون، نظر یا رسانهٔ متعلق به هتل دیگر با `404` رد می‌شود. صفحه‌ها `page` و `per_page` دارند؛ پیش‌فرض معمولاً ۲۰ و سقف ۱۰۰ است (قوانین حداکثر ۵۰، رسانه حداکثر ۳۰).

| بخش | routeهای آماده | ورودی اصلی |
|---|---|---|
| اتاق | `GET/POST /rooms`، `GET/PUT/PATCH/DELETE /rooms/{room}` | `name`, `description`, `base_capacity`, `extra_capacity`, اختیاری `amenity_ids` |
| پلن وعدهٔ اتاق | `GET/POST /rooms/{room}/meal-plans`، `GET/PUT/PATCH/DELETE /rooms/{room}/meal-plans/{mealPlan}` | `name`, `description` |
| امکانات هتل | `POST/DELETE /amenities/{amenity}` | شناسهٔ امکان در مسیر |
| امکانات اتاق | `POST/DELETE /rooms/{room}/amenities/{amenity}` | شناسهٔ امکان در مسیر |
| قوانین | `GET/POST /policies`، `GET/PUT/PATCH/DELETE /policies/{policy}` | `title`, `body`, `sort_order` |
| دسته‌بندی گالری | `GET/POST /gallery/categories`، `GET/PUT/PATCH/DELETE /gallery/categories/{category}` | `name`, `slug`, `sort_order` |
| رسانهٔ هتل | `GET/POST /gallery/media`, `PUT /gallery/media/order`, `DELETE /gallery/media/{media}` | بارگذاری چندبخشی: `file`, `gallery_category_id`; ترتیب: آرایهٔ `media` با `id` و `sort_order` |
| نظرهای هتل | `GET /reviews`, `PATCH /reviews/{review}` | فهرست اختیاری `is_approved`; ویرایش `is_approved`, `manager_reply` |

اتاق‌ها ظرفیت پایه و ظرفیت نفر اضافه دارند؛ قیمت جداگانه‌ای برای نفر اضافه وجود ندارد. پلن وعده نیز فعلاً قیمت ندارد. امکانات از دسته‌بندی‌ها و امکانات موجود استفاده می‌کنند. `POST` اتصال و `DELETE` جداسازی امکان از pivot را انجام می‌دهند.

ترتیب قوانین با `sort_order` تنظیم و فهرست بر اساس آن مرتب می‌شود. فهرست نظر مدیریت همهٔ نظرها را شامل می‌شود؛ فیلتر `is_approved=true/false` در دسترس است. schema فعلی فقط وضعیت تأیید دودویی دارد و وضعیت «ردشده» را از «در انتظار» تفکیک نمی‌کند. پاسخ مدیر با `manager_reply` ثبت می‌شود و `manager_replied_at` خودکار به‌روز می‌شود. API عمومی همچنان فقط نظرهای تأییدشده را ارائه می‌کند و ثبت عمومی نظر وجود ندارد.

دسته‌بندی گالری در schema فعلی سراسری است (به هتل وابسته نیست)؛ routeهای مدیریت آن برای دسترسی از مسیر هتل قرار دارند، ولی ساخت/ویرایش دسته روی همین فهرست مشترک اعمال می‌شود. رسانه از رابطهٔ polymorphic هتل به جدول `media` وصل و به یک دستهٔ گالری تخصیص داده می‌شود. دسته‌بندی با `gallery_category_id` انجام می‌شود. حذف دسته، مطابق کلید خارجی فعلی، رسانه‌های آن را بدون دسته باقی می‌گذارد.

بارگذاری با `multipart/form-data` و دیسک `public` انجام می‌شود. تصویرهای `jpg`, `jpeg`, `png`, `webp` تا ۴ مگابایت و ویدیوهای `mp4`, `webm`, `ogg` تا ۲۰ مگابایت پذیرفته می‌شوند؛ نوع فایل نیز با محتوای MIME بررسی می‌شود. ویدیو فقط از route رسانهٔ هتل قابل بارگذاری است. برای ارائهٔ URL عمومی فایل‌ها، لینک storage را در محیط اجرا با `php artisan storage:link` ایجاد کنید. حذف رسانه فایل و رکورد مربوط را از طریق Media Library حذف می‌کند.

نمونهٔ بارگذاری:

```http
POST /api/v1/admin/hotels/12/gallery/media
Authorization: Bearer <token>
Accept: application/json
Content-Type: multipart/form-data
```

فیلدهای فرم: `file` (فایل تصویر/ویدیو) و `gallery_category_id` (شناسهٔ دسته‌بندی).

نمونهٔ ترتیب‌دهی:

```json
{
  "media": [
    {"id": 41, "sort_order": 0},
    {"id": 45, "sort_order": 1}
  ]
}
```

نمونهٔ پاسخ موفق برای عملیات تغییر:

```json
{
  "data": {"id": 7, "name": "اتاق دو تخته", "base_capacity": 2, "extra_capacity": 1},
  "message": "Room updated successfully."
}
```

## API عمومی آماده

همهٔ فهرست‌ها صفحه‌بندی Laravel دارند: `page` شمارهٔ صفحه و `per_page` تعداد نتایج (پیش‌فرض ۲۰، بازهٔ مجاز ۱ تا ۱۰۰) است. جست‌وجوی `q` فقط در همان بخش اجرا می‌شود؛ جست‌وجوی هتل فقط در `name` و `description` است.

| روش و مسیر | پارامترها | توضیح |
|---|---|---|
| `GET /api/v1/hotels` | `q`, `city_id`, `is_hunt`, `meal_plan`, `page`, `per_page` | فهرست هتل‌های فعال و منتشرشده؛ `meal_plan` نام دقیق پلن وعدهٔ متصل به یکی از اتاق‌های هتل است. |
| `GET /api/v1/hotels/{slug}` | — | جزئیات هتل فعال و منتشرشده، شامل شهر، خیابان، امکانات، اتاق‌ها و ظرفیت، پلن‌های وعده، گالری، قوانین و میانگین امتیاز. |
| `GET /api/v1/hotels/{slug}/reviews` | `page`, `per_page` | فقط نظرهای تأییدشدهٔ هتل فعال و منتشرشده. |
| `GET /api/v1/cities` | `q`, `page`, `per_page` | فهرست شهرها؛ `q` در نام شهر جست‌وجو می‌کند. |
| `GET /api/v1/cities/{city_slug}/streets` | `q`, `page`, `per_page` | خیابان‌های همان شهر؛ `q` فقط در نام خیابان جست‌وجو می‌کند. |
| `GET /api/v1/amenity-categories` | `q`, `page`, `per_page` | فهرست دسته‌بندی امکانات؛ جست‌وجو فقط در نام دسته است. |
| `GET /api/v1/amenities` | `q`, `category_id`, `page`, `per_page` | فهرست امکانات؛ جست‌وجو فقط در نام امکان است و می‌توان آن را با شناسهٔ دسته محدود کرد. |
| `GET /api/v1/health` | — | بررسی دسترس‌پذیری سرویس. |

هتل غیرفعال یا منتشرنشده در فهرست و جزئیات عمومی و نظرهایش نمایش داده نمی‌شود؛ جزئیات و نظرهای چنین هتلی پاسخ `404` می‌دهند. Resourceها فقط فیلدهای نمایشی را برمی‌گردانند؛ وضعیت‌های مدیریتی و `is_approved` در پاسخ عمومی نیستند.

نمونهٔ خلاصهٔ عضو فهرست هتل:

```json
{
  "id": 12,
  "name": "نام هتل",
  "slug": "hotel-slug",
  "description": "توضیح هتل",
  "average_rating": 4.5,
  "city": {
    "id": 3,
    "name": "نام شهر",
    "slug": "city-slug"
  }
}
```

فهرست‌ها پاسخ صفحه‌بندی‌شده با `data`، `links` و `meta` می‌دهند و `message` در همان سطح قرار دارد. نمونهٔ `meta` شامل شماره و اندازهٔ صفحه، تعداد کل و آخرین صفحه است.

## فیلترهای هتل

- پشتیبانی می‌شوند: جست‌وجوی `q` در نام و توضیح هتل، `city_id`، `is_hunt` و تطبیق دقیق نام `meal_plan` در پلن‌های اتاق.
- هنوز پشتیبانی نمی‌شوند: نوع/ستارهٔ هتل، محدودهٔ هتل و تعداد تخت؛ فیلد متناظری برای این موارد در schema فعلی نیست. ظرفیت پایه و ظرفیت اضافه، تعداد تخت محسوب نمی‌شوند.
- هنوز پشتیبانی نمی‌شود: بازهٔ قیمت؛ جدول قیمت روزانه/تقویمی هنوز ساخته نشده است و این فیلتر به مرحلهٔ قیمت‌گذاری وابسته است.

## قالب پاسخ موفق

endpoint سلامت پاسخ HTTP `200` با این ساختار برمی‌گرداند:

```json
{
  "data": {
    "status": "ok"
  },
  "message": "API is available."
}
```

این قالب فعلاً قرارداد endpoint سلامت است. قالب عمومی پاسخ سایر منابع، همراه با پیاده‌سازی آن منابع در مراحل بعدی تثبیت خواهد شد.

## خطاها

در این مرحله قالب خطای اختصاصی و یکسانی برای API تعریف نشده است. Laravel خطاها را بر اساس نوع خطا و درخواست JSON برمی‌گرداند؛ برای مثال خطاهای اعتبارسنجی شامل `message` و جزئیات فیلدها در `errors` هستند. endpoint سلامت ورودی نمی‌پذیرد و خطای اعتبارسنجی برای آن تعریف نشده است. قرارداد خطای نهایی برای منابع آینده باید پیش از پیاده‌سازی آن‌ها مستند شود.

## Routeهای آماده

| روش | مسیر | توضیح |
|---|---|---|
| `GET` | `/api/v1/health` | بررسی دسترس‌پذیری API؛ پاسخ `200` در صورت پاسخ‌گو بودن سرویس |
| `GET` | `/api/v1/hotels` | فهرست هتل‌های عمومی |
| `GET` | `/api/v1/hotels/{slug}` | جزئیات هتل عمومی |
| `GET` | `/api/v1/hotels/{slug}/reviews` | نظرهای تأییدشده |
| `GET` | `/api/v1/cities` | فهرست شهرها |
| `GET` | `/api/v1/cities/{city_slug}/streets` | خیابان‌های یک شهر |
| `GET` | `/api/v1/amenity-categories` | دسته‌بندی امکانات |
| `GET` | `/api/v1/amenities` | فهرست امکانات |
| `POST` | `/api/v1/admin/auth/login` | ورود مدیر؛ عمومی ولی محدودشده با rate limit |
| `POST` | `/api/v1/admin/auth/logout` | خروج و ابطال توکن جاری؛ مدیر لازم است |
| `GET` | `/api/v1/admin/auth/me` | اطلاعات کاربر جاری؛ مدیر لازم است |
| `GET/POST` | `/api/v1/admin/cities` | فهرست صفحه‌بندی‌شده و ایجاد شهر |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/cities/{city}` | جزئیات، ویرایش و حذف شهر |
| `GET/POST` | `/api/v1/admin/streets` | فهرست صفحه‌بندی‌شده و ایجاد خیابان |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/streets/{street}` | جزئیات، ویرایش و حذف خیابان |
| `GET/POST` | `/api/v1/admin/amenity-categories` | فهرست صفحه‌بندی‌شده و ایجاد دسته |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/amenity-categories/{amenity_category}` | جزئیات، ویرایش و حذف دسته |
| `GET/POST` | `/api/v1/admin/amenities` | فهرست صفحه‌بندی‌شده و ایجاد امکان |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/amenities/{amenity}` | جزئیات، ویرایش و حذف امکان |
| `GET/POST` | `/api/v1/admin/hotels` | فهرست مدیریت و ایجاد هتل |
| `GET/PUT/PATCH` | `/api/v1/admin/hotels/{hotel}` | جزئیات و ویرایش هتل |
| `GET/POST` | `/api/v1/admin/hotels/{hotel}/rooms` | فهرست صفحه‌بندی‌شده و ایجاد اتاق |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}` | جزئیات، ویرایش و حذف اتاق |
| `GET/POST` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans` | فهرست و ایجاد پلن وعده |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | جزئیات، ویرایش و حذف پلن |
| `POST/DELETE` | `/api/v1/admin/hotels/{hotel}/amenities/{amenity}` | اتصال و جداسازی امکان هتل |
| `POST/DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/amenities/{amenity}` | اتصال و جداسازی امکان اتاق |
| `GET/POST` | `/api/v1/admin/hotels/{hotel}/policies` | فهرست صفحه‌بندی‌شده و ایجاد قانون |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/hotels/{hotel}/policies/{policy}` | جزئیات، ویرایش و حذف قانون |
| `GET/POST` | `/api/v1/admin/hotels/{hotel}/gallery/categories` | فهرست دسته‌های مشترک و ایجاد دسته |
| `GET/PUT/PATCH/DELETE` | `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}` | جزئیات، ویرایش و حذف دسته |
| `GET/POST` | `/api/v1/admin/hotels/{hotel}/gallery/media` | فهرست صفحه‌بندی‌شده و بارگذاری رسانه |
| `PUT` | `/api/v1/admin/hotels/{hotel}/gallery/media/order` | ترتیب‌دهی رسانه‌های همین هتل |
| `DELETE` | `/api/v1/admin/hotels/{hotel}/gallery/media/{media}` | حذف رسانهٔ همین هتل |
| `GET` | `/api/v1/admin/hotels/{hotel}/reviews` | فهرست صفحه‌بندی‌شدهٔ نظرهای هتل |
| `PATCH` | `/api/v1/admin/hotels/{hotel}/reviews/{review}` | تأیید/عدم تأیید و پاسخ مدیر |

## Routeهای آینده (پیاده‌سازی‌نشده)

موارد زیر صرفاً برنامهٔ مراحل بعدی هستند و اکنون route قابل فراخوانی ندارند:

- مدیریت محتوای سایت در داشبورد
- مقاله، جاذبه، لندینگ، بنر و sitemap
- سیاست ثبت عمومی نظر هنوز مشخص نشده و فرم آن وجود ندارد.
- رزرو آنلاین و پرداخت؛ طبق محدودهٔ فعلی در برنامه نیستند.

قیمت‌گذاری روزانه و تقویمی نیز برای مرحلهٔ بعد گذاشته شده و endpoint یا جدول قیمت در این مرحله وجود ندارد. برای این مرحله دادهٔ واقعی یا محرمانه‌ای در seeder اضافه نشده است.
