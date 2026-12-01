# خروج از همهٔ نشست‌ها

- **روش و مسیر:** `POST /api/v1/admin/auth/logout-all`
- **Route name:** `api.v1.admin.auth.logout-all`
- **Authentication / Permission:** Bearer Token معتبر Sanctum و نقش `admin`.
- **Headers:** `Accept: application/json`, `Authorization: Bearer <token>`.
- **Path / Query / Body:** ندارد.
- **Handler:** `AuthController@logoutAll`؛ خروجی موفق پیام ساده است و Resource لازم ندارد.

همهٔ توکن‌های Sanctum متعلق به کاربر احرازشده حذف می‌شوند، از جمله Bearer توکن همین درخواست. کاربر برای درخواست بعدی باید دوباره وارد شود. نشست کاربران دیگر دست‌نخورده می‌ماند.

نمونه:

```http
POST /api/v1/admin/auth/logout-all
Authorization: Bearer <current-token>
Accept: application/json
```

```json
{"data": [], "message": "All sessions revoked successfully."}
```

HTTP `200` موفق؛ `401` احراز هویت ناموفق؛ `403` نقش ناکافی. خطاها در قالب [API-CONVENTIONS.md](../API-CONVENTIONS.md) هستند. Logout قبلی همچنان فقط نشست جاری را باطل می‌کند.
