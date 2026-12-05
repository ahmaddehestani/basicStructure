# مدیریت جاذبه: update

- روش: `PUT / PATCH`
- مسیر: `/api/v1/admin/attractions/{attraction}`
- دسترسی: Bearer Token معتبر Sanctum و نقش admin.
- فیلترهای فهرست: q, city_id, attraction_type_id, is_active, page, per_page. صفحه‌بندی پیش‌فرض ۲۰ و سقف ۱۰۰ است.
- فیلدهای ورودی: name, city_id, attraction_type_id, address, description, is_active, sort_order. در ایجاد، نام و کلیدهای وابستگی الزامی‌اند؛ برای نوع، slug نیز الزامی و یکتا است. در ویرایش فقط فیلدهای ارسالی تغییر می‌کنند. address و description جاذبه nullable هستند.
- ترتیب و وضعیت با sort_order و is_active مدیریت می‌شوند. city_id و attraction_type_id باید به رکورد موجود اشاره کنند.
- پاسخ موفق شامل data و message است؛ فهرست علاوه بر آن links و meta دارد. کد ایجاد ۲۰۱ و سایر موفقیت‌ها ۲۰۰ است.
- خطاها: ۴۰۱ بدون احراز هویت، ۴۰۳ بدون نقش، ۴۰۴ رکورد ناموجود، ۴۲۲ ورودی نامعتبر. حذف نوع در حال استفاده ۴۰۹ برمی‌گرداند.

نمونه درخواست ایجاد: `{"name":"Museum","city_id":1,"attraction_type_id":1}`.

جزئیات قرارداد مشترک در [API.md](../API.md) و Resource/Request متناظر در سورس آمده است. آزمون‌های این مرحله نوشته شده‌اند ولی اجرا نشده‌اند.