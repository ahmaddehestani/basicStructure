# ایجاد شهر

- روش: POST
- مسیر: /api/v1/admin/cities
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
JSON: province_id اجباری، name اجباری، slug اجباری یکتا، description، short_description تا ۵۰۰، is_featured_homepage، is_featured_blog، homepage_sort_order و blog_sort_order.

## رفتار
استان باید موجود باشد؛ province_id برای شهرهای جدید الزامی است.

## پاسخ
HTTP 201 و AdminCityResource در data/message.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
