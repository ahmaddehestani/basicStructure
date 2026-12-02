# دریافت جزئیات شهر

- روش و مسیر: `GET /api/v1/cities/{city:slug}`
- احراز هویت: عمومی
- ورودی مسیر: `city` برابر slug شهر.
- پاسخ `200`: `{data: {id, name, slug, short_description, province, featured_image, description}, message}`. رسانه و استان با Resourceهای تودرتو ارائه می‌شوند.
- پاسخ `404`: شهر پیدا نشود.
