# وضعیت پیاده‌سازی فعلی

## خلاصهٔ ممیزی

مخزن بررسی‌شده `basicStructure` است. در پوشهٔ کاری تغییرات commit‌نشده و فایل‌های جدید زیادی از مراحل قبلی وجود دارد؛ این ممیزی وضعیت فعلی working tree را توصیف می‌کند و آن را با baseline پاک مقایسه نمی‌کند. هیچ‌یک از تغییرات موجود در این مرحله بازنویسی نشده‌اند.

- PHP اجرایی: `8.4.22`
- نسخهٔ نصب‌شدهٔ Laravel: `13.44.1` (قید Composer: `^13.0`)
- نسخه‌های مرتبط نصب‌شده: Sanctum `4.5.0`، Spatie Permission `8.5.1`، Media Library `11.23.14`
- MySQL فناوری هدف است؛ `.env` محلی وجود ندارد. وضعیت اتصال، اعمال migrationها و schema واقعی پایگاه داده از این ممیزی قابل تأیید نیست.
- `00-audit-existing.md` و فایل راهنمای ریشهٔ `AGENTS.md` در پروژه پیدا نشدند. `README.md` متن پیش‌فرض Laravel است؛ `docs/API.md` مستند پروژه‌ای موجود است.
- این بررسی migrationها و کد را خواند و route/version metadata را بررسی کرد؛ migration، تست خودکار یا نوشتن در پایگاه داده اجرا نشد.

## معماری و اجزای موجود

### API عمومی

پیشوند نسخه `/api/v1` است. routeهای عمومی آماده:

| مسیر | وضعیت و رفتار |
|---|---|
| `GET /health` | پاسخ سلامت ساده |
| `GET /cities` | فهرست صفحه‌بندی‌شده و جست‌وجوی نام شهر |
| `GET /cities/{city:slug}/streets` | خیابان‌های همان شهر با جست‌وجوی محلی |
| `GET /amenity-categories` | فهرست دسته‌بندی امکانات با جست‌وجوی نام |
| `GET /amenities` | امکانات با جست‌وجوی نام و فیلتر دسته |
| `GET /hotels` | هتل فعال و منتشرشده؛ جست‌وجو در نام/توضیح، شهر، `is_hunt` و نام دقیق پلن وعده |
| `GET /hotels/{hotel:slug}` | جزئیات عمومی، شامل شهر/خیابان، امکانات، اتاق‌ها و ظرفیت، پلن‌ها، رسانه، قوانین و امتیاز تأییدشده‌ها |
| `GET /hotels/{hotel:slug}/reviews` | فقط نظرهای تأییدشدهٔ هتل منتشرشده |

فهرست‌ها با `page` و `per_page` صفحه‌بندی می‌شوند. جست‌وجوی هر endpoint عمومی در همان نوع داده محدود است. فیلتر نوع/ستاره، محدودهٔ هتل، تعداد تخت و بازهٔ قیمت در schema فعلی پشتوانه ندارند.

### API مدیریت

route:list، ۶۱ route زیر پیشوند `/admin` را نشان داد (شامل ورود، routeهای مدیریت پایه و وابسته به هتل). ورود فقط `throttle:5,1` دارد؛ ۶۰ route محافظت‌شدهٔ دیگر با `auth:sanctum` و نقش `admin` هستند. قابلیت‌ها:

- ورود، خروج و کاربر جاری مدیر؛ ورود با throttle.
- CRUD شهر، خیابان، دسته‌بندی امکانات و امکان.
- فهرست، جزئیات، ایجاد و ویرایش هتل؛ تغییر `is_hunt`، `is_active` و `is_published` فقط در Resource/Request مدیریتی.
- CRUD اتاق، ظرفیت پایه/اضافه، پلن وعده و قوانین؛ اتصال و جداسازی امکانات هتل و اتاق.
- CRUD دسته‌بندی گالری، فهرست/بارگذاری/ترتیب/حذف رسانهٔ هتل.
- فهرست صفحه‌بندی‌شدهٔ نظرها، تغییر تأیید و پاسخ مدیر.
- route عمومی ثبت نظر وجود ندارد و در این مرحله نباید فرض شود.

گروه‌های route پایه از `Route::apiResource` استفاده می‌کنند؛ routeهای وابسته به هتل صریح نوشته شده‌اند. کنترلرهای فرزند اتاق/پلن/قانون/نظر/رسانه عموماً رکورد را از رابطهٔ والد محدود می‌کنند.

