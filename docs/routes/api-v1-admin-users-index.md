# فهرست کاربران

- **روش و مسیر:** `GET /api/v1/admin/users`
- **Route name:** `api.v1.admin.users.index`
- **Authentication / Permission:** Bearer Token معتبر Sanctum و نقش `admin`.
- **Headers:** `Accept: application/json`, `Authorization: Bearer <token>`.
- **Path / Body:** ندارد.
- **Query:** `q` اختیاری، رشته حداکثر ۱۵۰ نویسه؛ فقط نام یا ایمیل. `page` عدد مثبت؛ `per_page` عدد ۱ تا ۱۰۰، پیش‌فرض ۲۰.
- **Validation:** `AdminUserIndexRequest`؛ sort/include/column دریافتی از کاربر وجود ندارد و ترتیب ثابت نام سپس شناسه است.
- **Resource:** `AdminUserResource` با کلیدهای `id`, `name`, `email`.

نمونه:

```http
GET /api/v1/admin/users?q=sara&page=1&per_page=20
Authorization: Bearer <admin-token>
Accept: application/json
```

```json
{
  "data": [{"id": 17, "name": "Sara", "email": "sara@example.test"}],
  "links": {"first": "http://localhost/api/v1/admin/users?page=1", "last": "http://localhost/api/v1/admin/users?page=1", "prev": null, "next": null},
  "meta": {"current_page": 1, "from": 1, "last_page": 1, "links": [{"url": null, "label": "&laquo; Previous", "active": false}, {"url": "http://localhost/api/v1/admin/users?page=1", "label": "1", "active": true}, {"url": null, "label": "Next &raquo;", "active": false}], "path": "http://localhost/api/v1/admin/users", "per_page": 20, "to": 1, "total": 1},
  "message": "Users retrieved successfully."
}
```

صفحه‌بندی Laravel است. هیچ password، remember token، role، permission یا token در این Resource نیست.

HTTP `200`, `401`, `403`, `422`. خطای validation از قالب `message` و `errors` پیروی می‌کند؛ نمونهٔ عمومی در [API-CONVENTIONS.md](../API-CONVENTIONS.md).
