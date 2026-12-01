# ایجاد کاربر

- **روش و مسیر:** `POST /api/v1/admin/users`
- **Route name:** `api.v1.admin.users.store`
- **Authentication / Permission:** Bearer Token معتبر Sanctum و نقش `admin`.
- **Headers:** `Accept: application/json`, `Content-Type: application/json`, `Authorization: Bearer <admin-token>`.
- **Path / Query:** ندارد.
- **Request body:** `name` الزامی، string حداکثر ۲۵۵؛ `email` الزامی، ایمیل معتبر حداکثر ۲۵۵ و unique؛ `password` الزامی string حداقل ۱۲ نویسه؛ `password_confirmation` برای قاعدهٔ confirmed الزامی.
- **منع:** `role`, `roles`, `permissions` از ورودی ممنوع‌اند. کاربر تازه role نمی‌گیرد و به مدیر تبدیل نمی‌شود.
- **Validation:** `AdminUserRequest`; مدل User با cast `hashed` گذرواژه را hash می‌کند.
- **Resource:** `AdminUserResource` (`id`, `name`, `email`).

```http
POST /api/v1/admin/users
Authorization: Bearer <admin-token>
Content-Type: application/json
Accept: application/json
```

```json
{"name":"Sara","email":"sara@example.test","password":"<secret-minimum-12>","password_confirmation":"<secret-minimum-12>"}
```

پاسخ `201 Created`:

```json
{"data":{"id":17,"name":"Sara","email":"sara@example.test"},"message":"User created successfully."}
```

نمونهٔ خطای واقعی Laravel برای ورودی نامعتبر: `422` با `message` و خطاهای فیلدی:

```json
{"message":"The given data was invalid.","errors":{"email":["The email has already been taken."],"password":["The password field confirmation does not match."]}}
```

Statusها: `201`, `401`, `403`, `422`. گذرواژه در خروجی/Log ثبت نمی‌شود. ثبت‌نام عمومی، حذف، فعال‌سازی، انتساب role و تغییر رمز مدیر از این route خارج‌اند.
