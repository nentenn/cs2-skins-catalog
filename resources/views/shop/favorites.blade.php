<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 lg:px-6 py-8 space-y-6">

        <h1 class="text-3xl font-bold text-yellow-400 mb-6">
            Вибране (старий макет)
        </h1>

        @if($favorites->count())
            @php
                $rarityColors = [
                    'Ширпотреб' => 'bg-gray-700 text-gray-100',
                    'Промислове' => 'bg-sky-700 text-white',
                    'Армійське' => 'bg-blue-600 text-white',
                    'Заборонене' => 'bg-purple-600 text-white',
                    'Засекречене' => 'bg-pink-600 text-white',
                    'Таємне' => 'bg-red-600 text-white',
                    'Вкрай рідкісний' => 'bg-amber-400 text-black',
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                @foreach($favorites as $fav)
                    @php $product = $fav->product; @endphp

                    @if($product)

                    <div class="bg-[#0A1220] border border-gray-800 rounded-2xl p-4 
                                hover:border-yellow-400 transition shadow flex flex-col">

                        <img src="{{ asset('storage/'.$product->image) }}"
                             class="w-full h-44 object-contain rounded-xl mb-4">

                        <h3 class="text-yellow-300 font-semibold mb-1 text-sm leading-tight line-clamp-3">
                            {{ $product->name }}
                        </h3>

                        <p class="text-gray-400 text-xs mb-2">
                            {{ $product->category->name ?? 'Без категорії' }}
                        </p>

                        <div class="flex flex-wrap gap-2 mb-3 text-[11px] font-semibold min-h-[48px]">
                            @if($product->rarity)
                                <span class="px-3 py-1 rounded-lg {{ $rarityColors[$product->rarity] ?? 'bg-gray-700 text-white' }}">
                                    {{ $product->rarity }}
                                </span>
                            @endif

                            @if($product->quality)
                                <span class="px-3 py-1 bg-slate-800 border border-slate-600 rounded-lg text-xs text-gray-200">
                                    {{ $product->quality }}
                                </span>
                            @endif

                            @if($product->stattrak)
                                <span class="px-3 py-1 bg-orange-600 text-white rounded-lg text-xs font-semibold">
                                    StatTrak
                                </span>
                            @endif

                            <span class="px-3 py-1 bg-slate-700 text-gray-200 rounded-lg text-xs">
                                ID: {{ $product->id }}
                            </span>
                        </div>

                        <div class="mt-auto flex justify-between items-center">

                            <span class="text-yellow-400 font-bold text-base whitespace-nowrap">
                            {{ number_format($product->price, 0, '.', ' ') }} UAH
                            </span>

                            <div class="flex gap-2">
                                <a href="{{ route('shop.show', $product->id) }}"
                                   class="px-3 py-1.5 bg-sky-700 hover:bg-sky-600 text-white text-xs font-semibold rounded-lg">
                                    Детальніше
                                </a>

                                <a href="{{ route('cart.add', $product->id) }}"
                                   class="px-3 py-1.5 bg-green-600 hover:bg-green-500 text-white text-xs font-semibold rounded-lg">
                                    До кошика
                                </a>

                                <a href="{{ route('favorite.toggle', ['id' => $product->id]) }}"
                                   class="px-3 py-1.5 bg-red-600 hover:bg-red-500 text-white text-xs font-bold rounded-lg">
                                    Прибрати
                                </a>
                            </div>

                        </div>

                    </div>

                    @endif
                @endforeach
            </div>
        @else
            <p class="text-gray-400">
                У вибраному поки немає елементів. Додай предмети з
                <a href="{{ route('shop.index') }}" class="text-yellow-400 hover:text-yellow-300 underline">
                    каталогу
                </a>.
            </p>
        @endif

    </div>
</x-app-layout>
