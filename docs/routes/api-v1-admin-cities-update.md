# ویرایش شهر

- روش: PUT / PATCH
- مسیر: /api/v1/admin/cities/{city}
- دسترسی: Bearer Sanctum و نقش admin

## ورودی
JSON جزئی: province_id، name، slug، description، short_description، پرچم‌ها و ترتیب‌های Featured.

## رفتار
در PATCH فیلدهای حذف‌شده حفظ می‌شوند. شهر دارای هتل به استان دیگری منتقل نمی‌شود (409).

## پاسخ
HTTP 200 و AdminCityResource.

قالب خطا مطابق قرارداد مرکزی API است؛ اعتبارسنجی با HTTP 422 و errors برمی‌گردد. نمونه‌های JSON و فهرست کامل فیلدها در docs/API.md و API-CONVENTIONS.md قرار دارند.
