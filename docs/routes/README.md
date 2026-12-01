# فهرست مستند مستقل Routeهای API

هر route ثبت‌شده یک صفحهٔ Markdown مستقل دارد. مسیرها از `php artisan route:list --path=api` استخراج شده‌اند. صفحهٔ هر endpoint روش، URI، احراز هویت، ورودی، handler و قالب خروجی را ثبت می‌کند. شرح envelope مشترک و نمونهٔ دقیق Resourceها در [`../API-CONVENTIONS.md`](../API-CONVENTIONS.md) است؛ فهرست کلی نیز در `../API.md` آمده است.

در بازبینی Phase 03، ۶۹ route API مستند بودند. Phase 05 هفت route مدیریت کاربران/نشست‌های Sanctum را اضافه کرده و برای routeهای جدید صفحهٔ مستقل Markdown ساخته است؛ اکنون ۷۶ route `/api/v1` در فهرست مستند می‌شوند. قرارداد خطا در Phase 04-B برای همهٔ `/api/*` JSON است. نتیجهٔ مرحله در `../../PHASE-05-USERS-AUTH-SESSIONS.md` ثبت شده است. Routeهای Laravel، Sanctum، Ignition و scaffold که جزو قرارداد `/api/v1` نیستند در این فهرست/API contract منظور نشده‌اند.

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