### کنترلر، Service، Model، Resource و Request

- کنترلرهای عمومی و مدیریتی مستقیم queryهای Eloquent را اجرا می‌کنند؛ Service دامنه‌ای فعالی در `app/Services` وجود ندارد.
- Repository عمومی وجود دارد، اما در کنترلرهای فعلی مصرف نشده و Provider آن binding فعال مشخصی ندارد.
- مدل‌های دامنهٔ موجود: `City`, `Street`, `AmenityCategory`, `Amenity`, `Hotel`, `Room`, `RoomMealPlan`, `GalleryCategory`, `GalleryMedia`, `HotelPolicy`, `HotelReview`, و `User`.
- رابطه‌های اصلی مطابق کلیدهای خارجی migration تعریف شده‌اند. `Hotel::average_rating` از رابطهٔ نظرهای تأییدشده میانگین می‌گیرد؛ API نیز aggregate را فقط از همان رابطه بارگذاری می‌کند.
- Form Requestها برای اعتبارسنجی ورودی موجودند. `authorize()` غالباً true است، پس کنترل دسترسی به route middleware وابسته است.
- Resourceهای عمومی از مدیریتی جدا شده‌اند، به‌ویژه هتل و نظر. Resource عمومی هتل وضعیت انتشار را افشا نمی‌کند.
- مدیریت رسانه از Media Library و disk عمومی استفاده می‌کند؛ Form Request فرمت JPG/JPEG/PNG/WebP تا ۴MB و MP4/WebM/OGG تا ۲۰MB را می‌پذیرد.

## ساختار schema قابل استنباط از migrationها

این موارد تعریف‌شده در سورس migration هستند، نه تأیید وضعیت DB اجراشده:

| جدول‌ها | داده و روابط مهم |
|---|---|
| `cities`, `streets` | خیابان متعلق به شهر؛ یکتایی نام خیابان در شهر و قید مرکب برای جلوگیری از نسبت‌دادن خیابان شهر دیگر به هتل |
| `amenity_categories`, `amenities` | امکان متعلق به دسته؛ دسته در صورت استفاده قابل حذف نیست |
| `hotels` | شهر اجباری، خیابان اختیاری، نام/slug/توضیح و `is_hunt`; migration جداگانه `is_active` و `is_published` را اضافه می‌کند |
| `rooms`, `room_meal_plans` | اتاق متعلق به هتل با ظرفیت پایه و اضافه؛ پلن وعده متعلق به اتاق و یکتا بر اساس نام در همان اتاق |
| `amenity_hotel`, `amenity_room` | pivotهای چندبه‌چند با کلید مرکب و حذف آبشاری |
| `gallery_categories`, `media` | دسته‌بندی سراسری با slug یکتا؛ `media` جدول polymorphic پروژه است و FK دسته nullable دارد |
| `hotel_policies` | قانون هتل با `sort_order` |
| `hotel_reviews` | هتل، نویسنده، rating عددی، متن، boolean تأیید، پاسخ و زمان پاسخ؛ وضعیت نظر فقط دودویی است |
| `users`, `personal_access_tokens`, جداول Spatie | حساب‌های کاربر و توکن Sanctum؛ نقش/مجوز و pivotهای نقش/permission |

جدول قیمت تقویمی، رزرو، پرداخت، حساب مهمان یا جداول مقاله/جاذبه/لندینگ/بنر وجود ندارد. migrationها index و FKهای اصلی را تعریف می‌کنند. بازهٔ rating در Form Request محدود به ۱ تا ۵ می‌شود، اما migration فقط unsigned tiny integer دارد و constraint پایگاه داده برای حداکثر ۵ تعریف نکرده است.

## احراز هویت و مجوزهای موجود

- Sanctum برای personal access token استفاده می‌شود؛ ورود مدیر ایمیل/گذرواژه می‌گیرد، Bearer token می‌دهد و خروج فقط توکن جاری را حذف می‌کند.
- `config/sanctum.php` مقدار expiration را `null` دارد؛ توکن‌ها زمان انقضای سراسری تنظیم‌شده ندارند.
- `User` شامل `HasApiTokens` و `HasRoles` است. Spatie جداول نقش و مجوز را دارد، اما دسترسی routeها فعلاً تنها `role:admin` است؛ permissionهای ریزدانه در routeها/کنترلرها استفاده نمی‌شوند.
- فرمان `admin:create` ساخت نخستین مدیر را تعاملی و با ورودی مخفی گذرواژه انجام می‌دهد؛ نقش `admin` را با guard `web` می‌سازد.
- ثبت‌نام عمومی مدیر/مهمان وجود ندارد.

