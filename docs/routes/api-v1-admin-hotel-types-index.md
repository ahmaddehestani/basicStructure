# مدیریت نوع هتل: index

- روش و مسیر: `GET /api/v1/admin/hotel-types`
- احراز هویت: Bearer Token با Sanctum و نقش `admin`.
- رفتار: فهرست صفحه‌بندی‌شده؛ `q` در نام، و `page/per_page` برای صفحه‌بندی.
- پاسخ داده‌ای از Laravel API Resource و wrapper `data/message`؛ فهرست‌ها صفحه‌بندی می‌شوند.
- خطاها: HTTP 401، 403، 404، 409 (تعارض رابطه) و 422 (اعتبارسنجی).
