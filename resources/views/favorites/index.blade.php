<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 lg:px-6 py-8 space-y-6">

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-2">
                <p class="text-xs uppercase tracking-[0.25em] text-slate-400">список</p>
                <h1 class="text-3xl font-bold text-amber-300">Вибране</h1>
                <p class="text-slate-300">
                    Швидкий доступ до скіни, які ти не хочеш втрачати з поля зору. Додавай у кошик або переглядай деталі.
                </p>
            </div>

            <a href="{{ route('shop.index') }}" class="btn-dark-outline">
                Повернутися до каталогу
            </a>
        </div>

        @if($favorites->count())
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

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($favorites as $fav)
                    @php $product = $fav->product; @endphp

                    @if($product)
                        <div class="card-neo border border-slate-700/60 rounded-2xl p-4 flex flex-col relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-br from-white/6 via-transparent to-transparent opacity-30 pointer-events-none"></div>

                            <div class="w-full h-40 bg-slate-900/60 rounded-xl border border-slate-800 grid place-content-center overflow-hidden relative z-10">
                                <div class="absolute inset-0 bg-gradient-to-b from-white/5 to-transparent"></div>
                                <img src="{{ asset('storage/'.$product->image) }}"
                                     class="w-full h-full object-contain relative z-10">
                            </div>

                            <h3 class="text-amber-200 font-semibold mt-3 text-sm leading-tight line-clamp-3 relative z-10">
                                {{ $product->name }}
                            </h3>

                            <p class="text-slate-400 text-xs mb-3 relative z-10">
                                {{ $product->category->name ?? 'Без категорії' }}
                            </p>

                            <div class="flex flex-wrap gap-2 mb-3 text-[11px] font-semibold relative z-10 min-h-[48px]">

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

                                <span class="pill pill-soft">
                                    ID: {{ $product->id }}
                                </span>
                            </div>

                            <div class="mt-auto pt-2 flex justify-between items-center relative z-10">

                                <span class="text-amber-300 font-bold text-base whitespace-nowrap">
                                    ₴{{ number_format($product->price, 0, '.', ' ') }}
                                </span>

                                <div class="flex gap-2">
                                    <a href="{{ route('shop.show', $product->id) }}"
                                       class="btn-dark-outline text-xs px-3">
                                        Детальніше
                                    </a>

                                    <a href="{{ route('favorite.toggle', ['id' => $product->id]) }}"
                                       class="btn-dark-outline text-xs px-3">
                                        Прибрати
                                    </a>
                                </div>

                            </div>

                        </div>
                    @endif

                @endforeach
            </div>
        @else
            <div class="card-neo border border-slate-700/60 p-8 text-slate-300">
                У тебе поки немає елементів у вибраному.
                Додай вподобані предмети з
                <a href="{{ route('shop.index') }}" class="text-amber-300 hover:text-amber-200 underline">
                    каталогу
                </a>.
            </div>
        @endif

    </div>
</x-app-layout>
