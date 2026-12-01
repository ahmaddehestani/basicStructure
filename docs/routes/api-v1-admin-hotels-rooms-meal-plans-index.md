# api.v1.admin.hotels.rooms.meal-plans.index
**روش:** `GET / HEAD`
**URI:** `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans`
**نام route:** `api.v1.admin.hotels.rooms.meal-plans.index`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.
## رفتار
عملیات پلن وعدهٔ غذایی در محدودهٔ اتاق و هتل.
## ورودی
**پارامتر مسیر:** `hotel`، `room`؛ کنترلر scope منبع فرزند را بررسی می‌کند؛ دستهٔ گالری در schema سراسری است.
Query ندارد؛ صفحه‌بندی با اندازهٔ ثابت ۲۰ مورد در هر صفحه.
## پاسخ و خطا
JSON صفحه‌بندی‌شده با `data`, `links`, `meta`, `message`. برای فیلدهای دقیق Resource و قواعد اعتبارسنجی، به `../API.md` و Form Request/Resource معرفی‌شده در سورس مراجعه کنید. Exceptionهای API همیشه JSON هستند؛ `422` دارای `message` و `errors` و سایر خطاها دارای `message` عمومی هستند. قالب، نمونه‌ها و statusها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.

قالب مرکزی خطا: validation با status 422 و کلیدهای message و rrors؛ سایر Exceptionها با کلید message. خطاهای دسترسی 401/403، منبع/مسیر ناموجود 404، Method نامعتبر 405 و rate limit 429 status واقعی خود را حفظ می‌کنند. مثال‌های دقیق در [API-CONVENTIONS.md](../API-CONVENTIONS.md).

## پیاده‌سازی و آزمون
**Handler:** `App\Http\Controllers\Api\V1\Admin\RoomMealPlanController@index`
**فایل Controller/Route:** `app/Http/Controllers/Api/V1/Admin/RoomMealPlanController.php`
**وضعیت آزمون:** اجرای Phase 03: HotelRoomApiTest: list meal plans. جزئیات suite در `../../PHASE-03-TESTING-ENVIRONMENT.md`.
مستند مشترک API: [docs/API.md](../API.md).
