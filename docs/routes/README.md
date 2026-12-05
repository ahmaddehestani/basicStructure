# فهرست مستند مستقل Routeهای API

برای مرور تعاملی از Swagger UI در `/api/documentation` یا OpenAPI JSON در `/docs` استفاده کنید؛ جزئیات هر endpoint همچنان در Markdown مستقل همین فهرست مرجع است. پیش از Phase 07، کاتالوگ ۹۸ نام route و ۱۴۵ عملیات HTTP داشت؛ یک route مدیریتی `PATCH` در Phase 07 افزوده شده است، بنابراین انتظار ایستا ۹۹ نام route و ۱۴۶ عملیات است. پوشش واقعی Route Collection با `SwaggerDocumentationTest` باید در محیط پروژه تأیید شود.

هر route ثبت‌شده یک صفحهٔ Markdown مستقل دارد. مسیرها از `php artisan route:list --path=api` استخراج شده‌اند. صفحهٔ هر endpoint روش، URI، احراز هویت، ورودی، handler و قالب خروجی را ثبت می‌کند. شرح envelope مشترک و نمونهٔ دقیق Resourceها در [`../API-CONVENTIONS.md`](../API-CONVENTIONS.md) است؛ فهرست کلی نیز در `../API.md` آمده است.

در بازبینی Phase 03، ۶۹ route API مستند بودند. با احتساب endpointهای مدیریت کاربر، بخش‌های وابسته به هتل، Phase 06 و route دستهٔ رسانه Phase 07، این کاتالوگ ۹۹ route `/api/v1` دارد. قرارداد خطا برای `/api/*` JSON است. Routeهای داخلی Laravel، Sanctum، Ignition و scaffold که جزو قرارداد `/api/v1` نیستند در این فهرست منظور نشده‌اند. Migrationهای Phase 06 هنوز اجرا نشده‌اند.

