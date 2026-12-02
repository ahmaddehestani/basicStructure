# فهرست مدیریت شهرها

- روش: GET / HEAD
- مسیر: /api/v1/admin/cities
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
query: q در نام شهر، page و per_page.

## رفتار
فهرست مدیریتی شامل province_id، توضیح‌ها، پرچم‌ها و ترتیب‌های Featured.

## پاسخ
صفحه‌بندی AdminCityResource.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
