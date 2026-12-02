# فهرست عمومی هتل‌ها

- روش: GET / HEAD
- مسیر: /api/v1/hotels
- دسترسی: عمومی

## ورودی
query: q، city_id، hotel_type_id، is_hunt، meal_plan، page، per_page. فیلتر ستاره در این endpoint هنوز پیاده نشده است.

## رفتار
فقط فعال و منتشرشده. ترتیب: is_hunt نزولی، sort_order صعودی، name صعودی. q در نام و متن هتل جست‌وجو می‌کند. خروجی کارت description کامل را حذف می‌کند.

## پاسخ
صفحه‌بندی HotelListResource با is_hunt، average_rating، reviews_count و فیلدهای نمایشی.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
