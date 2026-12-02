# مدیریت نوع هتل: update

- روش و مسیر: `PUT/PATCH /api/v1/admin/hotel-types/{hotel_type}`
- احراز هویت: Bearer Token با Sanctum و نقش `admin`.
- رفتار: ویرایش نوع هتل؛ ورودی‌های قابل تغییر: name, slug, is_active, sort_order.
- پاسخ داده‌ای از Laravel API Resource و wrapper `data/message`؛ فهرست‌ها صفحه‌بندی می‌شوند.
- خطاها: HTTP 401، 403، 404، 409 (تعارض رابطه) و 422 (اعتبارسنجی).
