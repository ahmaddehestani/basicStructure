# ارتباط جاذبه با هتل: destroy

- روش: `DELETE`؛ مسیر: `/api/v1/admin/hotels/{hotel}/attractions/{attraction}`.
- دسترسی: Bearer Token معتبر Sanctum و نقش admin. هتل و جاذبه باید موجود باشند و ویرایش یا حذف فقط برای ارتباط همان هتل مجاز است.
- فهرست: `page` و `per_page` با پیش‌فرض ۲۰ و سقف ۱۰۰؛ برای جستجو و فیلتر شهر و نوع از `GET /api/v1/admin/attractions` استفاده کنید.
- ورودی ایجاد و ویرایش: `distance_meters`, `drive_minutes`, `walk_minutes` اختیاری، عدد صحیح غیرمنفی یا null؛ `sort_order` اختیاری، عدد صحیح غیرمنفی. ویرایش فقط مقادیر ارسالی را تغییر می‌دهد. مقدار صفر معتبر است.
- نمونه درخواست: `{"distance_meters":1250,"drive_minutes":4,"walk_minutes":null,"sort_order":1}`.
- پاسخ ایجاد ۲۰۱ و ویرایش ۲۰۰: `{"data":{"id":1,"name":"Museum","address":null,"description":null,"city":{"id":1,"name":"City","slug":"city","short_description":null},"type":{"id":1,"name":"Museum","slug":"museum"},"distance_meters":1250,"distance_kilometers":1.25,"drive_minutes":4,"walk_minutes":null,"sort_order":1},"message":"Attraction attached successfully."}`. متن پیام ویرایش متفاوت است. فهرست دارای data، links، meta و message است. حذف data خالی و message برمی‌گرداند.
- خطاها: ۴۰۱ بدون احراز هویت، ۴۰۳ بدون نقش، ۴۰۴ منبع یا ارتباط ناموجود، ۴۲۲ ورودی نامعتبر، ۴۰۹ اتصال تکراری، ۴۲۹ محدودیت درخواست. حذف ارتباط، جاذبه را حذف نمی‌کند.
- cache جزئیات هتل در پروژه فعلی استفاده نشده است؛ invalidation هدفمند به Phase 16 وابسته است.