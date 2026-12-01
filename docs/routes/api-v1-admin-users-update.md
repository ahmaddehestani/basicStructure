# ویرایش کاربر

- **روش و مسیر:** `PATCH /api/v1/admin/users/{user}`
- **Route name:** `api.v1.admin.users.update`
- **Authentication / Permission:** Bearer Token معتبر Sanctum و نقش `admin`.
- **Headers:** `Accept: application/json`, `Content-Type: application/json`, `Authorization: Bearer <admin-token>`.
- **Path parameter:** `user` شناسهٔ عددی کاربر.
- **Body اختیاری:** `name` رشته حداکثر ۲۵۵؛ `email` ایمیل معتبر حداکثر ۲۵۵ و یکتا به‌جز همین کاربر. فیلدهای ارسال‌نشده حفظ می‌شوند.
- **ممنوع:** `password`, `role`, `roles`, `permissions`؛ سیاست تغییر رمز توسط مدیر و مدیریت نقش تصویب نشده است.
- **Validation:** `AdminUserRequest`.
- **Resource:** `AdminUserResource` (`id`, `name`, `email`).

```http
PATCH /api/v1/admin/users/17
Authorization: Bearer <admin-token>
Content-Type: application/json
Accept: application/json
```

```json
{"name":"Sara Updated"}
```

پاسخ `200 OK`:

```json
{"data":{"id":17,"name":"Sara Updated","email":"sara@example.test"},"message":"User updated successfully."}
```

`401`, `403`, `404` و `422` در صورت ورودی نامعتبر/فیلد ممنوع. خطای validation دارای `message` و `errors` است. عملیات نشست یا توکن را تغییر نمی‌دهد.
