# جزئیات عمومی هتل

## جاذبه‌های مرتبط — Phase 07-E

پاسخ `data.attractions` آرایهٔ جاذبه‌های متصل، فعال و دارای نوع فعال است؛ اگر جاذبه‌ای نباشد آرایه خالی است. هر عضو شامل `id`, `name`, `address`, `description`, `city`, `type`, `distance_meters`, `distance_kilometers`, `drive_minutes`, `walk_minutes`, `sort_order` است. فاصله و زمان‌ها nullable هستند؛ کیلومتر از تقسیم متر بر ۱۰۰۰ به دست می‌آید. مرتب‌سازی بر اساس ترتیب ارتباط و سپس شناسه است. هتل غیرفعال یا منتشرنشده ۴۰۴ می‌دهد. برای جزئیات هتل cache دامنه‌ای در پروژه فعلی شناسایی نشده است.

نمونهٔ عضو: `{"id":1,"name":"Museum","address":null,"description":null,"city":{"id":1,"name":"City","slug":"city","short_description":null},"type":{"id":1,"name":"Museum","slug":"museum"},"distance_meters":1250,"distance_kilometers":1.25,"drive_minutes":4,"walk_minutes":null,"sort_order":1}`.

- روش: GET / HEAD
- مسیر: /api/v1/hotels/{hotel:slug}
- دسترسی: عمومی

## ورودی
پارامتر مسیر hotel برابر slug.

## رفتار
فقط هتل فعال و منتشرشده. description کامل، اطلاعات ساختمان و اقامت، تصویر شاخص، ویدیوی معرفی، گالری دسته‌بندی‌شده، اتاق‌ها و روابط نمایشی دارد. نوع غیرفعال نمایش داده نمی‌شود.

## پاسخ
HTTP 200 با HotelResource؛ هتل ناموجود/غیرقابل‌نمایش 404.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
