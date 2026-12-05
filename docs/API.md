# راهنمای API پروژه

`DELETE /api/v1/admin/gallery/media/{media}` برای حذف صریح رسانهٔ مستقل و بدون ارتباط گالری اضافه شده است؛ رسانهٔ در حال استفاده پاسخ ۴۰۹ می‌دهد. حذف ارتباط گالری هتل فایل را حذف نمی‌کند. این بخش همچنان ناقص و در runtime تأییدنشده است.

**وضعیت رسانهٔ مشترک:** پیاده‌سازی مالک مستقل در حال تکمیل است؛ مسیرهای گالری فعلی هنوز از مالک هتل استفاده می‌کنند و حذف موجود فایل را حذف می‌کند. API رسانهٔ مشترک هنوز آماده نیست و migration مالک مستقل نباید تا تکمیل یکپارچه‌سازی اجرا شود.

## ارتباط هتل و جاذبه — Phase 07-E

`GET /api/v1/admin/hotels/{hotel}/attractions` فهرست صفحه‌بندی‌شدهٔ ارتباط‌هاست؛ `POST`, `PUT`, `PATCH`, `DELETE` در مسیر `/api/v1/admin/hotels/{hotel}/attractions/{attraction}` اتصال، ویرایش یا جداسازی را انجام می‌دهند. این مسیرها نیازمند Sanctum Bearer و نقش admin هستند. جست‌وجو و فیلتر جاذبه از فهرست مدیریتی جاذبهٔ موجود انجام می‌شود. اتصال تکراری ۴۰۹ و ارتباط ناموجود برای همان هتل ۴۰۴ است.

فاصلهٔ nullable برحسب متر و زمان‌های nullable برحسب دقیقه اعداد صحیح غیرمنفی هستند؛ `sort_order` ترتیب نمایش است. جزئیات عمومی هتل آرایهٔ `attractions` را با فاصلهٔ متر و کیلومتر و فقط جاذبه‌ها و نوع‌های فعال برمی‌گرداند. برای جزئیات و مثال‌ها به مستندات مستقل مسیر مراجعه کنید. cache اختصاصی هتل فعلاً وجود ندارد و invalidation به Phase 16 مربوط است.

## مدیریت جاذبه و نوع جاذبه — Phase 07-D

مسیرهای مدیریتی `attraction-types` و `attractions` در `/api/v1/admin` با Sanctum Bearer و نقش `admin` محافظت می‌شوند. هر کدام `GET/POST` فهرست و ایجاد، و `GET/PUT/PATCH/DELETE` برای شناسه دارند. فهرست‌ها `q`, `is_active`, `page`, `per_page` و جاذبه‌ها علاوه بر آن `city_id` و `attraction_type_id` می‌پذیرند. جزئیات هر مسیر در `docs/routes/` است.

ایجاد نوع `name`, `slug` می‌خواهد و `is_active`, `sort_order` اختیاری‌اند. ایجاد جاذبه `name`, `city_id`, `attraction_type_id` می‌خواهد؛ `address` و `description` اختیاری و nullable و وضعیت و ترتیب اختیاری‌اند. `PUT/PATCH` فقط فیلدهای ارسالی را تغییر می‌دهد. حذف نوع دارای جاذبه با ۴۰۹ رد می‌شود. Attributes مستندات OpenAPI برای این مسیرها اضافه شده‌اند؛ تولید JSON، migration و تست‌ها در این محیط اجرا نشده‌اند.

## وضعیت این مستند

این سند وضعیت backend را از API قابل‌فراخوانی جدا می‌کند. endpoint سلامت، routeهای عمومی و API مدیریت احراز هویت‌شدهٔ شهر، خیابان، امکانات، هتل و بخش‌های وابسته به هتل آماده‌اند.

