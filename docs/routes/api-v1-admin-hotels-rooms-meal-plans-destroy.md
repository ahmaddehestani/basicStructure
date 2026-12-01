# api.v1.admin.hotels.rooms.meal-plans.destroy
**روش:** `DELETE`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}`
**نام route:** `api.v1.admin.hotels.rooms.meal-plans.destroy`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
عملیات پلن وعدهٔ غذایی در محدودهٔ اتاق و هتل.
## ورودی
**پارامتر مسیر:** `hotel`، `room`، `mealPlan`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
Body ندارد؛ پارامترهای مسیر در URI مشخص‌اند.
## پاسخ و خطا
JSON موفق با `data` خالی و `message`؛ در عدم وجود/عدم مالکیت پاسخ 404 است. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\RoomMealPlanController@destroy`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/RoomMealPlanController.php`
**وضعیت آزمون:** برای این route تست دامنه‌ای در `tests/` پیدا نشد؛ این صفحه فقط مستند سورس موجود است و اجرای route در این مرحله انجام نشده است.
مستند مشترک API: [docs/API.md](../API.md).