## ماتریس تطبیق نیازمندی‌ها با سورس

مبنای ماتریس، نیازهایی است که در همین گفت‌وگو ثبت شده‌اند و وضعیت سورس در زمان این ممیزی. فایل مستقل نیازمندی و `00-audit-existing.md` در مخزن موجود نیستند؛ اگر فهرست جامع جداگانه‌ای مدنظر است، باید به عنوان ورودی نسخهٔ بعدی گزارش ارائه شود.

وضعیت‌ها دربارهٔ پیاده‌سازی قابل مشاهده در سورس‌اند، نه موفقیت اجرا روی MySQL. «تست: ندارد» یعنی تست اختصاصی ماژول در فایل‌های `tests/` پیدا نشد؛ تست خودکار در این ممیزی اجرا نشده است.

| قابلیت | وضعیت | سورس مرتبط | Routeهای فعلی | Model / Service | مستندات | تست | مشکل موجود و اقدام موردنیاز |
|---|---|---|---|---|---|---|---|
| نسخهٔ Laravel 13 و پایهٔ PHP | COMPLETE | `composer.json`, `composer.lock`, `bootstrap/`, `app/Http/Kernel.php` | همهٔ `/api/v1/*` | Model/Service: موضوعیت ندارد | `docs/API.md` نیازمندی PHP را می‌گوید | تست اختصاصی ندارد؛ نسخه با Artisan/Composer خوانده شد | در محیط جاری نصب Laravel 13.44.1 و PHP 8.4.22 تأیید شد؛ سازگاری محیط استقرار هنوز جداگانه سنجیده شود. |
| اتصال و schema واقعی MySQL | UNVERIFIED | `config/database.php`, `database/migrations/*`; `.env` محلی وجود ندارد | همهٔ APIهای دیتابیس‌محور | Modelها موجودند؛ Service ندارد | `docs/API.md` روش تنظیم و اجرای migrate را دارد | اتصال یا تست DB انجام نشد | فقط schema تعریف‌شده در migration قابل بررسی است. وجود DB، نسخهٔ schema و migrationهای اعمال‌شده را در محیط مجاز بررسی کنید؛ رمز را وارد گزارش نکنید. |
| سلامت سرویس | COMPLETE | `routes/api/v1.php` | `GET /api/v1/health` | ندارد/لازم نیست | در `docs/API.md` آمده | تست اختصاصی ندارد | پاسخ سادهٔ در دسترس بودن وجود دارد؛ health وابستگی به DB را نمی‌سنجد. اگر مقصود readiness دیتابیس هم هست، آن را تصمیم جدا بدانید. |
| قرارداد پاسخ موفق و صفحه‌بندی | PARTIAL | `app/Http/Controllers/Api/V1/ApiBaseController.php`, Resources, Requests | استفاده‌شده در routeهای عمومی/مدیریتی | موضوعیت ندارد؛ Service ندارد | `docs/API.md` قالب `data`, `message`, و `links/meta` را توضیح می‌دهد | تست قرارداد ندارد | قالب موفق هم‌راستاست اما یکپارچگی خطا وجود ندارد؛ برای خطاهای دستی، validation و exception یک قرارداد و آزمون قراردادی تعیین شود. |
| احراز هویت مدیر (ورود/خروج/من) | COMPLETE | `app/Http/Controllers/Api/V1/Admin/AuthController.php`, `app/Http/Requests/AdminLoginRequest.php`, `app/Models/User.php` | `POST /api/v1/admin/auth/login`, `POST .../logout`, `GET .../me` | `User`; Service ندارد | در `docs/API.md` مستند شده | تست اختصاصی ندارد | Bearer token Sanctum و rate limit ورود پیاده است. انقضای توکن `null` است؛ سیاست عمر/ابطال نشست‌ها را پیش از production تثبیت کنید. |
| bootstrap اولین مدیر | COMPLETE | `app/Console/Commands/CreateAdminCommand.php` | فرمان Artisan `admin:create`، نه HTTP | `User`, Spatie `Role`; Service ندارد | در `docs/API.md` راهنما دارد | تست فرمان ندارد | گذرواژه تعاملی و مخفی است؛ نقش با guard `web` ساخته می‌شود. اجرای هم‌زمان چند bootstrap و رویهٔ عملیاتی محیط واقعی بررسی شود. |
| نقش و مجوز مدیر | PARTIAL | `app/Http/Kernel.php`, `app/Models/User.php`, `config/permission.php`, migration Spatie | کل گروه `/api/v1/admin/*` با `auth:sanctum`, `role:admin` | `User` دارای `HasRoles`; Service ندارد | نقش `admin` در `docs/API.md` آمده | تست مجوز ندارد | جداول Role/Permission و نقش کلی موجودند، اما permissionهای ریزدانه در routeها اعمال نمی‌شوند. اگر فقط یک مدیرکل لازم است مستند شود؛ در غیر این‌صورت ماتریس نقش/permission تعریف شود. |
| شهرها و خیابان‌ها، API عمومی و CRUD مدیریت | COMPLETE | `City`, `Street`; `CityController`, `StreetController`; Requests/Resources متناظر؛ migrations 000001 | عمومی: `GET /cities`, `GET /cities/{city:slug}/streets`; مدیریت: `/admin/cities`, `/admin/streets` با CRUD | Modelها و روابط موجود؛ Service ندارد | routeها و ورودی‌ها در `docs/API.md` هستند | تست دامنه ندارد | قید مرکب شهر/خیابان در schema و اعتبارسنجی وجود دارد؛ روی DB واقعی تأیید نشده است. |
| دسته‌بندی امکانات | COMPLETE | `AmenityCategory`, کنترلرهای عمومی و Admin، `AmenityCategoryRequest/Resource`; migration 000002 | `GET /amenity-categories`; مدیریت CRUD `/admin/amenity-categories` | Model/رابطه موجود؛ Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | حذف دستهٔ دارای امکان با 409 رد می‌شود. |
| امکانات و اتصال به دسته | COMPLETE | `Amenity`, کنترلرهای عمومی و Admin، `AmenityRequest/Resource`; migration 000002 | `GET /amenities`; مدیریت CRUD `/admin/amenities` | Model/روابط موجود؛ Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | اتصال به هتل/اتاق در ردیف جدا آمده است؛ حذف امکان از pivotها به FKها متکی است. |
| مدیریت فیلدهای پایهٔ هتل | PARTIAL | `Hotel`, `Admin/HotelController`, `HotelRequest`, `AdminHotelResource`; migrations 000003 و 000008 | `GET/POST /admin/hotels`, `GET/PUT/PATCH /admin/hotels/{hotel}` | `Hotel` موجود؛ Service ندارد | ورودی‌های فعلی در `docs/API.md` | تست اختصاصی ندارد | فهرست/جزئیات/ایجاد/ویرایش و وضعیت‌های hunt/active/published هست؛ حذف مدیریتی route ندارد (در محدودهٔ اعلام‌شده لازم نشده). نوع/ستاره، محدودهٔ هتل، تخت، تماس/موقعیت و فیلدهای احتمالی مرجع در schema فعلی نیستند؛ فهرست واقعی فیلدها را با نیازمندی کامل نهایی کنید. |
| انتشار عمومی هتل | COMPLETE | `HotelController`, `HotelResource`, `HotelRequest`, `Hotel` | `GET /hotels`, `GET /hotels/{slug}`, `GET /hotels/{slug}/reviews`; مدیریت وضعیت در `PUT/PATCH /admin/hotels/{hotel}` | `Hotel`; Service ندارد | در `docs/API.md` | تست انتشار ندارد | فهرست/جزئیات/نظر عمومی شرط `is_active=true AND is_published=true` دارند؛ رفتار از روی کد تأیید شد، نه تست اجرایی. |
| جست‌وجوی عنوان/متن هتل | COMPLETE | `app/Http/Controllers/Api/V1/HotelController.php`, `PublicHotelIndexRequest` | `GET /api/v1/hotels?q=...` | `Hotel`; Service ندارد | در `docs/API.md` | تست جست‌وجو ندارد | `q` فقط روی `name` و `description` هتل اعمال می‌شود. |
| فیلتر نام، شهر و هتل شکار | COMPLETE | `HotelController`, `PublicHotelIndexRequest`, `Hotel` | `GET /api/v1/hotels?q=...&city_id=...&is_hunt=...` | `Hotel`; Service ندارد | در `docs/API.md` | تست فیلتر ندارد | `is_hunt` در مدیریت قابل تغییر و عمومی قابل فیلتر است. |
| فیلتر وعدهٔ غذایی | COMPLETE | `HotelController`, `Room`, `RoomMealPlan`, `PublicHotelIndexRequest` | `GET /api/v1/hotels?meal_plan=...` | `Hotel → rooms → mealPlans`; Service ندارد | در `docs/API.md` | تست فیلتر ندارد | تطبیق نام پلن دقیق است و فیلتر از وجود پلن در یکی از اتاق‌ها استفاده می‌کند؛ تأیید شود این تطبیق دقیق قرارداد مطلوب است. |
| فیلتر نوع/ستارهٔ هتل | NOT_IMPLEMENTED | فیلد/Model متناظر یافت نشد؛ `Hotel` | Route/پارامتر ندارد | Model/Service ندارد | در `docs/API.md` به‌عنوان پشتیبانی‌نشده ذکر شده | تست ندارد | تعریف مقادیر نوع و مقیاس/منبع ستاره، سپس schema و فیلتر لازم است. |
| فیلتر محدوده/منطقهٔ هتل | NOT_IMPLEMENTED | فیلد/Model متناظر یافت نشد؛ `Hotel`, `City`, `Street` فقط شهر/خیابان دارند | Route/پارامتر ندارد | Model/Service ندارد | در `docs/API.md` پشتیبانی‌نشده | تست ندارد | مشخص کنید منظور محله/منطقه، مختصات/فاصله یا محدودهٔ دیگری است؛ سپس مدل داده تعیین شود. |
| فیلتر تعداد تخت | NOT_IMPLEMENTED | `Room` ظرفیت دارد، اما تعداد تخت ندارد | Route/پارامتر ندارد | Model تخت ندارد؛ Service ندارد | در `docs/API.md` پشتیبانی‌نشده | تست ندارد | تعداد/نوع تخت در سطح اتاق تعریف شود؛ ظرفیت نفرات معادل تخت نیست. |
| فیلتر و نمایش بازهٔ قیمت | NOT_IMPLEMENTED | Model/جدول قیمت روزانه وجود ندارد | Route/پارامتر ندارد | Model/Service ندارد | در `docs/API.md` وابسته به قیمت‌گذاری معرفی شده | تست ندارد | ابتدا واحد پول، تقویم و قواعد نرخ روزانه/وعده تعیین و پیاده شود؛ بعد range filter و پاسخ قیمت اضافه شود. |
| جزئیات عمومی هتل و Resource | PARTIAL | `HotelController`, `HotelResource`, `RoomResource`, `HotelPolicyResource`, `GalleryMediaResource` | `GET /api/v1/hotels/{slug}` | روابط Model موجود؛ Service ندارد | نمونه و فیلدها در `docs/API.md` | تست Resource ندارد | داده‌های موجود برمی‌گردند؛ فیلدهای هتلِ غایب در نیازهای فیلتر/محتوا قابل نمایش نیستند. خروجی عمومی از فیلدهای وضعیت مدیریتی جداست. |
| اتاق و ظرفیت پایه/اضافه | COMPLETE | `HotelRoomController`, `RoomRequest/Resource`, `Hotel`, `Room`; migration 000004 | مدیریت CRUD `/admin/hotels/{hotel}/rooms[/{room}]`; عمومی توکار در جزئیات هتل | `Hotel → Room`; Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | ظرفیت اضافه ذخیره می‌شود و قیمت جدا برای آن وجود ندارد؛ این با تصمیم محصول هم‌راستاست. |
| اتصال/جداسازی امکانات هتل و اتاق | COMPLETE | `HotelAmenityController`, `HotelController`, `HotelRequest`, `RoomRequest`, `Amenity`, pivot migration 000005 | `POST/DELETE /admin/hotels/{hotel}/amenities/{amenity}` و `.../rooms/{room}/amenities/{amenity}` | BelongsToMany و pivotها؛ Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | routeها زیر هتل و نقش‌دارند؛ اتاق به هتل scope می‌شود. |
| پلن وعدهٔ غذایی اتاق | COMPLETE | `RoomMealPlanController`, `RoomMealPlanRequest`, Admin/Public Resources, `RoomMealPlan`; migration 000004 | CRUD `/admin/hotels/{hotel}/rooms/{room}/meal-plans[/{mealPlan}]`; خروجی عمومی در جزئیات هتل | `Room → RoomMealPlan`; Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | نام هر پلن در همان اتاق یکتا است؛ قیمت پلن فعلاً ندارد و خارج از schema فعلی نرخ است. |
| قیمت‌گذاری روزانه/تقویمی | NOT_IMPLEMENTED | فایل/Model/Migration متناظر وجود ندارد | Route ندارد | Model/Service ندارد | غیاب در `docs/API.md` ذکر شده | تست ندارد | پس از تصمیم‌های قیمت، قواعد overlap/تقویم/ارز و دسترسی مدیریت و عمومی طراحی شود. |
| قوانین هتل و ترتیب نمایش | COMPLETE | `HotelPolicyController`, `HotelPolicyRequest`, Admin/Public Policy Resources, `HotelPolicy`; migration 000007 | CRUD `/admin/hotels/{hotel}/policies[/{policy}]`; عمومی در جزئیات هتل | `Hotel → HotelPolicy`; Service ندارد | در `docs/API.md` | تست اختصاصی ندارد | ترتیب با `sort_order` انجام می‌شود؛ CRUD محدود به هتل والد است. |
| دسته‌های گالری | PARTIAL | `HotelGalleryController`, `GalleryCategoryRequest/Resource`, `GalleryCategory`; migration 000006 | مدیریت: `/admin/hotels/{hotel}/gallery/categories[/{category}]` | `GalleryCategory → media`; Service ندارد | در `docs/API.md` سراسری‌بودن schema ذکر شده | تست ندارد | مدل category مالک hotel ندارد و controller نیز دسته را با هتل scope نمی‌کند؛ همهٔ دسته‌ها مشترک‌اند. مالکیت را با نیاز نهایی تطبیق دهید و GET فهرست را صفحه‌بندی کنید. |
| بارگذاری رسانهٔ هتل، فرمت و حجم | PARTIAL | `HotelGalleryController`, `AdminGalleryUploadRequest`, `GalleryMedia`, config Media Library, `Hotel`; migrationهای `media` و 000006 | `POST /admin/hotels/{hotel}/gallery/media` | MorphMany و Media Library؛ Service ندارد | فرمت/حجم در `docs/API.md` | تست فایل ندارد | فرمت‌ها محدود شده‌اند، اما سقف ۴/۲۰MB از پسوند اعلامی کلاینت انتخاب می‌شود و قابل دورزدن برای تصویر با پسوند ویدیویی است. سقف را بر اساس MIME تشخیص‌داده‌شده اعمال و MIMEهای واقعی OGG را هم آزمون کنید. |
| فهرست، ترتیب و حذف رسانه | COMPLETE | `HotelGalleryController`, `GalleryMediaResource`, `Hotel::galleryMedia()` | `GET/DELETE /admin/hotels/{hotel}/gallery/media[/{media}]`, `PUT .../gallery/media/order` | Media Library و رابطهٔ polymorphic؛ Service ندارد | در `docs/API.md` | تست ندارد | فهرست صفحه‌بندی و ترتیب/حذف به رسانهٔ همان هتل محدود می‌شود؛ ترتیب یکپارچه میان collectionهاست و باید با UX گالری تطبیق داده شود. |
| ویدیوی صفحهٔ هتل | PARTIAL | همان Controller/Request/Media model | بارگذاری فقط از `POST /admin/hotels/{hotel}/gallery/media`؛ collectionهای ویدیو و تصویر جدا هستند | همان رابطهٔ `Hotel` و `GalleryMedia`; Service ندارد | فرمت‌ها در `docs/API.md` | تست ندارد | مسیر به هتل محدود و فرمت/حجم موردنظر تعریف شده است؛ نقص انتخاب سقف از پسوند در ردیف رسانه آمده. خروجی Resource فقط URL/MIME/category را دارد؛ قرارداد نمایش ویدیو تثبیت شود. |
| امتیاز میانگین و نظر عمومی | COMPLETE | `HotelReview`, `Hotel::approvedReviews()/average_rating`, Public/Admin Review controllers, Resources; migration 000007 | `GET /api/v1/hotels/{slug}/reviews` | `Hotel → HotelReview`; Service ندارد | در `docs/API.md` | تست میانگین/انتشار ندارد | فقط نظرهای approved در خروجی عمومی‌اند و میانگین بر همین رابطه است. DB constraint امتیاز را به ۱..۵ محدود نمی‌کند؛ Request این بازه را اعتبارسنجی می‌کند. |
| فهرست و تأیید/رد نظر در مدیریت | PARTIAL | `HotelReviewController` Admin, `AdminHotelReviewIndexRequest`, `UpdateHotelReviewRequest`, Admin Resource | `GET/PATCH /admin/hotels/{hotel}/reviews[/{review}]` | `HotelReview`; Service ندارد | در `docs/API.md` | تست moderation ندارد | تأیید/عدم‌تأیید و پاسخ پیاده است، اما boolean فقط دو حالت دارد و ردشده از pending تفکیک نمی‌شود؛ تصمیم وضعیت لازم است. |
| ثبت نظر عمومی | OUT_OF_SCOPE | `StoreHotelReviewRequest` موجود ولی مصرف‌نشده | Route ندارد | Model دارد؛ Service ندارد | در `docs/API.md` صریحاً route نداشتن را می‌گوید | تست ندارد | سیاست ثبت از سوی محصول تعیین نشده و کاربر صریحاً خواسته فرم/route ساخته نشود؛ فعلاً اضافه نشود. |
| ورود مهمان، رزرو آنلاین و پرداخت | OUT_OF_SCOPE | Model/Controller/Migration دامنه‌ای وجود ندارد | Route ندارد | Model/Service ندارد | در `docs/API.md` بیرون از برنامه ذکر شده | تست ندارد | تصمیم فعلی سایت را نمایش قیمت و تماس می‌داند؛ قابلیت‌ها اضافه نشوند مگر محدوده رسماً عوض شود. |
| بنر | NOT_IMPLEMENTED | فایل دامنه‌ای متناظر در `app/` و migrationها نیست | Route ندارد | Model/Service ندارد | در بخش routeهای آیندهٔ `docs/API.md` آمده | تست ندارد | نوع placement، زمان‌بندی، لینک مقصد، ترتیب و وضعیت انتشار را قبل از طراحی تعیین کنید. |
| لندینگ | NOT_IMPLEMENTED | Model/Controller/Migration نیست | Route ندارد | Model/Service ندارد | در `docs/API.md` آینده | تست ندارد | فیلدها/slug/SEO و قرارداد صفحه مشخص نشده؛ نیازمندی محتوا را تکمیل کنید. |
| مقاله و GIF مقاله | NOT_IMPLEMENTED | Model/Controller/Migration نیست | Route ندارد | Model/Service ندارد | مقاله در routeهای آینده آمده؛ GIF مقاله در فهرست نیازهای مکالمه است | تست ندارد | تعریف مقاله، دسته/برچسب، انتشار، و اعتبارسنجی GIF و حد حجم لازم است. قاعدهٔ GIF مقاله را به ویدیوی هتل منتقل نکنید. |
| جاذبه‌ها | NOT_IMPLEMENTED | Model/Controller/Migration نیست | Route ندارد | Model/Service ندارد | در `docs/API.md` آینده | تست ندارد | فیلدهای مکانی و رابطه با شهر/هتل، انتشار و جست‌وجوی محلی تعریف شوند. |
| sitemap خودکار | NOT_IMPLEMENTED | generator/job/route مشاهده نشد | Route ندارد | Model/Service ندارد | در `docs/API.md` فقط در فهرست آینده اشاره شده | تست ندارد | منبع URLهای عمومی، حذف محتوای غیرفعال، فرکانس بازسازی، مسیر XML و cache را تعیین کنید. |
| تک‌زبانه‌بودن | COMPLETE | مدل‌ها و migrationهای دامنه فیلد locale/translation ندارند | route ترجمه ندارد | مدل ترجمه/Service ندارد | `docs/API.md` فارسی است؛ DECISIONS تصمیم تک‌زبانه را ثبت کرده | تست لازم/موجود نیست | schema فعلی تک‌زبانه است؛ فایل‌های ترجمهٔ validation/framework به‌تنهایی محتوای چندزبانه محسوب نمی‌شوند. |
| OpenAPI/Swagger/Postman | OUT_OF_SCOPE | artifactی در پروژه نیست | route مستندات API ندارد | ندارد | `docs/API.md` راهنمای فعلی است | تست ندارد | در دستور مرحلهٔ ممیزی ساخت این artifactها صریحاً منع شده است؛ ایجاد نشوند. |
| فرانت‌اند و داشبورد | OUT_OF_SCOPE | viewهای موجود فقط scaffold؛ UI مدیریتی ساخته نشده | صفحهٔ داشبورد route ندارد | Modelهای backend مستقل‌اند؛ Service ندارد | راهنمای API برای frontend هست | تست UI ندارد | فرانت‌اند را شخص دیگری می‌سازد و محدودهٔ این مرحله فقط audit backend است؛ UI ساخته نشود. |