برای هر route ثبت‌شده یک صفحهٔ Markdown مستقل در [docs/routes/README.md](routes/README.md) وجود دارد. Swagger UI و OpenAPI 3.1 نیز برای مرور قراردادها فراهم شده‌اند؛ روش دسترسی و تولید در [docs/SWAGGER.md](SWAGGER.md) آمده است. Markdown مستقل هر route همچنان مرجع جزئیات endpoint است.

قرارداد مشترک پاسخ و Exceptionهای API، headerها، pagination و schema دقیق Resourceها در [API-CONVENTIONS.md](API-CONVENTIONS.md) آمده است.

## وضعیت پوشش OpenAPI

Source Attributes فعلی ۱۴۵ عملیات HTTP از ۹۸ نام route نسخهٔ v1 را پوشش می‌دهند. ورودی‌های JSON به schema مشخص Form Request وصل شده‌اند؛ عملیات ایجاد و ویرایش schemaهای مجزا دارند. پاسخ هر عملیات نیز envelope نوع‌دار و Resource متناظر، شامل حالت صفحه‌بندی، مجموعه، خروجی خالی، سلامت و ورود را ارجاع می‌دهد. schemaهای دقیق در `app/OpenApi/` و فهرست صفحات Markdown route در [README](routes/README.md) نگهداری می‌شوند.

تست `SwaggerDocumentationTest` تطبیق دوطرفهٔ route/method و OpenAPI، Security، schemaهای ورودی/خروجی و pagination را انجام می‌دهد. چون PHP در محیط Codex در دسترس نبود، این تست و تولید دوبارهٔ سند از این محیط اجرا نشده‌اند؛ ابتدا در ریشهٔ پروژه `php artisan l5-swagger:generate` و سپس `php artisan test --filter=SwaggerDocumentationTest` را اجرا کنید. فایل `storage/api-docs/api-docs.json` تا بازتولید پس از این تغییرات stale است.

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
| `provinces` | استان با slug یکتا، توضیح و ترتیب نمایش؛ استان چند شهر دارد و می‌تواند تصویر شاخص داشته باشد. |
| `cities` | شهر؛ province_id برای داده‌های قدیمی nullable است، ولی ایجاد شهر جدید استان می‌خواهد. شهر چند خیابان و هتل دارد و پرچم/ترتیب مستقل صفحهٔ اصلی و مقاله دارد. |
| `streets` | خیابان متعلق به یک شهر؛ هتل می‌تواند خیابان نداشته باشد. کلید خارجی مرکب مانع اتصال هتل به خیابانی از شهر دیگر می‌شود. |
| `amenity_categories` | دسته‌بندی امکانات با ترتیب نمایش. |
| `amenities` | امکان متعلق به یک دسته؛ امکان می‌تواند به چند هتل و اتاق وصل شود. |
| `hotel_types` | نوع قابل مدیریت هتل؛ غیرفعال‌سازی نوع وابسته مجاز است، حذف نوع متصل به هتل با `409` رد می‌شود. |
| `hotels` | هتل متعلق به شهر، با نوع اختیاری برای نگاشت داده‌های قدیمی و خیابان اختیاری. `is_hunt` همان گزینهٔ هتل ویژه است. `is_active` و `is_published` باید هر دو true باشند تا عمومی شود. |
| `rooms` | اتاق متعلق به هتل، با `base_capacity` و `extra_capacity`. تعداد و نوع تخت در schema فعلی نیست و باید در مرحلهٔ تکمیل اتاق اضافه شود؛ فیلتر هتل بر تعداد تخت لازم نیست. |
| `room_meal_plans` | پلن وعدهٔ غذایی متعلق به اتاق؛ نرخ روزانه/تقویمی هنوز مدل نشده است. |
| `gallery_categories` | دسته‌بندی مشترک رسانه‌های گالری. |
| `media` | جدول polymorphic موجود Spatie؛ دسته‌بندی گالری حفظ شده است. مجموعه‌های `featured_image` (استان/شهر/هتل) و `intro_video` (فقط هتل) تک‌فایلی و جدا از گالری هستند. |
| `hotel_policies` | قانون متعلق به هتل، با ترتیب نمایش. |
| `hotel_reviews` | نظر متعلق به هتل با امتیاز ۱ تا ۵، نام نویسنده، متن، وضعیت تأیید و پاسخ مدیر. |

