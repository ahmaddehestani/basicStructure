# ابطال یک نشست

- **روش و مسیر:** `DELETE /api/v1/admin/auth/sessions/{session}`
- **Route name:** `api.v1.admin.auth.sessions.destroy`
- **Authentication / Permission:** Bearer Token معتبر Sanctum و نقش `admin`.
- **Headers:** `Accept: application/json`, `Authorization: Bearer <token>`.
- **Path parameter:** `session` شناسهٔ عددی ردیف personal access token.
- **Query / Body:** ندارد.
- **Handler:** `AuthController@revokeSession`؛ خروجی موفق پیام ساده است و Resource لازم ندارد.

شناسه با query رابطهٔ `tokens()` روی کاربر جاری محدود می‌شود. بنابراین شناسهٔ توکن کاربر دیگر قابل مشاهده یا ابطال نیست و پاسخ آن `404` است. در صورت ابطال توکن جاری، درخواست فعلی موفق تمام می‌شود ولی درخواست‌های بعدی با آن Bearer رد می‌شوند. سایر توکن‌های همان کاربر تغییر نمی‌کنند.

نمونه:

```http
DELETE /api/v1/admin/auth/sessions/51
Authorization: Bearer <current-token>
Accept: application/json
```

```json
{"data": [], "message": "Session revoked successfully."}
```

HTTP `200` موفق؛ `401` احراز هویت ناموفق؛ `403` نقش ناکافی؛ `404` شناسه وجود ندارد یا به کاربر دیگری تعلق دارد. سایر خطاها مطابق [API-CONVENTIONS.md](../API-CONVENTIONS.md) هستند.
