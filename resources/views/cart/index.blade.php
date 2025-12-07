{{-- resources/views/cart/index.blade.php --}}
<x-app-layout>

<div class="max-w-7xl mx-auto px-4 lg:px-6 py-8 space-y-8">

    <div class="flex items-start justify-between flex-wrap gap-4">
        <div class="space-y-2">
            <p class="text-xs uppercase tracking-[0.25em] text-slate-400">кошик</p>
            <h1 class="text-3xl font-bold text-amber-300">Кошик</h1>
            <p class="text-slate-300">Огляд усіх доданих товарів та швидке оновлення кількості без зайвих переходів.</p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('cart.fix') }}"
               class="btn-dark-outline">
                Очистити сесію кошика
            </a>

            <a href="{{ route('shop.index') }}" class="btn-dark-outline">
                Повернутися до каталогу
            </a>
        </div>
    </div>

    @if(count($items))

        @php $total = 0; @endphp

        <div class="space-y-5">

            @foreach($items as $id => $item)

                @php
                    $p   = $item['product'];
                    $qty = $item['quantity'];
                    $total += $p->price * $qty;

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

                <div class="card-neo border border-slate-700/60 rounded-2xl p-5 flex flex-col sm:flex-row gap-6 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-white/5 via-transparent to-transparent opacity-25 pointer-events-none"></div>

                    <div class="w-40 h-40 bg-slate-900/60 rounded-xl border border-slate-800 overflow-hidden relative z-10">
                        <img src="{{ asset('storage/'.$p->image) }}" class="w-full h-full object-contain">
                    </div>

                    <div class="flex-1 space-y-3 relative z-10">

                        <h2 class="text-xl font-bold text-amber-200">{{ $p->name }}</h2>

                        <p class="text-slate-400 text-sm">{{ $p->category->name ?? 'Без категорії' }}</p>

                        <div class="flex flex-wrap gap-2 text-[11px] font-semibold min-h-[48px]">

                            @if($p->rarity)
                                <span class="pill {{ $rarityColors[$p->rarity] ?? '' }}">
                                    {{ $p->rarity }}
                                </span>
                            @endif

                            @if($p->quality)
                                <span class="pill pill-soft">
                                    {{ $p->quality }}
                                </span>
                            @endif

                            @if($p->stattrak)
                                <span class="pill badge-stattrak">
                                    StatTrak
                                </span>
                            @endif

                            <span class="pill pill-soft">
                                ID: {{ $p->id }}
                            </span>
                        </div>

                        <form action="{{ route('cart.update', ['id' => $p->id]) }}"
                              method="POST"
                              class="flex items-center gap-3 mt-3">

                            @csrf
                            @method('PUT')

                            <input type="number"
                                   name="quantity"
                                   min="1"
                                   value="{{ $qty }}"
                                   class="w-24 input-dark">

                            <button class="btn-dark-outline">
                                Оновити
                            </button>
                        </form>

                    </div>

                    <div class="flex flex-col justify-between items-end relative z-10">

                        <p class="text-amber-300 text-2xl font-bold whitespace-nowrap">
                            ₴{{ number_format($p->price * $qty, 0, '.', ' ') }}
                        </p>

                        <form action="{{ route('cart.remove', $id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn-dark-outline">
                                Видалити
                            </button>
                        </form>
                    </div>

                </div>

            @endforeach

        </div>

        <div class="card-neo border border-slate-700/60 rounded-2xl p-6 flex justify-between items-center mt-8">
            <span class="text-slate-300">Загальна сума:</span>
            <span class="text-amber-300 text-3xl font-bold whitespace-nowrap">
                ₴{{ number_format($total, 0, '.', ' ') }}
            </span>
        </div>

    @else

        <div class="card-neo border border-slate-700/60 rounded-2xl p-10 text-center text-slate-300">
            Кошик порожній.
            <br>
            <a href="{{ route('shop.index') }}" class="text-amber-300 hover:text-amber-200 underline">
                Перейти до каталогу
            </a>
        </div>

    @endif

</div>

</x-app-layout>