روابط Eloquent متناظر در مدل‌ها تعریف شده‌اند. `Hotel::average_rating` فقط از نظرهای تأییدشده میانگین می‌گیرد؛ اگر نظر تأییدشده‌ای وجود نداشته باشد مقدار آن `null` است و مقدار میانگین تا دو رقم اعشار گرد می‌شود.

Form Requestهای مدل‌ها داده‌های ایجاد و ویرایش را اعتبارسنجی می‌کنند. ثبت عمومی نظر در سورس route ندارد، اما نیاز قطعی بعدی است: API ثبت نظر بدون عضویت باید در مرحلهٔ نظرات اضافه شود. `UpdateHotelReviewRequest` اکنون فقط در مدیریت برای تغییر تأیید و پاسخ مدیر استفاده می‌شود.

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

`POST /api/v1/admin/auth/logout` توکن جاری را باطل می‌کند و `GET /api/v1/admin/auth/me` اطلاعات پایهٔ کاربر جاری را می‌دهد. Login عمومی و rate-limited است؛ logout/me و APIهای مدیریت با `auth:sanctum` و نقش `admin` محافظت شده‌اند. درخواست محافظت‌شدهٔ بدون احراز هویت `401` و کاربر احرازشدهٔ بدون نقش مدیر `403` می‌گیرد.

نشست‌های Sanctum متعلق به مدیر جاری از `GET /api/v1/admin/auth/sessions` دریافت می‌شوند؛ `DELETE /api/v1/admin/auth/sessions/{session}` فقط همان توکن متعلق به کاربر جاری را باطل می‌کند و `POST /api/v1/admin/auth/logout-all` همهٔ توکن‌های او، از جمله توکن درخواست جاری، را باطل می‌کند. پاسخ فهرست نشست صفحه‌بندی‌شده است و توکن خام یا hash برنمی‌گرداند.

مدیریت کاربران فقط برای نقش فعلی `admin` در دسترس است: `GET /api/v1/admin/users` با `q` اختیاری برای جست‌وجوی نام/ایمیل و `page`/`per_page`، `GET /api/v1/admin/users/{user}`، `POST /api/v1/admin/users` و `PATCH /api/v1/admin/users/{user}`. ایجاد کاربر نام، ایمیل یکتا، گذرواژهٔ حداقل ۱۲ نویسه و تأیید آن می‌خواهد. ویرایش فقط نام و ایمیل را می‌پذیرد. انتساب role/permission از این API ممنوع است و کاربر ساخته‌شده خودکار مدیر نمی‌شود. تغییر گذرواژه توسط مدیر، حذف کاربر و فعال/غیرفعال‌سازی به تأیید سیاست مالک نیاز دارند و فعلاً route ندارند.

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

در بدنهٔ هتل، `street_id` اختیاری و nullable است؛ خیابان باید به همان شهر تعلق داشته باشد. مقادیر `amenity_ids` آرایه‌ای از شناسهٔ امکانات است. `is_hunt` در مدیریت قابل تغییر و در Resource عمومی برای نمایش هتل ویژه برگردانده می‌شود؛ `is_active` و `is_published` فقط مدیریتی‌اند. حذف شهری که خیابان یا هتل دارد، خیابانی که به هتل وصل است، و دسته‌ای که امکان دارد با `409` رد می‌شود.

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
| رسانهٔ هتل | `GET/POST /gallery/media`, `PATCH /gallery/media/{media}/category`, `PUT /gallery/media/order`, `DELETE /gallery/media/{media}` | بارگذاری چندبخشی: `file` قدیمی برای یک تصویر/ویدیو یا `files[]` برای چند تصویر، همراه `gallery_category_id`; تغییر دسته با `gallery_category_id` یا `null`; ترتیب: آرایهٔ `media` با `id` و `sort_order` |
| نظرهای هتل | `GET /reviews`, `PATCH /reviews/{review}` | فهرست اختیاری `is_approved`; ویرایش `is_approved`, `manager_reply` |

