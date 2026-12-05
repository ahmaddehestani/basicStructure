# Phase 07-D — مدیریت جاذبه

## وضعیت: PARTIAL / UNVERIFIED

کنترلرهای CRUD مدیریتی نوع جاذبه و جاذبه، Service فهرست و فیلتر، Form Requestهای ایجاد/ویرایش و فیلتر، Resourceهای مدیریتی و routeهای apiResource ایجاد شدند. هر دو منبع شامل فهرست صفحه‌بندی‌شده، جست‌وجو، وضعیت و ترتیب هستند؛ جاذبه‌ها با شناسهٔ شهر و نوع هم فیلتر می‌شوند. حذف نوع دارای جاذبه با ۴۰۹ رد می‌شود و کلید خارجی نیز از آن محافظت می‌کند. حذف جاذبه روابط pivot آن را مطابق migration حذف می‌کند.

ده مستند مستقل Markdown در docs/routes/ و یک Feature Test نوشته و صفحه‌ها در فهرست routeها ثبت شدند. Attributes مربوط به ۱۶ عملیات و schemaهای Request و Resource اضافه شدند. بررسی ایستا ۱۰۹ صفحهٔ route، ۱۶۲ عملیات کل و ۱۱۷ schema پیدا کرد؛ شناسهٔ عملیات تکراری، schema تکراری یا ارجاع schema ناموجود پیدا نشد. شمارش routeها از مستندات است و Route Collection در runtime تأیید نشده است. تست‌ها، تولید OpenAPI، سازگاری migration و نتیجهٔ runtime تأیید نشده‌اند. هیچ PHP، Composer، Artisan، migration یا تستی اجرا نشده است. `git diff --check` خطایی نداشت و هشدار line ending نشان داد.

برای بررسی دستی، `php artisan l5-swagger:generate` و `php artisan test --filter=SwaggerDocumentationTest` را اجرا کنید. تست دامنه با `php artisan test --filter=AttractionManagementApiTest` در محیط آزمایشی ایزوله اجرا می‌شود. Migrationها در این مرحله اجرا نشده‌اند.
