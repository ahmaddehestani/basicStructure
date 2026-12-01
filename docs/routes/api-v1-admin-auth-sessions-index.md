# فهرست نشست‌های مدیر

- **روش و مسیر:** `GET /api/v1/admin/auth/sessions`
- **Route name:** `api.v1.admin.auth.sessions.index`
- **Authentication / Permission:** Bearer Token معتبر Sanctum و نقش `admin`، از گروه middleware موجود.
- **Headers:** `Accept: application/json`, `Authorization: Bearer <token>`.
- **Path parameters:** ندارد.
- **Query parameters:** `page` (اختیاری، عدد مثبت)، اندازهٔ صفحه ثابت ۲۰.
- **Request body:** ندارد.
- **Handler:** `AuthController@sessions`؛ Resource: `SessionResource`.

## رفتار و امنیت

فقط توکن‌های متعلق به کاربر احرازشده، جدیدترین ابتدا، فهرست می‌شوند. فیلد `is_current` با توکن Bearer همین درخواست مقایسه می‌شود. هیچ token خام یا hash برگردانده نمی‌شود. `expires_at` مقدار ذخیره‌شدهٔ Sanctum است؛ با تنظیم فعلی expiration عمومی `null` است، مگر اینکه توکن مشخصاً تاریخ انقضا داشته باشد.

## پاسخ موفق

`200 OK`، صفحه‌بندی با envelope پروژه و `SessionResource`:

```json
{
  "data": [
    {
      "id": 51,
      "name": "hotel-dashboard",
      "created_at": "2026-12-02T10:00:00.000000Z",
      "last_used_at": "2026-12-02T10:05:00.000000Z",
      "expires_at": null,
      "is_current": true
    }
  ],
  "links": {"first": "http://localhost/api/v1/admin/auth/sessions?page=1", "last": "http://localhost/api/v1/admin/auth/sessions?page=1", "prev": null, "next": null},
  "meta": {"current_page": 1, "from": 1, "last_page": 1, "links": [{"url": null, "label": "&laquo; Previous", "active": false}, {"url": "http://localhost/api/v1/admin/auth/sessions?page=1", "label": "1", "active": true}, {"url": null, "label": "Next &raquo;", "active": false}], "path": "http://localhost/api/v1/admin/auth/sessions", "per_page": 20, "to": 1, "total": 1},
  "message": "Sessions retrieved successfully."
}
```

`links` و `meta` کلیدهای paginator لاراول هستند؛ URLها بر اساس نام میزبان API ساخته می‌شوند. فیلدهای Resource عبارت‌اند از `id` (شناسهٔ توکن)، `name` (نام دستگاه)، سه تاریخ قابل‌تهی با serialization لاراول و `is_current` (boolean). توکن/هش خارج از Resource است.

## خطاها

- `401`: توکن غایب، نامعتبر یا منقضی؛ `{"message":"Unauthenticated."}`
- `403`: کاربر نقش admin ندارد؛ `{"message":"Forbidden."}`

قالب JSON و حفظ headerها در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده است. تغییر رمز، ابطال دوره‌ای و سیاست عمر توکن در این route انجام نمی‌شوند.
