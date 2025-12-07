<x-app-layout>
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

        $productReviews = [];
        if (\Illuminate\Support\Facades\Storage::disk('local')->exists('product_reviews.json')) {
            $all = json_decode(\Illuminate\Support\Facades\Storage::disk('local')->get('product_reviews.json'), true) ?: [];
            $productReviews = array_values(array_filter($all, fn($r) => $r['product_id'] == $product->id));
        }
        if (empty($productReviews)) {
            $productReviews[] = [
                'name' => 'Demo користувач',
                'message' => 'Гарний скін, рідкість підсвічена, легко додати у вибране й кошик.',
                'created_at' => now()->toDateTimeString(),
            ];
        }
    @endphp

    <div class="max-w-6xl mx-auto px-4 lg:px-6 py-10 space-y-12">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

            <div class="card-neo border border-slate-700/60 p-6 relative overflow-hidden">
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute -top-12 right-6 h-44 w-44 rounded-full bg-cyan-400/15 blur-3xl"></div>
                    <div class="absolute bottom-[-30%] left-2 h-72 w-72 rounded-full bg-indigo-500/12 blur-3xl"></div>
                </div>

                <div class="flex items-start justify-between text-xs text-slate-400 relative z-10">
                    <div class="space-y-1">
                        <span class="pill text-[11px]">
                            {{ $product->category->name ?? 'Без категорії' }}
                        </span>
                        <span class="pill pill-soft text-[11px]">
                            ID: {{ $product->id }}
                        </span>
                    </div>

                    @if($product->stattrak)
                        <span class="pill badge-stattrak text-[11px]">
                            StatTrak
                        </span>
                    @endif
                </div>

                <div class="mt-6 relative z-10 bg-slate-900/60 border border-slate-800 rounded-2xl h-[360px] grid place-content-center overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-b from-white/5 to-transparent"></div>
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-contain relative z-10">
                </div>

                <div class="flex flex-wrap gap-2 mt-6 text-[11px] font-semibold relative z-10">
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
                </div>
            </div>


            <div class="card-neo border border-slate-700/60 p-6 space-y-6 relative overflow-hidden">
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute top-0 right-0 h-32 w-32 rounded-full bg-amber-300/10 blur-3xl"></div>
                </div>

                <div class="flex items-start justify-between gap-4 relative z-10">
                    <div>
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-400">Назва</p>
                        <h1 class="text-3xl font-bold text-amber-300 leading-tight">
                            {{ $product->name }}
                        </h1>
                    </div>

                    @auth
                        <form action="{{ route('favorite.toggle', $product->id) }}" method="POST">
                            @csrf
                            <button class="h-11 w-11 rounded-xl border border-slate-700/70 bg-white/5 grid place-content-center hover:border-amber-300 hover:text-amber-200 transition" title="Додати у вибране">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ $isFavorite ? 'fill-amber-300 text-amber-300' : 'text-slate-200' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.35-7-10a5 5 0 0 1 9-2.9A5 5 0 0 1 19 11c0 5.65-7 10-7 10Z" />
                                </svg>
                            </button>
                        </form>
                    @endauth
                </div>

                <div class="relative z-10 space-y-1">
                    <p class="text-sm uppercase text-slate-400">Ціна</p>
                    <p class="text-4xl font-bold text-amber-300 advent-price"
                       data-advent-price
                       data-price="{{ $product->price }}"
                       data-stattrak="{{ $product->stattrak ? '1' : '0' }}">
                        {{ number_format($product->price, 2, '.', ' ') }} UAH
                    </p>
                    <span class="text-sm text-emerald-300 font-semibold hidden" data-advent-note></span>
                </div>

                <div class="grid grid-cols-2 gap-4 relative z-10">
                    <div class="panel-dark p-3">
                        <p class="text-xs uppercase text-slate-400">Категорія</p>
                        <p class="text-sm font-semibold text-slate-100">
                            {{ $product->category->name ?? 'вЂ”' }}
                        </p>
                    </div>
                    <div class="panel-dark p-3">
                        <p class="text-xs uppercase text-slate-400">Рідкість</p>
                        <p class="text-sm font-semibold text-slate-100">
                            {{ $product->rarity ?? 'вЂ”' }}
                        </p>
                    </div>
                    <div class="panel-dark p-3">
                        <p class="text-xs uppercase text-slate-400">Якість</p>
                        <p class="text-sm font-semibold text-slate-100">
                            {{ $product->quality ?? 'вЂ”' }}
                        </p>
                    </div>
                    <div class="panel-dark p-3">
                        <p class="text-xs uppercase text-slate-400">StatTrak</p>
                        <p class="text-sm font-semibold text-slate-100">
                            {{ $product->stattrak ? 'Так' : 'Ні' }}
                        </p>
                    </div>
                </div>

                <div class="space-y-2 relative z-10">
                    <p class="text-xs uppercase text-slate-400">Опис</p>
                    <p class="text-slate-200 leading-relaxed text-sm">
                        {{ $product->description ?: 'Опис відсутній.' }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 relative z-10">
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button class="btn-yellow">
                            До кошика
                        </button>
                    </form>

                    <a href="{{ route('shop.index') }}"
                       class="btn-dark-outline">
                        Повернутися до каталогу
                    </a>
                </div>
            </div>
        </div>


        {{-- Reviews --}}
        <div class="card-neo border border-slate-700/60 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Відгуки</p>
                    <h2 class="text-xl font-bold text-white">Що кажуть про цей скін</h2>
                </div>
                <a href="#add-review" class="btn-dark-outline">Залишити відгук</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($productReviews as $rev)
                    <div class="panel-dark p-4 space-y-2">
                        <p class="font-semibold text-white">{{ $rev['name'] }}</p>
                        <p class="text-slate-200 text-sm leading-relaxed">{{ $rev['message'] }}</p>
                        @if(!empty($rev['created_at']))
                            <p class="text-xs text-slate-400">{{ \Illuminate\Support\Carbon::parse($rev['created_at'])->format('d.m.Y H:i') }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            <div id="add-review" class="space-y-3">
                <h3 class="text-lg font-semibold text-white">Додати свій відгук</h3>
                @if(session('success'))
                    <div class="bg-emerald-600/20 border border-emerald-500 text-emerald-200 rounded-xl px-4 py-3">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('gift_awarded'))
                    <div class="bg-amber-500/15 border border-amber-400 text-amber-200 rounded-xl px-4 py-3">
                        {{ session('gift_awarded') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="bg-red-600/20 border border-red-500 text-red-200 rounded-xl px-4 py-3 space-y-1">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif
                <form action="{{ route('shop.review', $product->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <input type="text" name="name" class="input-dark" placeholder="Імʼя" required>
                        <input type="email" class="input-dark" placeholder="Email (необовʼязково)" disabled>
                    </div>
                    <textarea name="message" class="input-dark h-28" placeholder="Твій відгук" required></textarea>
                    <button class="btn-dark w-full md:w-fit">Надіслати</button>
                </form>
            </div>
        </div>


        {{-- Related --}}
        @if($related->count())
            <div class="space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Схожі</p>
                        <h2 class="text-2xl font-bold text-slate-50">Схожі товари</h2>
                    </div>
                    <div class="hidden md:block h-px flex-1 bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">

                    @foreach($related as $item)
                        <a href="{{ route('shop.show', $item->id) }}" class="card-neo border border-slate-700/60 p-4 flex flex-col relative overflow-hidden hover:border-amber-300/70 transition">
                            <div class="absolute inset-0 bg-gradient-to-br from-white/5 via-transparent to-transparent opacity-25 pointer-events-none"></div>

                            <div class="w-full h-36 bg-slate-900/60 rounded-xl border border-slate-800 grid place-content-center overflow-hidden relative z-10">
                                <div class="absolute inset-0 bg-gradient-to-b from-white/5 to-transparent"></div>
                                <img src="{{ asset('storage/' . $item->image) }}"
                                     alt="{{ $item->name }}"
                                     class="w-full h-full object-contain relative z-10">
                            </div>

                            <h3 class="text-slate-50 font-semibold mt-3 text-sm leading-tight line-clamp-2 relative z-10">
                                {{ $item->name }}
                            </h3>

                            <p class="text-slate-400 text-xs mb-2 relative z-10">
                                {{ $item->category->name ?? 'Без категорії' }}
                            </p>

                            <div class="flex justify-between items-center gap-3 relative z-10">
                                <div class="flex flex-col gap-1">
                                    <span class="text-amber-300 font-bold text-sm advent-price"
                                          data-advent-price
                                          data-price="{{ $item->price }}"
                                          data-stattrak="{{ $item->stattrak ? '1' : '0' }}">
                                        {{ number_format($item->price, 2, '.', ' ') }} UAH
                                    </span>
                                    <span class="text-[10px] text-emerald-300 font-semibold hidden" data-advent-note></span>
                                </div>
                            </div>
                        </a>
                    @endforeach

                </div>
            </div>
        @endif

    </div>
</x-app-layout>