اتاق‌ها اکنون ظرفیت پایه و ظرفیت نفر اضافه دارند؛ تعداد و نوع تخت هنوز به schema و Resource افزوده نشده است. قیمت‌های پایه، کودک و نفر اضافه نیز در سورس نیستند. تصمیم محصول این است که قیمت کودک/نفر اضافه مدیریت و نمایش داده شود، اما در محاسبهٔ نرخ براساس تعداد نفرات دخالت نکند؛ قیمت پایه فقط برای نمایش است و جای نرخ روزانه را نمی‌گیرد. امکانات از دسته‌بندی‌ها و امکانات موجود استفاده می‌کنند. `POST` اتصال و `DELETE` جداسازی امکان از pivot را انجام می‌دهند.

ترتیب قوانین با `sort_order` تنظیم و فهرست بر اساس آن مرتب می‌شود. فهرست نظر مدیریت همهٔ نظرها را شامل می‌شود؛ فیلتر `is_approved=true/false` در دسترس است. schema فعلی فقط وضعیت تأیید دودویی دارد. پاسخ مدیر با `manager_reply` ثبت می‌شود و `manager_replied_at` خودکار به‌روز می‌شود. API عمومی فقط نظرهای تأییدشده را ارائه می‌کند. ثبت عمومی نظر بدون عضویت لازم است اما route آن هنوز پیاده نشده است.

دسته‌بندی گالری در schema فعلی سراسری است (به هتل وابسته نیست)؛ routeهای مدیریت آن برای دسترسی از مسیر هتل قرار دارند، ولی ساخت/ویرایش دسته روی همین فهرست مشترک اعمال می‌شود. رسانه از رابطهٔ polymorphic هتل به جدول `media` وصل و به یک دستهٔ گالری تخصیص داده می‌شود. دسته‌بندی با `gallery_category_id` انجام می‌شود و route تغییر دسته، آن را به یک دستهٔ دیگر یا `null` می‌برد. حذف دسته، مطابق کلید خارجی فعلی، رسانه‌های آن را بدون دسته باقی می‌گذارد. برای upload دسته‌ای همهٔ فایل‌ها پیش از ذخیره اعتبارسنجی می‌شوند؛ ورودی نامعتبر باعث ذخیره‌نشدن کل دسته می‌شود. حذف موجود در `DELETE /gallery/media/{media}` رکورد Media Library و فایل را حذف می‌کند؛ اتصال چندمنبعی و جداسازی بدون حذف فعلاً توسط schema polymorphic فعلی پشتیبانی نمی‌شود.

بارگذاری با `multipart/form-data` و disk موجود `public` در Media Library انجام می‌شود. نوع فایل با `fileinfo` از بایت‌های آپلودشده تشخیص داده می‌شود؛ تصویر decode می‌شود و ساختار container/track ویدیویی بررسی می‌شود. `Content-Type` کلاینت نادیده گرفته می‌شود، و پسوند اصلی باید با نوع واقعی سازگار باشد. پسوند ناسازگار، تصویر خراب/خالی، فایل فاقد ساختار رسانهٔ مجاز، فرمت غیرمجاز، فایل اجرایی و OGG صوتی رد می‌شوند. فایل نامعتبر پیش از ذخیره‌سازی در Media Library رد می‌شود. ویدیو در این پیاده‌سازی با decoder کامل رمزگشایی نمی‌شود؛ سناریوهای fixture واقعی ویدیویی در محیط حاضر قابل اجرا نبودند و پیش از بهره‌برداری باید با نمونه‌های واقعی راستی‌آزمایی شوند. نام ذخیره‌شده UUID تصادفی با پسوند canonical دارد؛ مسیر را Media Library می‌سازد.

