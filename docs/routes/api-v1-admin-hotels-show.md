# جزئیات هتل در مدیریت

- روش: GET / HEAD
- مسیر: /api/v1/admin/hotels/{hotel}
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
شناسهٔ hotel.

## رفتار
نمایش فیلدهای مدیریتی و روابط بارگذاری‌شده.

## پاسخ
HTTP 200 و AdminHotelResource.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
