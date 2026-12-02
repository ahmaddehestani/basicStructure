# جزئیات شهر در مدیریت

- روش: GET / HEAD
- مسیر: /api/v1/admin/cities/{city}
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
پارامتر مسیر city: شناسهٔ شهر.

## رفتار
نمایش جزئیات مدیریتی شهر و استان.

## پاسخ
HTTP 200 و AdminCityResource.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