| نوع | پسوند مجاز | MIME واقعی مورد انتظار | سقف |
|---|---|---|---:|
| JPEG | `jpg`, `jpeg` | `image/jpeg` | ۴ MiB (4,194,304 بایت) |
| PNG | `png` | `image/png` | ۴ MiB (4,194,304 بایت) |
| WebP | `webp` | `image/webp` | ۴ MiB (4,194,304 بایت) |
| MP4 | `mp4` | `video/mp4` یا `application/mp4` همراه ساختار video track معتبر | ۲۰ MiB (20,971,520 بایت) |
| WebM | `webm` | `video/webm` همراه EBML و video track معتبر | ۲۰ MiB (20,971,520 بایت) |
| OGG ویدیویی | `ogg` | ظرف OGG همراه امضای stream ویدیویی Theora؛ MIMEهای generic مانند `application/ogg` یا `audio/ogg` فقط در صورت تشخیص video stream بررسی می‌شوند | ۲۰ MiB (20,971,520 بایت) |

OGG صوتی (از جمله Vorbis/Opus بدون Theora) پذیرفته نمی‌شود. سقف‌ها بر حسب بایت و inclusive هستند: فایل دقیقاً در سقف قبول می‌شود و یک بایت بیشتر رد خواهد شد. پردازشگر PHP وب و reverse proxy باید برای دریافت فایل ۲۰ MiB به‌علاوهٔ سربار multipart تنظیم شده باشند؛ محدودیت زیرساخت ممکن است پیش از API با `413` پاسخ دهد.

نمونهٔ درخواست (مسیر مدیریتی نیازمند Bearer token با نقش `admin` است):

```sh
curl -X POST 'https://api.example.test/api/v1/admin/hotels/12/gallery/media' \
  -H 'Authorization: Bearer <token>' \
  -H 'Accept: application/json' \
  -F 'gallery_category_id=3' \
  -F 'file=@hotel.webp;type=image/webp'
```

پاسخ موفق `201 Created` از قالب فعلی `{ "data": { "id", "name", "mime_type", "url", "category" }, "message" }` پیروی می‌کند. فایل خراب، نوع/پسوند ناسازگار، فرمت غیرمجاز و عبور از سقف با `422 Unprocessable Entity` و خطای فیلد `file` رد می‌شوند؛ نمونه:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "file": ["فایل باید رسانهٔ معتبر و مجاز با پسوند سازگار باشد و از سقف حجم همان نوع بیشتر نباشد."]
  }
}
```

وضعیت‌های مهم: `201` بارگذاری موفق، `401` بدون احراز هویت، `403` کاربر بدون نقش admin، `404` هتل ناموجود، `422` فایل/دستهٔ نامعتبر؛ `413` ممکن است از محدودیت وب‌سرور/PHP پیش از رسیدن درخواست به Laravel برگردد. برای URL عمومی فایل‌ها، لینک storage را در محیط اجرا با `php artisan storage:link` ایجاد کنید. حذف رسانه فایل و رکورد مربوط را از طریق Media Library حذف می‌کند.

نمونهٔ بارگذاری:

```http
POST /api/v1/admin/hotels/12/gallery/media
Authorization: Bearer <token>
Accept: application/json
Content-Type: multipart/form-data
```

فیلدهای فرم: `gallery_category_id` (شناسهٔ دسته‌بندی) و یکی از `file` (یک تصویر/ویدیوی موجود در قرارداد قبلی) یا `files[]` (یک یا چند تصویر). فایل‌ها باید از فرمت، محتوای واقعی و سقف‌های حجم مستندشده در صفحهٔ مستقل route پیروی کنند؛ ترکیب هم‌زمان دو فیلد مجاز نیست.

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
  "data": {
    "id": 7,
    "name": "اتاق دو تخته",
    "description": null,
    "base_capacity": 2,
    "extra_capacity": 1,
    "amenities": [],
    "meal_plans": []
  },
  "message": "Room updated successfully."
}
```

