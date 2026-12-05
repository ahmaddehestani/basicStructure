# فهرست مسیرها

`DELETE /api/v1/admin/gallery/media/{media}` حذف صریح رسانهٔ مستقل بلااستفاده است؛ [مستند مستقل](docs/routes/api-v1-admin-gallery-media-destroy.md). سایر routeهای رسانهٔ مشترک هنوز مستندسازی کامل نشده‌اند.

مالک مستقل رسانه هنوز به مسیرهای گالری متصل نیست؛ هیچ route جدید رسانهٔ مشترک در این مرحله اضافه نشده است.

Phase 07-E: `GET /api/v1/admin/hotels/{hotel}/attractions` و `POST/PUT/PATCH/DELETE /api/v1/admin/hotels/{hotel}/attractions/{attraction}`؛ همه با Sanctum و نقش admin. جزئیات عمومی `GET /api/v1/hotels/{hotel:slug}` آرایهٔ جاذبه‌ها دارد.

فهرست کامل مسیرهای موجود و مستندات مستقل در [docs/routes/README.md](docs/routes/README.md) نگهداری می‌شود.

مسیرهای مدیریتی جدید Phase 07-D: `/api/v1/admin/attraction-types` و `/api/v1/admin/attractions`؛ برای هر منبع فهرست و ایجاد و جزئیات، ویرایش و حذف موجود است. همهٔ این مسیرها به توکن Sanctum و نقش admin نیاز دارند. Attributes Swagger برای هر ۱۶ عملیات مربوط اضافه شده و تولید runtime هنوز تأیید نشده است.
