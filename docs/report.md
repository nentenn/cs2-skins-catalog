# Звіт по проєкту CS2 Skins Catalog

## 1. Мета
Маркетплейс скінів CS2: перегляд каталогу, фільтри, сторінка товару, кошик, обране, відгуки, статичні сторінки (FAQ, контакти тощо), особистий кабінет із балансом/інвентарем/рефералами та адміні панель для керування товарами й категоріями.

## 2. Інструменти та стек
- Backend: PHP 8.2+, Laravel 12 (Blade, маршрути в `routes/web.php`, middleware auth/admin).
- Frontend: Vite, ES-модулі у `resources/js/app.js`, стилі у `resources/css/app.css`.
- БД: MySQL/MariaDB або SQLite; ORM Eloquent; міграції в `database/migrations`.
- Інше: npm для збірки, Composer для залежностей, storage для локального збереження відгуків (`storage/app/*.json`).

## 3. Структура проєкту (ключове)
- `app/Http/Controllers/*`: Shop, Cart, Favorites, UserProfile, Admin/Product/Category.
- `resources/views/`: сторінки каталогу, кошика, обраного, профілю; компоненти лейаутів і футера; статичні сторінки в `resources/views/pages/*`.
- `resources/js/app.js`: ініціалізація UI, ефекти, обробники форм/кнопок.
- `resources/css/app.css`: базові стилі, UI-елементи, анімації.
- `routes/web.php`: публічні сторінки, auth-захищені маршрути, admin-префікс, статичні сторінки футера, ендпоїнти відгуків та адвент-купонів.
- `database/migrations`: схеми таблиць (users, categories, products, reviews, favorites тощо) та додаткові поля (роль, API-ключ, аватар, поля скінів).

## 4. Скріншоти інтерфейсу
Додайте знімки екрана в `docs/screenshots/` і вставте посилання нижче:
- Головна/каталог: `docs/screenshots/home.png`
- Сторінка товару: `docs/screenshots/product.png`
- Кошик: `docs/screenshots/cart.png`
- Обране: `docs/screenshots/favorites.png`
- Кабінет користувача: `docs/screenshots/profile.png`
- Адмін-панель: `docs/screenshots/admin.png`

## 5. Схема бази даних (узагальнено)
- `users`: id, name, email (unique), password, email_verified_at, role (`user|admin`), api_key (nullable), avatar_path (nullable), remember_token, timestamps.
- `categories`: id, name, slug (unique), timestamps.
- `products`: id, name, slug (unique), category_id (FK→categories, cascade), price (decimal 10,2), image (text), description (text), rarity (string), quality (string), stattrak (bool), timestamps.
- `favorites`: id, user_id (FK→users, cascade), product_id (FK→products, cascade), timestamps.
- `reviews`: id, user_id (FK→users, cascade), product_id (FK→products, cascade), rating (tinyint), comment (text), timestamps.
- Стандартні таблиці Laravel: `password_reset_tokens`, `sessions`, `cache`, `jobs`.
- Локальні файли з відгуками (для публічних форм без авторизації): `storage/app/reviews.json`, `storage/app/product_reviews.json`.

## 6. Висновки та можливості розширення
- Підключити оплату/замовлення (створити таблиці orders/order_items, статуси, вебхуки від платіжного шлюзу).
- Додати пошук і сортування (повнотекстовий індекс, фільтри за ціною/рідкістю/якістю/StatTrak).
- Розширити профіль: історія покупок, 2FA, налаштування сповіщень.
- Кешування/оптимізація: кеш списків категорій/фільтрів, CDN для зображень, черги для надсилання листів/нотифікацій.
- Аналітика: логування подій, базова звітність по продажах/популярності товарів.
- Тести: unit/feature тести для кошика, обраного, відгуків, ACL адмінки; CI для lint/тестів.