| Route name | روش | URI | مستند مستقل |
|---|---|---|---|
| `api.v1.admin.amenities.index` | `GET / HEAD` | `/api/v1/admin/amenities` | [api-v1-admin-amenities-index.md](api-v1-admin-amenities-index.md) |
| `api.v1.admin.amenities.store` | `POST` | `/api/v1/admin/amenities` | [api-v1-admin-amenities-store.md](api-v1-admin-amenities-store.md) |
| `api.v1.admin.amenities.show` | `GET / HEAD` | `/api/v1/admin/amenities/{amenity}` | [api-v1-admin-amenities-show.md](api-v1-admin-amenities-show.md) |
| `api.v1.admin.amenities.update` | `PUT / PATCH` | `/api/v1/admin/amenities/{amenity}` | [api-v1-admin-amenities-update.md](api-v1-admin-amenities-update.md) |
| `api.v1.admin.amenities.destroy` | `DELETE` | `/api/v1/admin/amenities/{amenity}` | [api-v1-admin-amenities-destroy.md](api-v1-admin-amenities-destroy.md) |
| `api.v1.admin.amenity-categories.index` | `GET / HEAD` | `/api/v1/admin/amenity-categories` | [api-v1-admin-amenity-categories-index.md](api-v1-admin-amenity-categories-index.md) |
| `api.v1.admin.amenity-categories.store` | `POST` | `/api/v1/admin/amenity-categories` | [api-v1-admin-amenity-categories-store.md](api-v1-admin-amenity-categories-store.md) |
| `api.v1.admin.amenity-categories.show` | `GET / HEAD` | `/api/v1/admin/amenity-categories/{amenity_category}` | [api-v1-admin-amenity-categories-show.md](api-v1-admin-amenity-categories-show.md) |
| `api.v1.admin.amenity-categories.update` | `PUT / PATCH` | `/api/v1/admin/amenity-categories/{amenity_category}` | [api-v1-admin-amenity-categories-update.md](api-v1-admin-amenity-categories-update.md) |
| `api.v1.admin.amenity-categories.destroy` | `DELETE` | `/api/v1/admin/amenity-categories/{amenity_category}` | [api-v1-admin-amenity-categories-destroy.md](api-v1-admin-amenity-categories-destroy.md) |
| `api.v1.admin.auth.login` | `POST` | `/api/v1/admin/auth/login` | [api-v1-admin-auth-login.md](api-v1-admin-auth-login.md) |
| `api.v1.admin.auth.logout` | `POST` | `/api/v1/admin/auth/logout` | [api-v1-admin-auth-logout.md](api-v1-admin-auth-logout.md) |
| `api.v1.admin.auth.me` | `GET / HEAD` | `/api/v1/admin/auth/me` | [api-v1-admin-auth-me.md](api-v1-admin-auth-me.md) |
| `api.v1.admin.auth.sessions.index` | `GET / HEAD` | `/api/v1/admin/auth/sessions` | [api-v1-admin-auth-sessions-index.md](api-v1-admin-auth-sessions-index.md) |
| `api.v1.admin.auth.sessions.destroy` | `DELETE` | `/api/v1/admin/auth/sessions/{session}` | [api-v1-admin-auth-sessions-destroy.md](api-v1-admin-auth-sessions-destroy.md) |
| `api.v1.admin.auth.logout-all` | `POST` | `/api/v1/admin/auth/logout-all` | [api-v1-admin-auth-logout-all.md](api-v1-admin-auth-logout-all.md) |
| `api.v1.admin.users.index` | `GET / HEAD` | `/api/v1/admin/users` | [api-v1-admin-users-index.md](api-v1-admin-users-index.md) |
| `api.v1.admin.users.store` | `POST` | `/api/v1/admin/users` | [api-v1-admin-users-store.md](api-v1-admin-users-store.md) |
| `api.v1.admin.users.show` | `GET / HEAD` | `/api/v1/admin/users/{user}` | [api-v1-admin-users-show.md](api-v1-admin-users-show.md) |
| `api.v1.admin.users.update` | `PATCH` | `/api/v1/admin/users/{user}` | [api-v1-admin-users-update.md](api-v1-admin-users-update.md) |
| `api.v1.admin.cities.index` | `GET / HEAD` | `/api/v1/admin/cities` | [api-v1-admin-cities-index.md](api-v1-admin-cities-index.md) |
| `api.v1.admin.cities.store` | `POST` | `/api/v1/admin/cities` | [api-v1-admin-cities-store.md](api-v1-admin-cities-store.md) |
| `api.v1.admin.cities.show` | `GET / HEAD` | `/api/v1/admin/cities/{city}` | [api-v1-admin-cities-show.md](api-v1-admin-cities-show.md) |
| `api.v1.admin.cities.update` | `PUT / PATCH` | `/api/v1/admin/cities/{city}` | [api-v1-admin-cities-update.md](api-v1-admin-cities-update.md) |
| `api.v1.admin.cities.destroy` | `DELETE` | `/api/v1/admin/cities/{city}` | [api-v1-admin-cities-destroy.md](api-v1-admin-cities-destroy.md) |
| `api.v1.admin.hotels.index` | `GET / HEAD` | `/api/v1/admin/hotels` | [api-v1-admin-hotels-index.md](api-v1-admin-hotels-index.md) |
| `api.v1.admin.hotels.store` | `POST` | `/api/v1/admin/hotels` | [api-v1-admin-hotels-store.md](api-v1-admin-hotels-store.md) |
| `api.v1.admin.hotels.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}` | [api-v1-admin-hotels-show.md](api-v1-admin-hotels-show.md) |
| `api.v1.admin.hotels.update` | `PUT / PATCH` | `/api/v1/admin/hotels/{hotel}` | [api-v1-admin-hotels-update.md](api-v1-admin-hotels-update.md) |
| `api.v1.admin.hotels.amenities.attach` | `POST` | `/api/v1/admin/hotels/{hotel}/amenities/{amenity}` | [api-v1-admin-hotels-amenities-attach.md](api-v1-admin-hotels-amenities-attach.md) |
| `api.v1.admin.hotels.amenities.detach` | `DELETE` | `/api/v1/admin/hotels/{hotel}/amenities/{amenity}` | [api-v1-admin-hotels-amenities-detach.md](api-v1-admin-hotels-amenities-detach.md) |
| `api.v1.admin.hotels.gallery.categories.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/gallery/categories` | [api-v1-admin-hotels-gallery-categories-index.md](api-v1-admin-hotels-gallery-categories-index.md) |
| `api.v1.admin.hotels.gallery.categories.store` | `POST` | `/api/v1/admin/hotels/{hotel}/gallery/categories` | [api-v1-admin-hotels-gallery-categories-store.md](api-v1-admin-hotels-gallery-categories-store.md) |
| `api.v1.admin.hotels.gallery.categories.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}` | [api-v1-admin-hotels-gallery-categories-show.md](api-v1-admin-hotels-gallery-categories-show.md) |
| `api.v1.admin.hotels.gallery.categories.update` | `PUT` | `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}` | [api-v1-admin-hotels-gallery-categories-update.md](api-v1-admin-hotels-gallery-categories-update.md) |
| `api.v1.admin.hotels.gallery.categories.patch` | `PATCH` | `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}` | [api-v1-admin-hotels-gallery-categories-patch.md](api-v1-admin-hotels-gallery-categories-patch.md) |
| `api.v1.admin.hotels.gallery.categories.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/gallery/categories/{category}` | [api-v1-admin-hotels-gallery-categories-destroy.md](api-v1-admin-hotels-gallery-categories-destroy.md) |
| `api.v1.admin.hotels.gallery.media.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/gallery/media` | [api-v1-admin-hotels-gallery-media-index.md](api-v1-admin-hotels-gallery-media-index.md) |
| `api.v1.admin.hotels.gallery.media.store` | `POST` | `/api/v1/admin/hotels/{hotel}/gallery/media` | [api-v1-admin-hotels-gallery-media-store.md](api-v1-admin-hotels-gallery-media-store.md) |
| `api.v1.admin.hotels.gallery.media.category.update` | `PATCH` | `/api/v1/admin/hotels/{hotel}/gallery/media/{media}/category` | [api-v1-admin-hotels-gallery-media-category-update.md](api-v1-admin-hotels-gallery-media-category-update.md) |
| `api.v1.admin.hotels.gallery.media.reorder` | `PUT` | `/api/v1/admin/hotels/{hotel}/gallery/media/order` | [api-v1-admin-hotels-gallery-media-reorder.md](api-v1-admin-hotels-gallery-media-reorder.md) |
| `api.v1.admin.hotels.gallery.media.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/gallery/media/{media}` | [api-v1-admin-hotels-gallery-media-destroy.md](api-v1-admin-hotels-gallery-media-destroy.md) |
| `api.v1.admin.hotels.policies.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/policies` | [api-v1-admin-hotels-policies-index.md](api-v1-admin-hotels-policies-index.md) |
| `api.v1.admin.hotels.policies.store` | `POST` | `/api/v1/admin/hotels/{hotel}/policies` | [api-v1-admin-hotels-policies-store.md](api-v1-admin-hotels-policies-store.md) |
| `api.v1.admin.hotels.policies.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/policies/{policy}` | [api-v1-admin-hotels-policies-show.md](api-v1-admin-hotels-policies-show.md) |
| `api.v1.admin.hotels.policies.update` | `PUT` | `/api/v1/admin/hotels/{hotel}/policies/{policy}` | [api-v1-admin-hotels-policies-update.md](api-v1-admin-hotels-policies-update.md) |
| `api.v1.admin.hotels.policies.patch` | `PATCH` | `/api/v1/admin/hotels/{hotel}/policies/{policy}` | [api-v1-admin-hotels-policies-patch.md](api-v1-admin-hotels-policies-patch.md) |
| `api.v1.admin.hotels.policies.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/policies/{policy}` | [api-v1-admin-hotels-policies-destroy.md](api-v1-admin-hotels-policies-destroy.md) |
| `api.v1.admin.hotels.reviews.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/reviews` | [api-v1-admin-hotels-reviews-index.md](api-v1-admin-hotels-reviews-index.md) |
| `api.v1.admin.hotels.reviews.update` | `PATCH` | `/api/v1/admin/hotels/{hotel}/reviews/{review}` | [api-v1-admin-hotels-reviews-update.md](api-v1-admin-hotels-reviews-update.md) |
| `api.v1.admin.hotels.rooms.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/rooms` | [api-v1-admin-hotels-rooms-index.md](api-v1-admin-hotels-rooms-index.md) |
| `api.v1.admin.hotels.rooms.store` | `POST` | `/api/v1/admin/hotels/{hotel}/rooms` | [api-v1-admin-hotels-rooms-store.md](api-v1-admin-hotels-rooms-store.md) |
| `api.v1.admin.hotels.rooms.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/rooms/{room}` | [api-v1-admin-hotels-rooms-show.md](api-v1-admin-hotels-rooms-show.md) |
| `api.v1.admin.hotels.rooms.update` | `PUT` | `/api/v1/admin/hotels/{hotel}/rooms/{room}` | [api-v1-admin-hotels-rooms-update.md](api-v1-admin-hotels-rooms-update.md) |
| `api.v1.admin.hotels.rooms.patch` | `PATCH` | `/api/v1/admin/hotels/{hotel}/rooms/{room}` | [api-v1-admin-hotels-rooms-patch.md](api-v1-admin-hotels-rooms-patch.md) |
| `api.v1.admin.hotels.rooms.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}` | [api-v1-admin-hotels-rooms-destroy.md](api-v1-admin-hotels-rooms-destroy.md) |
| `api.v1.admin.hotels.rooms.amenities.attach` | `POST` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/amenities/{amenity}` | [api-v1-admin-hotels-rooms-amenities-attach.md](api-v1-admin-hotels-rooms-amenities-attach.md) |
| `api.v1.admin.hotels.rooms.amenities.detach` | `DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/amenities/{amenity}` | [api-v1-admin-hotels-rooms-amenities-detach.md](api-v1-admin-hotels-rooms-amenities-detach.md) |
| `api.v1.admin.hotels.rooms.meal-plans.index` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans` | [api-v1-admin-hotels-rooms-meal-plans-index.md](api-v1-admin-hotels-rooms-meal-plans-index.md) |
| `api.v1.admin.hotels.rooms.meal-plans.store` | `POST` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans` | [api-v1-admin-hotels-rooms-meal-plans-store.md](api-v1-admin-hotels-rooms-meal-plans-store.md) |
| `api.v1.admin.hotels.rooms.meal-plans.show` | `GET / HEAD` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | [api-v1-admin-hotels-rooms-meal-plans-show.md](api-v1-admin-hotels-rooms-meal-plans-show.md) |
| `api.v1.admin.hotels.rooms.meal-plans.update` | `PUT` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | [api-v1-admin-hotels-rooms-meal-plans-update.md](api-v1-admin-hotels-rooms-meal-plans-update.md) |
| `api.v1.admin.hotels.rooms.meal-plans.patch` | `PATCH` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | [api-v1-admin-hotels-rooms-meal-plans-patch.md](api-v1-admin-hotels-rooms-meal-plans-patch.md) |
| `api.v1.admin.hotels.rooms.meal-plans.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/rooms/{room}/meal-plans/{mealPlan}` | [api-v1-admin-hotels-rooms-meal-plans-destroy.md](api-v1-admin-hotels-rooms-meal-plans-destroy.md) |
| `api.v1.admin.streets.index` | `GET / HEAD` | `/api/v1/admin/streets` | [api-v1-admin-streets-index.md](api-v1-admin-streets-index.md) |
| `api.v1.admin.streets.store` | `POST` | `/api/v1/admin/streets` | [api-v1-admin-streets-store.md](api-v1-admin-streets-store.md) |
| `api.v1.admin.streets.show` | `GET / HEAD` | `/api/v1/admin/streets/{street}` | [api-v1-admin-streets-show.md](api-v1-admin-streets-show.md) |
| `api.v1.admin.streets.update` | `PUT / PATCH` | `/api/v1/admin/streets/{street}` | [api-v1-admin-streets-update.md](api-v1-admin-streets-update.md) |
| `api.v1.admin.streets.destroy` | `DELETE` | `/api/v1/admin/streets/{street}` | [api-v1-admin-streets-destroy.md](api-v1-admin-streets-destroy.md) |
| `api.v1.amenities.index` | `GET / HEAD` | `/api/v1/amenities` | [api-v1-amenities-index.md](api-v1-amenities-index.md) |
| `api.v1.amenity-categories.index` | `GET / HEAD` | `/api/v1/amenity-categories` | [api-v1-amenity-categories-index.md](api-v1-amenity-categories-index.md) |
| `api.v1.cities.index` | `GET / HEAD` | `/api/v1/cities` | [api-v1-cities-index.md](api-v1-cities-index.md) |
| `api.v1.cities.streets` | `GET / HEAD` | `/api/v1/cities/{city:slug}/streets` | [api-v1-cities-streets.md](api-v1-cities-streets.md) |
| `api.v1.health` | `GET / HEAD` | `/api/v1/health` | [api-v1-health.md](api-v1-health.md) |
| `api.v1.hotels.index` | `GET / HEAD` | `/api/v1/hotels` | [api-v1-hotels-index.md](api-v1-hotels-index.md) |
| `api.v1.hotels.show` | `GET / HEAD` | `/api/v1/hotels/{hotel:slug}` | [api-v1-hotels-show.md](api-v1-hotels-show.md) |
| `api.v1.hotels.reviews.index` | `GET / HEAD` | `/api/v1/hotels/{hotel:slug}/reviews` | [api-v1-hotels-reviews-index.md](api-v1-hotels-reviews-index.md) |
| `api.v1.cities.show` | `GET / HEAD` | `/api/v1/cities/{city:slug}` | [api-v1-cities-show.md](api-v1-cities-show.md) |
| `api.v1.provinces.index` | `GET / HEAD` | `/api/v1/provinces` | [api-v1-provinces-index.md](api-v1-provinces-index.md) |
| `api.v1.provinces.cities.index` | `GET / HEAD` | `/api/v1/provinces/{province:slug}/cities` | [api-v1-provinces-cities-index.md](api-v1-provinces-cities-index.md) |
| `api.v1.hotel-types.index` | `GET / HEAD` | `/api/v1/hotel-types` | [api-v1-hotel-types-index.md](api-v1-hotel-types-index.md) |
| `api.v1.admin.provinces.index` | `GET / HEAD` | `/api/v1/admin/provinces` | [api-v1-admin-provinces-index.md](api-v1-admin-provinces-index.md) |
| `api.v1.admin.provinces.store` | `POST` | `/api/v1/admin/provinces` | [api-v1-admin-provinces-store.md](api-v1-admin-provinces-store.md) |
| `api.v1.admin.provinces.show` | `GET / HEAD` | `/api/v1/admin/provinces/{province}` | [api-v1-admin-provinces-show.md](api-v1-admin-provinces-show.md) |
| `api.v1.admin.provinces.update` | `PUT / PATCH` | `/api/v1/admin/provinces/{province}` | [api-v1-admin-provinces-update.md](api-v1-admin-provinces-update.md) |
| `api.v1.admin.provinces.destroy` | `DELETE` | `/api/v1/admin/provinces/{province}` | [api-v1-admin-provinces-destroy.md](api-v1-admin-provinces-destroy.md) |
| `api.v1.admin.hotel-types.index` | `GET / HEAD` | `/api/v1/admin/hotel-types` | [api-v1-admin-hotel-types-index.md](api-v1-admin-hotel-types-index.md) |
| `api.v1.admin.hotel-types.store` | `POST` | `/api/v1/admin/hotel-types` | [api-v1-admin-hotel-types-store.md](api-v1-admin-hotel-types-store.md) |
| `api.v1.admin.hotel-types.show` | `GET / HEAD` | `/api/v1/admin/hotel-types/{hotel_type}` | [api-v1-admin-hotel-types-show.md](api-v1-admin-hotel-types-show.md) |
| `api.v1.admin.hotel-types.update` | `PUT / PATCH` | `/api/v1/admin/hotel-types/{hotel_type}` | [api-v1-admin-hotel-types-update.md](api-v1-admin-hotel-types-update.md) |
| `api.v1.admin.hotel-types.destroy` | `DELETE` | `/api/v1/admin/hotel-types/{hotel_type}` | [api-v1-admin-hotel-types-destroy.md](api-v1-admin-hotel-types-destroy.md) |
| `api.v1.admin.provinces.featured-image.store` | `POST` | `/api/v1/admin/provinces/{province}/featured-image` | [api-v1-admin-provinces-featured-image-store.md](api-v1-admin-provinces-featured-image-store.md) |
| `api.v1.admin.provinces.featured-image.destroy` | `DELETE` | `/api/v1/admin/provinces/{province}/featured-image` | [api-v1-admin-provinces-featured-image-destroy.md](api-v1-admin-provinces-featured-image-destroy.md) |
| `api.v1.admin.cities.featured-image.store` | `POST` | `/api/v1/admin/cities/{city}/featured-image` | [api-v1-admin-cities-featured-image-store.md](api-v1-admin-cities-featured-image-store.md) |
| `api.v1.admin.cities.featured-image.destroy` | `DELETE` | `/api/v1/admin/cities/{city}/featured-image` | [api-v1-admin-cities-featured-image-destroy.md](api-v1-admin-cities-featured-image-destroy.md) |
| `api.v1.admin.hotels.featured-image.store` | `POST` | `/api/v1/admin/hotels/{hotel}/featured-image` | [api-v1-admin-hotels-featured-image-store.md](api-v1-admin-hotels-featured-image-store.md) |
| `api.v1.admin.hotels.featured-image.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/featured-image` | [api-v1-admin-hotels-featured-image-destroy.md](api-v1-admin-hotels-featured-image-destroy.md) |
| `api.v1.admin.hotels.intro-video.store` | `POST` | `/api/v1/admin/hotels/{hotel}/intro-video` | [api-v1-admin-hotels-intro-video-store.md](api-v1-admin-hotels-intro-video-store.md) |
| `api.v1.admin.hotels.intro-video.destroy` | `DELETE` | `/api/v1/admin/hotels/{hotel}/intro-video` | [api-v1-admin-hotels-intro-video-destroy.md](api-v1-admin-hotels-intro-video-destroy.md) |

## مسیرهای مدیریتی جاذبه — Phase 07-D

- [attraction-types / index](api-v1-admin-attraction-types-index.md)
- [attraction-types / store](api-v1-admin-attraction-types-store.md)
- [attraction-types / show](api-v1-admin-attraction-types-show.md)
- [attraction-types / update](api-v1-admin-attraction-types-update.md)
- [attraction-types / destroy](api-v1-admin-attraction-types-destroy.md)
- [attractions / index](api-v1-admin-attractions-index.md)
- [attractions / store](api-v1-admin-attractions-store.md)
- [attractions / show](api-v1-admin-attractions-show.md)
- [attractions / update](api-v1-admin-attractions-update.md)
- [attractions / destroy](api-v1-admin-attractions-destroy.md)

## ارتباط هتل و جاذبه — Phase 07-E

- [hotels attractions / index](api-v1-admin-hotels-attractions-index.md)
- [hotels attractions / store](api-v1-admin-hotels-attractions-store.md)
- [hotels attractions / update](api-v1-admin-hotels-attractions-update.md)
- [hotels attractions / patch](api-v1-admin-hotels-attractions-patch.md)
- [hotels attractions / destroy](api-v1-admin-hotels-attractions-destroy.md)