## ریسک‌ها و ناسازگاری‌های سراسری

- **بالاترین اولویت، بارگذاری فایل:** Request سقف حجم را با پسوند نام فایل انتخاب می‌کند، نه نوع واقعی فایل؛ تصویر با نامی که پسوند ویدیویی دارد ممکن است از سقف تصویر عبور کند. این مورد در پیاده‌سازی موجود است و باید پیش از بهره‌برداری برطرف و آزمون شود.
- **مالکیت دستهٔ گالری:** route ظاهر هتل‌محور دارد اما دیتابیس و queryهای دسته‌بندی سراسری‌اند؛ عملیات یک هتل روی دستهٔ مشترک اثر دارد.
- **مستندات و قرارداد:** `docs/API.md` routeهای عمده را مستند می‌کند، اما خروجی خطای دستی و framework یکسان نیست؛ فهرست دسته‌های گالری نیز برخلاف بیشتر فهرست‌ها صفحه‌بندی نمی‌شود.
- **امنیت استقرار:** Sanctum expiration نامحدود است؛ CORS همهٔ originها را مجاز می‌کند؛ مجوز فقط نقش admin است و audit log مدیریتی دیده نشد.
- **اثبات اجرا:** وجود migration و route اثبات نمی‌کند که DB آماده است یا رفتار endpoint درست کار می‌کند. `.env` محلی نیست و تست دامنه وجود ندارد.

