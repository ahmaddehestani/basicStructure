# تصویر شاخص استان

- روش و مسیر: `DELETE /api/v1/admin/provinces/{province}/featured-image`
- احراز هویت: Bearer Token با Sanctum و نقش `admin`.
- Media Library: مجموعهٔ `featured_image`، تک‌فایلی و جدا از گالری دسته‌بندی‌شده.
- ورودی ندارد؛ مجموعهٔ مشخص‌شده حذف می‌شود.
- پاسخ موفق: HTTP 200 با data خالی و پیام حذف.
- خطاها: HTTP 401، 403، 404 یا 422. فایل ردشده در Storage ثبت نمی‌شود.
- handler: PresentationMediaController؛ اعتبارسنجی مشترک ValidMediaUpload.
