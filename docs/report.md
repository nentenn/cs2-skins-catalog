# Звіт про проєкт CS2 Skins Catalog

## 1. Мета
Маркетплейс скінів CS2: перегляд каталогу з фільтрами, сторінка товару з відгуками, кошик, обране, статичні сторінки (FAQ, контакти, гарантії, блог, політика, оферта, адвент-календар), особистий кабінет (баланс, інвентар, реферали, API-ключ, аватар) та адмін-панель для керування товарами й категоріями.

## 2. Стек та інструменти
- Backend: PHP 8.2+, Laravel 12 (Blade, маршрути у `routes/web.php`, middleware `auth`/`admin`).
- Frontend: Vite, ES-модулі в `resources/js/app.js`, стилі в `resources/css/app.css`.
- Дані: MySQL/MariaDB або SQLite; ORM Eloquent; міграції в `database/migrations`.
- Файли: локальне збереження відгуків у `storage/app/reviews.json` та `storage/app/product_reviews.json`; аватари в `storage/app/public/avatars`.
- Dev: Composer, npm, artisan, Vite; PostCSS/Tailwind-стилі.

## 3. Структура та ключові модулі
- `routes/web.php` — публічні сторінки, кошик/обране/профіль під `auth`, адмін-зона під `admin`, статичні сторінки футера, ендпоїнти відгуків і адвент-купона.
- `app/Http/Controllers/*` — Shop (каталог, товар), Cart (CRUD кошика), Favorite (тумблер обраного), UserProfile (баланс/інвентар/реферали, API-ключ, аватар), AdminController + resource-контролери Category/Product.
- `resources/views/` — лейаути (`layouts/app`, `components/*`), сторінки магазину (`shop/*`), кошика (`cart/*`), обраного (`favorites/*`), профілю (`profile/*`), статичні сторінки (`pages/*`), footer (`layouts/footer`).
- `resources/js/app.js` — ініціалізація UI, ефекти, обробники кнопок/форм.
- `resources/css/app.css` — стилі для навігації, карточок, бейджів рідкості, секцій профілю, анімацій і адаптиву.
- `database/migrations` — таблиці `users`, `categories`, `products`, `reviews`, `favorites` + додаткові поля (роль, API-ключ, аватар, характеристики скінів).

## 4. Основні маршрути й контролери
Ключові маршрути (скорочено):
```php
// routes/web.php
Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{id}', [ShopController::class, 'show'])->name('shop.show');

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/profile', [UserProfileController::class, 'index'])->name('user.profile');
    Route::get('/profile/balance', [UserProfileController::class, 'balance'])->name('user.balance');
    Route::get('/profile/inventory', [UserProfileController::class, 'inventory'])->name('user.inventory');
    Route::get('/profile/referral', [UserProfileController::class, 'referral'])->name('user.referral');
    Route::post('/profile/api/generate', [UserProfileController::class, 'generateApiKey'])->name('user.api.generate');
    Route::post('/profile/avatar', [UserProfileController::class, 'uploadAvatar'])->name('user.avatar');

    Route::get('/favorites', [FavoriteController::class, 'list'])->name('favorites.index');
    Route::post('/favorite/{id}', [FavoriteController::class, 'toggle'])->name('favorite.toggle');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
});

Route::view('/faq', 'pages.faq')->name('pages.faq');
Route::view('/contacts', 'pages.contacts')->name('pages.contacts');
Route::view('/privacy', 'pages.privacy')->name('pages.privacy');
Route::view('/terms', 'pages.terms')->name('pages.terms');
Route::view('/advent', 'pages.advent')->name('pages.advent');
```

Приклад логіки профілю:
```php
// app/Http/Controllers/UserProfileController.php (фрагмент)
public function generateApiKey(Request $request)
{
    $user = $request->user();
    $user->api_key = Str::random(40);
    $user->save();

    return back()->with('success', 'API ключ згенеровано.');
}

public function uploadAvatar(Request $request)
{
    $data = $request->validate(['avatar' => 'required|image|max:2048']);
    $user = $request->user();

    if ($user->avatar_path) {
        Storage::disk('public')->delete($user->avatar_path);
    }

    $path = $request->file('avatar')->store('avatars', 'public');
    $user->avatar_path = $path;
    $user->save();

    return back()->with('success', 'Аватар оновлено.');
}
```