## یافتهٔ ساختار تست

در `tests/Feature/ExampleTest.php` و `tests/Unit/ExampleTest.php` فقط فایل‌های نمونهٔ Laravel وجود دارند؛ تست ویژگی برای دامنهٔ هتل، نقش‌ها، scope والد، انتشار عمومی، فیلترها، Resourceها یا آپلود رسانه پیدا نشد. هیچ تستی در این ممیزی اجرا نشده است. برای قابلیت‌های `COMPLETE` نیز تأیید فعلی صرفاً بر وجود و خواندن مسیر کد متکی است، نه اثبات رفتاری خودکار.

## وابستگی ماژول‌ها

`City` → `Street` و `Hotel`; `AmenityCategory` → `Amenity` → pivotهای `Hotel`/`Room`; `Hotel` → `Room` → `RoomMealPlan`; `Hotel` → `HotelPolicy`/`HotelReview`/رسانهٔ polymorphic; `GalleryCategory` → `media`. احراز هویت `User` به Sanctum و نقش آن به Spatie متکی است. APIهای عمومی به Resourceهای عمومی و APIهای مدیریت به middleware `auth:sanctum` + `role:admin` متکی‌اند. قیمت‌گذاری و محتوای سایت هنوز وابستگی داده‌ای ندارند چون ماژول‌هایشان ساخته نشده است.

