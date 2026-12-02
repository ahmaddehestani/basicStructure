# تصویر شاخص استان

- روش و مسیر: `POST /api/v1/admin/provinces/{province}/featured-image`
- احراز هویت: Bearer Token با Sanctum و نقش `admin`.
- Media Library: مجموعهٔ `featured_image`، تک‌فایلی و جدا از گالری دسته‌بندی‌شده.
- ورودی: multipart/form-data با فیلد اجباری `file`; نوع واقعی از بایت‌ها تشخیص داده و پسوند با آن تطبیق داده می‌شود. در جایگزینی، فایل قبلی تا ذخیره موفق فایل جدید حفظ می‌شود.
- فایل مجاز: JPG/JPEG، PNG، WebP با MIME واقعی JPEG/PNG/WebP؛ حداکثر ۴ MiB.
- پاسخ موفق: HTTP 201 و MediaResource با id، name، mime_type، size، url.
- خطاها: HTTP 401، 403، 404 یا 422. فایل ردشده در Storage ثبت نمی‌شود.
- handler: PresentationMediaController؛ اعتبارسنجی مشترک ValidMediaUpload.
