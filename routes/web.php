<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\UserProfileController;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Cookie;

/*
|--------------------------------------------------------------------------
| КОРЗИНА (auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Показ кошика
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    // Особистий кабінет: окремі розділи
    Route::get('/profile', [UserProfileController::class, 'index'])
        ->name('user.profile');
    Route::get('/profile/balance', [UserProfileController::class, 'balance'])
        ->name('user.balance');
    Route::get('/profile/withdraw', [UserProfileController::class, 'withdraw'])
        ->name('user.withdraw');
    Route::get('/profile/inventory', [UserProfileController::class, 'inventory'])
        ->name('user.inventory');
    Route::get('/profile/referral', [UserProfileController::class, 'referral'])
        ->name('user.referral');
    Route::post('/profile/api/generate', [UserProfileController::class, 'generateApiKey'])
        ->name('user.api.generate');
    Route::post('/profile/avatar', [UserProfileController::class, 'uploadAvatar'])
        ->name('user.avatar');

    // Додати товар (Route Model Binding)
    Route::post('/cart/add/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    // Оновити кількість товару
    Route::put('/cart/update/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    // Видалити товар
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    // Очистити весь кошик користувача
    Route::delete('/cart/clear', [CartController::class, 'clear'])
        ->name('cart.clear');

    //  Тимчасовий маршрут для очищення пошкоджених даних у сесії
    Route::get('/cart/fix/clear-session', function () {
        session()->forget('cart');
        return redirect()->route('cart.index')
                         ->with('success', 'Кеш кошика успішно очищено!');
    })->name('cart.fix');
});


/*
|--------------------------------------------------------------------------
| Магазин
|--------------------------------------------------------------------------
*/
Route::get('/', [ShopController::class, 'index'])
    ->name('shop.index');

// Якщо хочеш, можеш зробити Route Model Binding і тут,
// тоді у ShopController::show можна приймати Product $product
Route::get('/shop/{id}', [ShopController::class, 'show'])
    ->name('shop.show');

Route::resource('products', ProductController::class);

/*
|--------------------------------------------------------------------------
| Авторизований користувач
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | Улюблені
    |--------------------------------------------------------------------------
    */

    // Список улюблених
    Route::get('/favorites', [FavoriteController::class, 'list'])
        ->name('favorites.index');

    // Додати/прибрати
    Route::post('/favorite/{id}', [FavoriteController::class, 'toggle'])
        ->name('favorite.toggle');
});

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Адмінка
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [AdminController::class, 'index'])
            ->name('dashboard');

        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
    });

/*
|--------------------------------------------------------------------------
| Статичні сторінки (footer)
|--------------------------------------------------------------------------
*/
Route::view('/faq', 'pages.faq')->name('pages.faq');
Route::view('/how-it-works', 'pages.how')->name('pages.how');
Route::view('/guarantees', 'pages.guarantees')->name('pages.guarantees');
Route::view('/contacts', 'pages.contacts')->name('pages.contacts');
Route::view('/blog', 'pages.blog')->name('pages.blog');
Route::view('/privacy', 'pages.privacy')->name('pages.privacy');
Route::view('/terms', 'pages.terms')->name('pages.terms');
Route::view('/advent', 'pages.advent')->name('pages.advent');

Route::get('/reviews', function () {
    $reviews = [];
    if (Storage::disk('local')->exists('reviews.json')) {
        $reviews = json_decode(Storage::disk('local')->get('reviews.json'), true) ?: [];
    }
    return view('pages.reviews', ['reviews' => $reviews]);
})->name('pages.reviews');

Route::post('/reviews', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'nullable|email|max:150',
        'message' => 'required|string|max:2000',
    ]);

    $reviews = [];
    if (Storage::disk('local')->exists('reviews.json')) {
        $reviews = json_decode(Storage::disk('local')->get('reviews.json'), true) ?: [];
    }

    $reviews[] = [
        'name' => $data['name'],
        'email' => $data['email'] ?? null,
        'message' => $data['message'],
        'created_at' => now()->toDateTimeString(),
    ];

    Storage::disk('local')->put('reviews.json', json_encode($reviews, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    $response = redirect()->route('pages.reviews')->with('success', 'Відгук додано!');
    if ($request->cookie('advent_reward')) {
        $reward = json_decode($request->cookie('advent_reward'), true);
        $response->with('gift_awarded', '🎁 Скриня додана до твого облікового запису!');
        Cookie::queue(Cookie::forget('advent_reward'));
    }
    return $response;
});

// Відгуки для конкретного товару
Route::post('/shop/{product}/review', function (Product $product, Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:100',
        'message' => 'required|string|max:2000',
    ]);

    $all = [];
    if (Storage::disk('local')->exists('product_reviews.json')) {
        $all = json_decode(Storage::disk('local')->get('product_reviews.json'), true) ?: [];
    }

    $all[] = [
        'product_id' => $product->id,
        'name' => $data['name'],
        'message' => $data['message'],
        'created_at' => now()->toDateTimeString(),
    ];

    Storage::disk('local')->put('product_reviews.json', json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    $response = redirect()->route('shop.show', $product->id)->with('success', 'Відгук збережено!');
    if ($request->cookie('advent_reward')) {
        $reward = json_decode($request->cookie('advent_reward'), true);
        $response->with('gift_awarded', '🎁 Скриня PixelSkins очікує на тебе! Перевір свій профіль.');
        Cookie::queue(Cookie::forget('advent_reward'));
    }
    return $response;
})->name('shop.review');

Route::post('/advent/redeem', function (Request $request) {
    $data = $request->validate([
        'type' => 'required|string|in:coupon',
        'percent' => 'required_if:type,coupon|numeric|min:5|max:30',
    ]);

    if ($data['type'] === 'coupon') {
        $coupon = [
            'type' => 'coupon',
            'percent' => (int) $data['percent'],
            'claimed_at' => now()->toDateTimeString(),
            'expires_at' => now()->addDay()->toDateTimeString(),
        ];
        session(['advent_coupon' => $coupon]);
        Cookie::queue(Cookie::forget('advent_reward'));

        return response()->json([
            'status' => 'ok',
            'message' => 'Купон активовано! Знижка діятиме 24 години.',
            'coupon' => $coupon,
        ]);
    }

    return response()->json(['status' => 'ignored'], 200);
})->name('advent.redeem');

require __DIR__.'/auth.php';
