# وضعیت Phase 07-C

این مرحله کامل نشده است. در این نوبت مدل‌های Attraction و AttractionType و رابطهٔ جاذبه و هتل، Resourceهای اولیه و Form Request اعتبارسنجی فاصله و زمان اضافه شدند. این فایل‌ها هنوز به route یا کنترلر متصل نیستند و قابل استفاده از API نیستند.

Migration واسط گالری برای شناسایی نام کلاس قدیمی هتل و morph alias فعلی اصلاح شد. سه migration قبلی هنوز اجرا و با MySQL تأیید نشده‌اند. انتقال رکوردهای یتیم می‌تواند به خطای کلید خارجی منجر شود و rollback جدول واسط ارتباط‌های جدید را حذف می‌کند.

| قابلیت | وضعیت |
|---|---|
| Migrationها | UNVERIFIED |
| مدل و رابطهٔ جاذبه | PARTIAL |
| Resource و اعتبارسنجی جاذبه | PARTIAL |
| CRUD، اتصال جاذبه، خروجی عمومی | NOT_IMPLEMENTED |
| جدول واسط گالری و حفظ فایل مشترک در API | NOT_IMPLEMENTED |
| وضعیت و گروه‌بندی امکانات و گالری | NOT_IMPLEMENTED |
| مستندات Swagger و Markdown برای قابلیت‌های جدید | NOT_IMPLEMENTED |
| تست‌های Phase 07-C | NOT_IMPLEMENTED |

هیچ دستور PHP، Composer، Artisan یا تست اجرا نشده است. قبل از اجرای migration لازم است کدهای باقیمانده، migrationها و رفتار backfill بازبینی و در محیط آزمایشی مستقل تأیید شوند. در وضعیت فعلی migrationها برای اجرا آماده نیستند.
