# حذف شهر

- روش: DELETE
- مسیر: /api/v1/admin/cities/{city}
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
پارامتر مسیر city.

## رفتار
حذف شهر دارای خیابان یا هتل با 409 رد می‌شود.

## پاسخ
HTTP 200 با data خالی و message.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