## API عمومی آماده

همهٔ فهرست‌ها صفحه‌بندی Laravel دارند: `page` شمارهٔ صفحه و `per_page` تعداد نتایج (پیش‌فرض ۲۰، بازهٔ مجاز ۱ تا ۱۰۰) است. جست‌وجوی `q` فقط در همان بخش اجرا می‌شود؛ جست‌وجوی هتل فقط در `name` و `description` است.

| روش و مسیر | پارامترها | توضیح |
|---|---|---|
| `GET /api/v1/hotels` | `q`, `city_id`, `hotel_type_id`, `is_hunt`, `meal_plan`, `page`, `per_page` | فهرست کارت هتل؛ جست‌وجو در نام/توضیح، ترتیب هتل ویژه سپس sort_order و نام؛ description کامل در کارت نیست. |
| `GET /api/v1/hotels/{slug}` | — | جزئیات کامل هتل فعال و منتشرشده، شامل مشخصات ساختمان/اقامت و رسانهٔ ویژه. |
| `GET /api/v1/hotels/{slug}/reviews` | `page`, `per_page` | فقط نظرهای تأییدشدهٔ هتل فعال و منتشرشده. |
| `GET /api/v1/cities` | `q`, `page`, `per_page` | فهرست شهرها؛ `q` در نام شهر جست‌وجو می‌کند. |
| `GET /api/v1/cities/{city_slug}` | — | جزئیات شهر با توضیح، استان و تصویر شاخص. |
| `GET /api/v1/provinces` | `q`, `page`, `per_page` | فهرست استان‌ها و تصویر شاخص. |
| `GET /api/v1/provinces/{province_slug}/cities` | `q`, `page`, `per_page` | شهرهای همان استان. |
| `GET /api/v1/hotel-types` | `q`, `page`, `per_page` | فقط انواع فعال هتل. |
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
  "short_description": "توضیح کوتاه نمایشی",
  "is_hunt": false,
  "star_rating": 4,
  "average_rating": 4.5,
  "reviews_count": 12,
  "city": {
    "id": 3,
    "name": "نام شهر",
    "slug": "city-slug",
    "short_description": null,
    "province": {"id": 2, "name": "استان نمونه", "slug": "province-slug", "featured_image": null},
    "featured_image": null
  }
}
```

فهرست‌ها پاسخ صفحه‌بندی‌شده با `data`، `links` و `meta` می‌دهند و `message` در همان سطح قرار دارد. نمونهٔ `meta` شامل شماره و اندازهٔ صفحه، تعداد کل و آخرین صفحه است.

## فیلترهای هتل

- پشتیبانی می‌شوند: جست‌وجوی `q` در نام و توضیح هتل، `city_id`، `is_hunt` و تطبیق دقیق نام `meal_plan` در پلن‌های اتاق.
- فیلتر نوع (`hotel_type_id`) پشتیبانی می‌شود. فیلتر ستاره فعلاً پیاده‌سازی نشده و در مرحلهٔ تکمیل جست‌وجو/فیلتر اضافه می‌شود. نوع غیرفعال در فهرست عمومی نیست و برای فیلتر نیز پذیرفته نمی‌شود.
- فیلتر خیابان، محدوده/منطقه و تعداد تخت نیاز نیست و نباید اضافه شود. تعداد و نوع تخت مشخصهٔ نمایشی اتاق است و هنوز در schema موجود نیست.
- هنوز پشتیبانی نمی‌شود: بازهٔ قیمت؛ جدول قیمت روزانه/تقویمی هنوز ساخته نشده است و این فیلتر به مرحلهٔ قیمت‌گذاری وابسته است.

## تکمیل Phase 06: جغرافیا و دادهٔ پایهٔ هتل

این بخش، توصیف‌های قدیمی‌تر همین فایل دربارهٔ فیلدهای گمشده را برای routeهای فعلی جایگزین می‌کند. Migrationهای افزایشی ایجاد شده‌اند اما اجرا نشده‌اند؛ تا اعمال آن‌ها endpointهای مرتبط روی دیتابیسی که schema قدیمی دارد در دسترس عملیاتی نیستند.

- `is_hunt` همان «هتل ویژه» است و در کارت عمومی به‌صورت Boolean نمایش داده می‌شود. فیلد دوم ساخته نشده است.
- اطلاعات هتل شامل `name` اجباری، `full_name` اختیاری، `description` متن کامل، `short_description` تا ۵۰۰ نویسه، `hotel_type_id`، `star_rating` nullable از ۱ تا ۵، `address`، سال ساخت/بازسازی شمسی، طبقات، تعداد مستقل کل اتاق هتل، ساعت ورود/خروج `HH:mm` و `sort_order` است. استان از `city.province` به دست می‌آید؛ `province_id` در جدول هتل نداریم. `description` سقف مصنوعی ۲۰۰۰۰ ندارد.
- سال‌های ساخت و بازسازی در صورت ارسال باید سال شمسی مثبت و حداکثر سال جاری باشند؛ بازسازی پیش از ساخت رد می‌شود. تعداد طبقه و کل اتاق فقط اگر مقدار داشته باشند باید مثبت باشند. ساعت‌ها nullable هستند.
- فهرست هتل `description` و فیلدهای داخلی را برنمی‌گرداند؛ جزئیات آن را برمی‌گرداند. `is_hunt` برای ترتیب (نزولی)، سپس `sort_order` و نام استفاده می‌شود.
- شهرهای قدیمی می‌توانند province_id تهی داشته باشند؛ ایجاد شهر جدید به استان نیاز دارد. شهر دو پرچم نمایشی مستقل `is_featured_homepage` و `is_featured_blog` و ترتیب‌های `homepage_sort_order` و `blog_sort_order` دارد. اگر هر دو فیلتر ارسال شوند، ترتیب صفحهٔ اصلی اولویت دارد.
- تصویر شاخص از Media Library و collection تک‌فایلی `featured_image` مدیریت می‌شود؛ ویدیوی معرفی فقط برای هتل و collection تک‌فایلی `intro_video` است. این collectionها به گالری دسته‌بندی‌شده اضافه نمی‌شوند.
- Upload تصویر: JPG/JPEG، PNG، WebP با محدودیت ۴ MiB؛ ویدیو: MP4/WebM/OGG ویدیویی با سقف ۲۰ MiB. تشخیص با محتوای فایل انجام می‌شود، پسوند ناسازگار، تصویر خراب، OGG صوتی و فایل نامعتبر با `422` رد می‌شوند. در جایگزینی فایل قبلی تا ذخیره موفق فایل جدید حفظ می‌شود.
- Routeهای مدیریتی استان و نوع هتل CRUD هستند و `auth:sanctum` به‌همراه نقش `admin` می‌خواهند. حذف استان دارای شهر و حذف نوع دارای هتل با `409` رد می‌شود. نوع غیرفعال عمومی نیست و به هتل تازه نسبت داده نمی‌شود؛ ارتباط قبلی حفظ می‌شود.
- صفحات Markdown مستقل endpointها در [فهرست routeها](routes/README.md) قرار دارند؛ شامل چهار route عمومی جدید، CRUD مدیریت استان/نوع هتل و هشت route رسانه‌ای.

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

این قالب قرارداد endpoint سلامت است. پاسخ منابع از Laravel API Resourceهای عمومی/مدیریتی و wrapper فعلی `ApiBaseController` استفاده می‌کند؛ schema هر Resource در [API-CONVENTIONS.md](API-CONVENTIONS.md) مستند است.

## خطاها

تمام Exceptionهای مسیر `/api/*` اکنون حتی بدون `Accept: application/json` پاسخ JSON می‌دهند. خطای اعتبارسنجی `422` دارای `message` و `errors` و سایر Exceptionها دارای `message` عمومی هستند؛ status و headerهای لازم مانند `Allow` و `Retry-After` حفظ می‌شوند. Exceptionهای داخلی جزئیات SQL، مسیر فایل یا stack trace را در body نمایش نمی‌دهند. پاسخ خطا و statusهای استاندارد در [API-CONVENTIONS.md](API-CONVENTIONS.md) شرح داده شده‌اند. پاسخ‌های دستی دامنه مانند تعارض `409` ساختار فعلی `{message}` را حفظ می‌کنند.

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
| `GET` | `/api/v1/admin/auth/sessions` | نشست‌های Sanctum کاربر جاری؛ مدیر لازم است، صفحه‌بندی ثابت ۲۰ |
| `DELETE` | `/api/v1/admin/auth/sessions/{session}` | ابطال نشست متعلق به کاربر جاری؛ مدیر لازم است |
| `POST` | `/api/v1/admin/auth/logout-all` | ابطال همهٔ نشست‌های کاربر جاری، شامل جاری؛ مدیر لازم است |
| `GET` | `/api/v1/admin/users` | فهرست کاربران، جست‌وجوی نام/ایمیل و صفحه‌بندی؛ مدیر لازم است |
| `POST` | `/api/v1/admin/users` | ایجاد کاربر عادی توسط مدیر؛ مدیر لازم است |
| `GET` | `/api/v1/admin/users/{user}` | جزئیات محدود کاربر؛ مدیر لازم است |
| `PATCH` | `/api/v1/admin/users/{user}` | ویرایش نام/ایمیل؛ مدیر لازم است |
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

این قابلیت‌ها در roadmap هستند و route یا منبع اجرایی آن‌ها در این نسخه موجود نیست:

- ثبت نظر عمومی بدون عضویت؛ تأیید مدیر برای نمایش عمومی و میانگین لازم است.
- مدیریت استان‌ها و انواع هتل؛ تعداد و نوع تخت اتاق (برای مدیریت/نمایش، نه فیلتر هتل).
- قیمت پایهٔ نمایشی و قیمت کودک/نفر اضافه برای مدیریت و نمایش؛ نرخ تقویمی مستقل است. قیمت پایه جای نرخ روزانه نیست و قیمت کودک/نفر اضافه در محاسبه بر اساس تعداد نفرات دخالت نمی‌کند.
- قیمت‌گذاری تقویمی و بازهٔ قیمت.
- FAQ هتل، فقط از سؤال مادر ثابت و سؤال اختصاصی هر هتل؛ بدون سؤال مادر متغیر، placeholder یا template engine.
- مقاله، چند هتل و چند لندینگ منتخب برای هر مقاله، جاذبه، لندینگ و SEO.
- Banner و استوری تصویری/ویدیویی صفحهٔ اصلی.
- تماس با ما (مستقل از اطلاعات تماس هتل)، آمار بازدید، Autocomplete و API تجمیعی صفحهٔ اصلی.
- Sitemap خودکار و تکمیل/تأیید `robots.txt` (فایل scaffold فعلی هنوز با دامنه و sitemap production تأیید نشده است).
- رزرو آنلاین، پرداخت و حساب/ورود مهمان خارج از محدوده‌اند.

برای تمام routeهای فعلی، صفحهٔ مستقل Markdown در [docs/routes/README.md](routes/README.md) موجود است. routeهای جدید نیز باید هم‌زمان با پیاده‌سازی، صفحهٔ مستقل Markdown و Attributes متناظر OpenAPI بگیرند. Swagger جایگزین Markdown نیست و Postman Collection فعلاً ایجاد نمی‌شود. دسته‌بندی گالری فعلی حفظ و تکمیل می‌شود؛ سیستم موازی ایجاد نکنید. ساختار Role & Permission و schema دیتابیس بدون تأیید مالک تغییر نکند. Audit Log مدیریتی، فیلترهای خیابان/منطقه/تخت، اطلاعات تماس/وب/شبکه/نقشهٔ صفحهٔ هتل و FAQ پویا لازم نیستند.
