# خروج از نشست جاری

- **روش و مسیر:** `POST /api/v1/admin/auth/logout`
- **Route name:** `api.v1.admin.auth.logout`
- **Authentication / Permission:** Bearer Token معتبر Sanctum و نقش `admin`.
- **Headers:** `Accept: application/json`, `Authorization: Bearer <token>`.
- **Path / Query / Body:** ندارد.
- **Handler:** `AuthController@logout`؛ پاسخ ساده بدون Resource.

فقط توکن درخواست جاری حذف می‌شود و نشست‌های دیگر باقی می‌مانند. برای ابطال یک نشست دیگر متعلق به خود، از `DELETE /auth/sessions/{session}` و برای خروج همه از `POST /auth/logout-all` استفاده کنید.

```http
POST /api/v1/admin/auth/logout
Authorization: Bearer <current-token>
Accept: application/json
```

پاسخ `200 OK`:

```json
{"data": [], "message": "Logout successful."}
```

Statusها: `200`, `401`, `403`. پس از پاسخ موفق، Bearer جاری در درخواست بعدی `401` می‌دهد. خطاها و قالب پاسخ مرکزی در [API-CONVENTIONS.md](../API-CONVENTIONS.md) آمده‌اند.
