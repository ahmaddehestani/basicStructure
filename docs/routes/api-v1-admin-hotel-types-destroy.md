# مدیریت نوع هتل: destroy

- روش و مسیر: `DELETE /api/v1/admin/hotel-types/{hotel_type}`
- احراز هویت: Bearer Token با Sanctum و نقش `admin`.
- رفتار: حذف نوع هتل. در صورت وجود رابطهٔ وابسته حذف رد می‌شود و باید به‌جای آن غیرفعال‌سازی شود.
- پاسخ داده‌ای از Laravel API Resource و wrapper `data/message`؛ فهرست‌ها صفحه‌بندی می‌شوند.
- خطاها: HTTP 401، 403، 404، 409 (تعارض رابطه) و 422 (اعتبارسنجی).