## 5. Інтерфейс (скріншоти)
Збережіть скріншоти в `docs/screenshots/` і підставте імена:
- Головна/каталог: `home.png`
- Сторінка товару: `product.png`
- Кошик: `cart.png`
- Обране: `favorites.png`
- Кабінет користувача: `profile.png`
- Адмін-панель: `admin.png`

## 6. Схема БД (узагальнено)
- `users`: id, name, email (unique), password, email_verified_at, role (`user|admin`), api_key (nullable), avatar_path (nullable), remember_token, timestamps.
- `categories`: id, name, slug (unique), timestamps.
- `products`: id, name, slug (unique), category_id (FK→categories, cascade), price (decimal 10,2), image (text), description (text), rarity, quality, stattrak (bool), timestamps.
- `favorites`: id, user_id (FK→users, cascade), product_id (FK→products, cascade), timestamps.
- `reviews`: id, user_id (FK→users, cascade), product_id (FK→products, cascade), rating (tinyint), comment, timestamps.
- Стандартні Laravel таблиці: `password_reset_tokens`, `sessions`, `cache`, `jobs`.

Фрагменти міграцій:
```php
// database/migrations/2025_11_18_221540_create_products_table.php
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->foreignId('category_id')->constrained()->onDelete('cascade');
    $table->decimal('price', 10, 2)->default(0);
    $table->text('image')->nullable();
    $table->text('description')->nullable();
    $table->timestamps();
});
```
```php
// 2025_11_25_205207_add_skin_fields_to_products.php
$table->string('rarity')->nullable();
$table->string('quality')->nullable();
$table->boolean('stattrak')->default(false);
```
```php
// 2025_12_05_000001_add_api_key_and_avatar_to_users_table.php
$table->string('api_key', 80)->nullable()->after('remember_token');
$table->string('avatar_path')->nullable()->after('api_key');
```

## 7. Фронтенд (JS/CSS)
- `resources/js/app.js`: обробники кліків/скролу, відкриття модалок, анімації, інтеракції з елементами каталогу.
```js
// resources/js/app.js (фрагмент)
document.querySelectorAll('[data-toggle="favorite"]').forEach(btn => {
  btn.addEventListener('click', () => {
    btn.classList.toggle('is-active');
  });
});
```
- `resources/css/app.css`: базова сітка, шапка/футер, карточки товарів, бейджі рідкості, стани кнопок, ховери/анімації (Tailwind-стиль через PostCSS).

## 8. Розгортання та запуск
```bash
composer install
cp .env.example .env        # або copy .env.example .env на Windows
php artisan key:generate
php artisan migrate
npm install
npm run dev                 # для розробки (hot reload)
npm run build               # продакшен-збірка
php artisan serve           # локальний сервер, або composer run dev
```

## 9. Висновки та можливості розширення
- Додати оплату й замовлення: таблиці orders/order_items, статуси, вебхуки платіжного шлюзу.
- Пошук і сортування: повнотекстовий індекс, фільтри за ціною/рідкістю/якістю/StatTrak.
- Розширити профіль: історія покупок, 2FA, налаштування сповіщень.
- Оптимізація: кеш категорій/фільтрів, CDN для зображень, черги для листів/нотифікацій.
- Аналітика: логування подій, базова звітність по продажах і популярності товарів.
- Тести й CI: unit/feature для кошика, обраного, відгуків, ACL адмінки; CI для lint/тестів.

## 10. Де шукати матеріали
- Маршрути: `routes/web.php`
- Контролери: `app/Http/Controllers/*`
- Види: `resources/views/` (layouts, components, shop, cart, favorites, profile, pages)
- Стилі/JS: `resources/css/app.css`, `resources/js/app.js`
- Міграції: `database/migrations/*`
