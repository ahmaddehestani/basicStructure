# api.v1.admin.hotels.gallery.media.category.update

**روش:** `PATCH`
**URI:** `/api/v1/admin/hotels/{hotel}/gallery/media/{media}/category`
**نام route:** `api.v1.admin.hotels.gallery.media.category.update`
**احراز هویت:** Bearer Token معتبر Sanctum و نقش `admin`.

## رفتار

دستهٔ یک رسانهٔ موجود در گالری همان هتل را تغییر می‌دهد. ارسال `gallery_category_id: null` رسانه را بدون دسته می‌کند. این عملیات فایل Media Library را حذف یا جابه‌جا نمی‌کند.

## ورودی

پارامترهای مسیر `hotel` و `media` باید به منابع موجود اشاره کنند و رسانه باید متعلق به هتل مسیر باشد؛ در غیر این صورت `404` برمی‌گردد.

بدنهٔ JSON:

| فیلد | وضعیت | قاعده |
|---|---|---|
| `gallery_category_id` | الزامی و nullable | شناسهٔ صحیح دستهٔ موجود یا `null` |

نمونه:

```json
{"gallery_category_id": 4}
```

## پاسخ و خطا

`200 OK` با قالب موفق مرکزی و `GalleryMediaResource` در `data`؛ Resource شامل `id`, `name`, `mime_type`, `url`, `category` است. خطاها: `401` بدون توکن، `403` بدون نقش مدیر، `404` هتل/رسانه ناموجود یا رسانه متعلق به هتل دیگر، `405` روش نامعتبر، `422` ورودی نامعتبر، `429` محدودیت نرخ درخواست.

## پیاده‌سازی و آزمون

**Handler:** `App\Http\Controllers\Api\V1\Admin\HotelGalleryController@updateMediaCategory`
**Form Request:** `AdminGalleryMediaCategoryRequest`
**Resource:** `GalleryMediaResource`
**تست:** سناریوی تغییر دسته در `tests/Feature/HotelGalleryUploadSecurityTest.php` نوشته شده؛ در Phase 07 به‌دلیل محدودیت اجرای دستورات، اجرا نشده است.
