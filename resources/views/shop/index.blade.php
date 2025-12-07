{{-- resources/views/shop/index.blade.php --}}
<x-app-layout>

<div class="max-w-[1600px] mx-auto px-4 lg:px-6 py-10 space-y-10">                {{-- HERO --}}
    <div class="hero-ny p-6 md:p-10">
        <div class="relative flex flex-col lg:flex-row gap-8 lg:gap-12 items-stretch">
            <div class="flex-1 space-y-5 relative z-10">
                <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-xs uppercase tracking-[0.35em] text-amber-200">
                    <span>1–31</span>
                    <span>зимовий вигляд PixelSkins</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-black leading-tight text-white">
                    PixelSkins: неоновий каталог, зручність без зайвих кроків
                </h1>
                <p class="text-slate-200 text-lg max-w-2xl">
                    Швидкі фільтри, чисті картки та акценти, що підсвічують ціну й рідкість. Додавай у вибране та кошик без зайвих кроків. Прозорі знижки, зручний пошук і новорічні подарунки.
                </p>
                <div class="flex flex-wrap gap-3">
                    <span class="pill pill-soft">Усього позицій: {{ $products->total() }}</span>
                    <span class="pill">Категорій: {{ $categories->count() }}</span>
                    <span class="pill pill-soft">Лише перевірені</span>
                    <span class="pill">StatTrak підтримується</span>
                </div>
                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="winter-emoji">❄️ Легкий сніг</span>
                    <span class="winter-emoji">⛄ Зимовий вайб</span>
                    <span class="winter-emoji">🎁 Подарунки</span>
                    <span class="winter-emoji">🧊 Льодові знижки</span>
                </div>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('cart.index') }}" class="btn-hero-primary">
                        Перейти в кошик
                    </a>
                    <a href="{{ route('favorites.index') }}" class="btn-hero-ghost">
                        Переглянути вибране
                    </a>
                    <a href="{{ route('pages.reviews') }}" class="btn-hero-ghost">
                        Відгуки
                    </a>
                    <a href="{{ route('pages.advent') }}#gift-panel" class="btn-hero-ghost flex items-center gap-2">
                        <span>🎁</span> Відкрити подарунок
                    </a>
                </div>
            </div>

            <div class="hero-ny__promo w-full lg:max-w-sm">
                <div class="hero-ny__promo-content space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="hero-ny__icon">🎁</div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.4em] text-amber-200">1–31 грудня</p>
                            <p class="text-lg font-semibold text-white">Зимовий Advent з бонусами</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-300 leading-relaxed">
                        Щодня відкриваємо новий подарунок: кешбек на поповнення, безкоштовне зберігання у вибраному та знижки на StatTrak позиції.
                    </p>
                    <ul class="space-y-2 text-sm text-slate-200">
                        <li class="flex items-center justify-between border-b border-white/10 pb-2">
                            <span>Бонуси за поповнення</span>
                            <span class="text-amber-300 font-semibold">+15%</span>
                        </li>
                        <li class="flex items-center justify-between border-b border-white/10 pb-2">
                            <span>Знижки на StatTrak</span>
                            <span class="text-emerald-300 font-semibold">до -20%</span>
                        </li>
                        <li class="flex items-center justify-between">
                            <span>Подарунки за відгук</span>
                            <span class="text-sky-300 font-semibold">скриня ❄️</span>
                        </li>
                    </ul>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="hero-ny__stat">
                            <p class="text-xs uppercase tracking-wide text-slate-400">Позицій</p>
                            <p class="text-2xl font-bold text-white">{{ $products->total() }}</p>
                        </div>
                        <div class="hero-ny__stat">
                            <p class="text-xs uppercase tracking-wide text-slate-400">Рідкість</p>
                            <p class="text-xl font-semibold text-amber-200">7 кольорів</p>
                        </div>
                    </div>
                    <a href="{{ route('pages.advent') }}" class="btn-hero-ghost w-full justify-center">
                        Дізнатись умови акції
                    </a>
                </div>
            </div>
        </div>
    </div>

