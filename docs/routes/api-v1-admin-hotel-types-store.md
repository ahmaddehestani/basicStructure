# مدیریت نوع هتل: store

- روش و مسیر: `POST /api/v1/admin/hotel-types`
- احراز هویت: Bearer Token با Sanctum و نقش `admin`.
- رفتار: ایجاد نوع هتل. ورودی: name, slug, is_active, sort_order. پاسخ موفق HTTP 201.
- پاسخ داده‌ای از Laravel API Resource و wrapper `data/message`؛ فهرست‌ها صفحه‌بندی می‌شوند.
- خطاها: HTTP 401، 403، 404، 409 (تعارض رابطه) و 422 (اعتبارسنجی).
