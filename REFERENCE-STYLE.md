# راهنمای سبک و معماری مرجع پروژه

## دامنهٔ بررسی

این راهنما از کد فعلی `basicStructure` استخراج شده است؛ قواعد اجباری تازه‌ای بر پروژه تحمیل نمی‌کند. فایل `00-audit-existing.md` در مخزن پیدا نشد. `README.md` نیز متن عمومی اسکلت Laravel است و استاندارد داخلی مشخصی تعریف نمی‌کند. مستند فنیِ پروژه‌ای موجود، `docs/API.md` است.

## ساختار و معماری موجود

- کد برنامه در `app/` و فضای نام `App\` است.
- API با نسخه‌بندی در `routes/api.php` به فایل `routes/api/v1.php` متصل می‌شود.
- کنترلرهای عمومی در `app/Http/Controllers/Api/V1` و کنترلرهای مدیریتی در زیرشاخهٔ `Admin` قرار دارند.
- کنترلرهای API از `ApiBaseController` ارث می‌برند. پاسخ‌های موفق از `successResponse` و فهرست‌ها از `paginatedResponse` استفاده می‌کنند.
- اعتبارسنجی ورودی در `app/Http/Requests` و کلاس پایهٔ `ApiFormRequest` انجام می‌شود. بیشتر Requestها `authorize(): true` دارند و مجوز واقعی در middleware مسیر مدیریت اعمال می‌شود.
- تبدیل دادهٔ پاسخ با `JsonResource`ها در `app/Http/Resources` انجام می‌شود. برای داده‌های مدیریتی که فیلدهای داخلی بیشتری لازم دارند، Resource مدیریتی جدا از Resource عمومی وجود دارد.
- مدل‌ها در `app/Models` از Eloquent استفاده می‌کنند و رابطه‌ها معمولاً نوع بازگشتی مشخص دارند. `$fillable` و `$casts` صریح تعریف می‌شوند.
- migrationها در `database/migrations` و نام فایل‌ها با تاریخ و توضیح snake_case هستند.
- Repository پایه و Provider آن در `app/Repositories` و `app/Providers/RepositoryServiceProvider.php` موجود است، اما کنترلرهای فعلی API مستقیماً از Eloquent استفاده می‌کنند. کلاس Service دامنه‌ای در `app/Services` دیده نشد.
- فرمان‌ها و generatorهای سفارشی در `app/Console/Commands` و stubها قرار دارند. generator ساخت Action داخلی است؛ وابستگی `laravel-actions` یا کلاس‌های `Lorisleiva\Actions` در سورس/Composer فعلی پیدا نشد.

## قرارداد نام‌گذاری و قالب

- کلاس‌ها و فایل‌های کلاس: `PascalCase`؛ متدها و متغیرها: `camelCase`.
- جدول‌ها و ستون‌های پایگاه داده: `snake_case` و نام جدول‌ها عمدتاً جمع؛ کلید خارجی مانند `hotel_id`.
- رابطه‌های Eloquent به صورت متد با نام جمع برای چندتایی (`rooms`, `amenities`) و مفرد برای تکی (`city`, `hotel`) تعریف می‌شوند.
- indent چهار فاصله، پایان خط LF، UTF-8 و newline انتهایی مطابق `.editorconfig` است.
- کنترلرهای CRUD از نوع‌گذاری `JsonResponse`، Form Request، Resource و queryهای Eloquent استفاده می‌کنند. پیام‌های پاسخ فعلی عمدتاً انگلیسی‌اند، در حالی که مستندات فارسی هستند.
- ورودی و خروجی عمومی و مدیریتی جدا نگه داشته شده‌اند؛ وضعیت‌های مدیریتی هتل در `AdminHotelResource` هستند و در `HotelResource` عمومی نیستند.

## احراز هویت و مجوز

- API مدیریت در گروه route با `auth:sanctum` و middleware نقش `role:admin` قرار دارد.
- alias نقش در `app/Http/Kernel.php` تعریف شده است.
- مدل `User` از `HasApiTokens` در Sanctum و `HasRoles` در Spatie استفاده می‌کند.
- احراز هویت مدیر با Bearer token انجام می‌شود؛ نقش به تنهایی بررسی می‌شود و کنترل permissionهای ریزدانه در routeهای فعلی دیده نشد.

## راهنمای ادامهٔ توسعه با همین الگو

برای endpoint تازه، ابتدا route را در گروه/نسخهٔ موجود اضافه کنید، ورودی را در Form Request اعتبارسنجی کنید، کنترلر را با پاسخ‌های پایهٔ پروژه بنویسید و خروجی را با Resource محدود کنید. برای routeهای مدیریتی، middleware و scope رابطهٔ والد را حفظ کنید. اگر قرارداد عمومی و مدیریتی متفاوت است Resource جدا بسازید تا خروجی عمومی ناخواسته تغییر نکند. Repository/Service را فقط پس از تصمیم معماری به کار ببرید؛ الگوی فعال endpointها در حال حاضر Eloquent مستقیم است.

## قواعد دائمی مصوب مالک

- سورس اولیهٔ پروژه و این راهنما مرجع حفظ دست‌خط هستند. ساختار پوشه‌ها و namespace، نام‌گذاری، Controller، Model، Form Request، Resource، Route، Eloquent، رابطه‌ها، اعتبارسنجی، مدیریت Exception، صفحه‌بندی و `ApiBaseController` مطابق الگوی سالم موجود ادامه پیدا کنند. کد سالم صرفاً برای تغییر سبک بازنویسی یا بازقالب‌بندی نشود و معماری/Design Pattern جدیدی که با این الگو تعارض دارد تحمیل نشود.
- هر پاسخ API که دادهٔ دامنه دارد باید با Laravel API Resource ساخته شود: `JsonResource` برای منبع تکی، Resource Collection برای مجموعه و صفحه‌بندی، و Resource تو‌در‌تو برای روابط. برای روابط شرطی از `whenLoaded` و Resourceهای موجود استفاده شود. Resource عمومی و مدیریتی از هم جدا بمانند و دادهٔ داخلی/حساس افشا نشود.
- Controller مسئول تبدیل دستی Model/Collection به آرایه یا ساخت JSON تکراری نیست. Model و Collection دامنه مستقیماً پاسخ داده نشوند. پاسخ موفق با helperهای `ApiBaseController` و قرارداد فعلی تولید شود. پیام ساده، خطا، پاسخ بدون محتوا، XML و متن از الزام Resource مستثنا هستند.
- مسئولیت‌ها جدا بمانند: Controller هماهنگی درخواست، Form Request اعتبارسنجی، Model داده و رابطه، Service منطق تجاری در جای لازم مطابق تصمیم معماری، Resource تبدیل خروجی، Exception Handler مدیریت خطا و Middleware احراز هویت/مجوز.
- نمونه‌های خروجی JSON در Markdown دقیقاً از فیلدها و تو‌در‌تویی پیروی کنند که Resource واقعی تولید می‌کند. در پایان هر مرحله حفظ دست‌خط، استفادهٔ مجدد از Resource، نبود تبدیل دستی در Controller، حفظ قرارداد موفق قبلی و مستندات هر Route بررسی شود.