## نقشهٔ راه پیشنهادی بر اساس وضعیت فعلی

1. **تثبیت تصمیم‌ها و schema**: مالکیت دستهٔ گالری، فیلدهای فیلتر هتل، سیاست نظر و حدود نقش‌ها را قطعی کنید؛ سپس migrationهای موجود را پیش از افزودن migration جدید با DB خالی و یک DB آزمایشی مقایسه کنید.
2. **تثبیت قرارداد API**: خطای واحد، صفحه‌بندی همهٔ فهرست‌ها، قالب تاریخ/عدد/پیام و رفتار فیلترها را مشخص و `docs/API.md` را مرجع front-end قرار دهید.
3. **تکمیل امنیت و عملیات**: عمر/ابطال توکن، CORS محیط‌ها، permissionهای لازم، و log تغییرات مدیریتی را تعیین کنید.
4. **توسعهٔ دامنهٔ هتل و فیلتر**: پس از دریافت تصاویر مرجع/فیلدهای قطعی، نوع/ستاره/محدوده/تخت و سپس قیمت‌گذاری تقویمی را مدل کنید؛ فیلتر قیمت را بعد از مدل قیمت بسازید.
5. **توسعهٔ محتوا**: قرارداد و مدل مقاله، جاذبه، لندینگ، بنر و sitemap را تعریف کنید.
6. **تأیید اجراپذیری و انتشار**: پس از اجازهٔ جداگانه، migrationها، تست‌های دامنه و سناریوهای API/آپلود را روی محیط کنترل‌شده اجرا کنید؛ سپس فرانت‌اند مستقل بر اساس مستندات متصل شود.
