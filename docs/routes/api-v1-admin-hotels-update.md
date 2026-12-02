# ویرایش هتل

- روش: PUT / PATCH
- مسیر: /api/v1/admin/hotels/{hotel}
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
همان فیلدهای Hotel store؛ PATCH جزئی است. year_renovated نسبت به year_built نهایی (مقدار قبلی در صورت حذف) سنجیده می‌شود.

## رفتار
is_hunt/is_active/is_published فقط در این API مدیریت تغییر می‌کنند. نوع غیرفعال برای انتساب جدید رد می‌شود؛ نوع قبلی حفظ می‌شود. در تغییر شهر، خیابان ناسازگار باید حذف یا جایگزین شود.

## پاسخ
HTTP 200 با AdminHotelResource؛ ورودی نامعتبر 422.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
