# جزئیات کاربر

- **روش و مسیر:** `GET /api/v1/admin/users/{user}`
- **Route name:** `api.v1.admin.users.show`
- **Authentication / Permission:** Bearer Token معتبر Sanctum و نقش `admin`.
- **Headers:** `Accept: application/json`, `Authorization: Bearer <admin-token>`.
- **Path parameter:** `user` شناسهٔ عددی کاربر.
- **Query / Body:** ندارد.
- **Resource:** `AdminUserResource` فقط `id`, `name`, `email` را ارائه می‌کند.

نمونه:

```http
GET /api/v1/admin/users/17
Authorization: Bearer <admin-token>
Accept: application/json
```

```json
{"data":{"id":17,"name":"Sara","email":"sara@example.test"},"message":"User retrieved successfully."}
```

`200` موفق؛ `401` بدون/با token نامعتبر؛ `403` نقش ناکافی؛ `404` کاربر ناموجود. خروجی شامل password، remember token، role/permission یا نشست‌ها نیست. قالب خطا در [API-CONVENTIONS.md](../API-CONVENTIONS.md).
