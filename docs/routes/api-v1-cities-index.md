# فهرست شهرهای عمومی

- روش: GET / HEAD
- مسیر: /api/v1/cities
- دسترسی: عمومی

## ورودی
query: q در نام شهر، is_featured_homepage، is_featured_blog، page و per_page؛ اگر هر دو Featured فعال باشند، ترتیب صفحهٔ اصلی اولویت دارد.

## رفتار
فقط فیلدهای عمومی CityResource، استان و تصویر شاخص بارگذاری‌شده. فیلترهای Featured ترتیب مستقل خود را دارند.

## پاسخ
صفحه‌بندی Resource Collection با data, links, meta و message.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