<div class="grid grid-cols-1 lg:grid-cols-[340px_1fr] gap-8 items-start">        {{-- Filters --}}
        <aside class="card-neo border border-slate-700/60 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Фільтри</p>
                    <h2 class="text-lg font-bold text-slate-50">Підібрати скіни</h2>
                </div>
                <a href="{{ route('shop.index') }}" class="text-sm text-slate-400 hover:text-cyan-200 underline">
                    Скинути
                </a>
            </div>

            <form id="filtersForm" method="GET"></form>

            <div class="space-y-3">

                <div class="space-y-2">
                    <label class="text-sm text-slate-300">Пошук</label>
                    <input type="text" name="search" form="filtersForm"
                           class="input-dark"
                           placeholder="Knife, AK-47, M4A4..."
                           value="{{ request('search') }}">
                </div>

                <div class="space-y-2">
                    <label class="text-sm text-slate-300">Категорія</label>
                    <select name="category" form="filtersForm" class="input-dark">
                        <option value="">Будь-яка</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(request('category')==$c->id)>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="space-y-2">
                        <label class="text-sm text-slate-300">Ціна від</label>
                        <input type="number" name="min_price" form="filtersForm"
                               class="input-dark" value="{{ request('min_price') }}">
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm text-slate-300">Ціна до</label>
                        <input type="number" name="max_price" form="filtersForm"
                               class="input-dark" value="{{ request('max_price') }}">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-sm text-slate-300">Рідкість</label>
                    <select name="rarity" form="filtersForm" class="input-dark">
                        <option value="">Не вказано</option>
                        @foreach([
                            'Ширпотреб',
                            'Промислове',
                            'Армійське',
                            'Заборонене',
                            'Засекречене',
                            'Таємне',
                            'Вкрай рідкісний'
                        ] as $r)
                            <option value="{{ $r }}" @selected(request('rarity') == $r)>
                                {{ $r }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-sm text-slate-300">Якість</label>
                    <select name="quality" form="filtersForm" class="input-dark">
                        <option value="">Не вказано</option>
                        @foreach([
                            'Прямо з заводу',
                            'Трохи поношене',
                            'Після польових випробувань',
                            'Поношене',
                            'Загартоване в боях'
                        ] as $q)
                            <option value="{{ $q }}" @selected(request('quality') == $q)>
                                {{ $q }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-sm text-slate-300">StatTrak</label>
                    <select name="stattrak" form="filtersForm" class="input-dark">
                        <option value="">Будь-який</option>
                        <option value="1" @selected(request('stattrak') == '1')>Тільки StatTrak</option>
                        <option value="0" @selected(request('stattrak') == '0')>Без StatTrak</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-sm text-slate-300">Сортування</label>
                    <select name="sort" form="filtersForm" class="input-dark">
                        <option value="">Без сортування</option>
                        <option value="price_asc" @selected(request('sort')=='price_asc')>Ціна ↑</option>
                        <option value="price_desc" @selected(request('sort')=='price_desc')>Ціна ↓</option>
                    </select>
                </div>

                <div class="flex gap-3 pt-2">
                    <button form="filtersForm" class="btn-dark w-full">Застосувати</button>
                    <a href="{{ route('shop.index') }}" class="btn-dark-outline w-full text-center">Скинути</a>
                </div>

            </div>
        </aside>


        {{-- Catalog --}}
        <section class="space-y-6 pb-12">

            @if($products->count())

                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div class="text-sm text-slate-300">
                        Знайдено:
                        <span class="text-amber-300 font-bold">{{ $products->total() }}</span>
                    </div>
                    <div class="hidden md:block h-px flex-1 bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
                </div>

                @php
                    $rarityColors = [
                        'Ширпотреб' => 'rarity-gray',
                        'Промислове' => 'rarity-sky',
                        'Армійське' => 'rarity-blue',
                        'Заборонене' => 'rarity-purple',
                        'Засекречене' => 'rarity-pink',
                        'Таємне' => 'rarity-red',
                        'Вкрай рідкісний' => 'rarity-gold',
                    ];
                @endphp

                <div class="grid gap-5" style="grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));">

                    @foreach($products as $product)

                        <div class="card-neo border border-slate-700/60 p-6 relative overflow-hidden flex flex-col gap-3 min-h-[460px] min-w-[240px]">
                            <div class="absolute inset-0 bg-gradient-to-br from-white/5 via-transparent to-transparent opacity-30 pointer-events-none"></div>

                            <div class="flex items-center justify-between text-xs text-slate-400 relative z-10">
                                <span class="pill text-[11px]">
                                    {{ $product->category->name ?? 'Без категорії' }}
                                </span>
                                <span class="text-slate-500">ID {{ $product->id }}</span>
                            </div>

                            <a href="{{ route('shop.show', $product->id) }}" class="block w-full">
                                <div class="w-full h-48 sm:h-52 bg-slate-900/60 rounded-xl border border-slate-800 grid place-content-center overflow-hidden relative z-10 hover:border-amber-300/70 transition">
                                    <div class="absolute inset-0 bg-gradient-to-b from-white/5 to-transparent"></div>
                                    <img src="{{ asset('storage/'.$product->image) }}"
                                         class="w-full h-full object-contain relative z-10" alt="{{ $product->name }}">
                                </div>
                            </a>

                            <h3 class="text-lg font-semibold text-slate-50 leading-tight line-clamp-2 relative z-10">
                                {{ $product->name }}
                            </h3>

                            <div class="flex flex-wrap gap-2 text-[11px] font-semibold relative z-10 min-h-[48px]">

                                @if($product->rarity)
                                    <span class="pill {{ $rarityColors[$product->rarity] ?? '' }}">
                                        {{ $product->rarity }}
                                    </span>
                                @endif

                                @if($product->quality)
                                    <span class="pill pill-soft">
                                        {{ $product->quality }}
                                    </span>
                                @endif

                                @if($product->stattrak)
                                    <span class="pill badge-stattrak">
                                        StatTrak
                                    </span>
                                @endif
                            </div>

                            <div class="price-row relative z-10 mt-1">
                                <div class="flex flex-col gap-1 min-w-0 price-stack">
                                    <p class="text-base text-slate-300 line-through hidden" data-advent-original></p>
                                    <p class="text-lg md:text-xl font-extrabold text-amber-300 tracking-tight advent-price tag-price"
                                       data-advent-price
                                       data-price="{{ $product->price }}"
                                       data-stattrak="{{ $product->stattrak ? '1' : '0' }}">
                                        {{ number_format($product->price, 2, '.', ' ') }} UAH
                                    </p>
                                    <span class="text-xs text-emerald-300 font-semibold hidden advent-note" data-advent-note></span>
                                </div>
                            </div>

                            <div class="mt-auto flex gap-2 relative z-10">
                                <form action="{{ route('favorite.toggle', $product->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button class="w-full btn-dark-outline flex items-center justify-center gap-2 text-sm h-11">
                                        У вибране
                                    </button>
                                </form>

                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button class="w-full btn-yellow text-sm h-11">
                                         До кошика
                                    </button>
                                </form>
                            </div>
                        </div>

                    @endforeach

                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>

            @else
                <p class="text-gray-400 text-center">Нічого не знайдено за цими фільтрами.</p>
            @endif

        </section>

    </div>

</div>
</x-app-layout>

@include('layouts.footer')








