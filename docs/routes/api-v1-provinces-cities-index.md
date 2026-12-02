# فهرست شهرهای یک استان

- روش و مسیر: `GET /api/v1/provinces/{province:slug}/cities`
- احراز هویت: عمومی
- query: `q` فقط در نام شهر، `page`, `per_page`.
- پاسخ صفحه‌بندی‌شده از CityResource با استان و تصویر شاخص؛ استان نامعتبر `404` می‌دهد.
