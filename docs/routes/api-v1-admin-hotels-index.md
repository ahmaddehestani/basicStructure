# فهرست مدیریت هتل‌ها

- روش: GET / HEAD
- مسیر: /api/v1/admin/hotels
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
query: q، city_id، is_hunt، is_active، is_published، page، per_page.

## رفتار
فهرست مدیریتی با فیلدهای داخلی و وضعیت‌ها؛ جست‌وجو در نام/توضیح هتل.

## پاسخ
صفحه‌بندی AdminHotelResource.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
