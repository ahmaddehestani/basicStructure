# مدیریت استان: show

- روش و مسیر: `GET /api/v1/admin/provinces/{province}`
- احراز هویت: Bearer Token با Sanctum و نقش `admin`.
- رفتار: جزئیات استان با Resource مدیریتی.
- پاسخ داده‌ای از Laravel API Resource و wrapper `data/message`؛ فهرست‌ها صفحه‌بندی می‌شوند.
- خطاها: HTTP 401، 403، 404، 409 (تعارض رابطه) و 422 (اعتبارسنجی).
