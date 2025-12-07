@php
    $activeCoupon = $adventCoupon ?? null;
    $links = [
        ['label' => 'Магазин', 'route' => 'shop.index'],
        ['label' => 'Вибране', 'route' => 'favorites.index'],
        ['label' => 'Відгуки', 'route' => 'pages.reviews'],
    ];
@endphp

<div
    x-data="{ menu: false, adminOpen: false }"
    class="fixed top-0 left-0 right-0 z-[20000] isolate bg-gradient-to-r from-[#11161d] via-[#0f141a] to-[#11161d] border-b border-white/5 shadow-[0_18px_70px_rgba(0,0,0,0.5)] backdrop-blur-xl"
    style="z-index: 99999;"
>
    <nav class="relative max-w-7xl mx-auto px-4 lg:px-6 h-18 flex items-center gap-4 text-sm text-slate-100" style="z-index: 99999;">

        {{-- Brand --}}
        <a href="{{ route('shop.index') }}" class="flex items-center gap-3 font-black text-xl md:text-2xl tracking-tight text-emerald-300 hover:text-emerald-200 transition">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500/70 to-emerald-400/60 text-[#0b120f] text-sm font-bold border border-emerald-400/50 shadow-[0_10px_30px_rgba(34,197,122,0.35)]">PX</span>
            PixelSkins
        </a>

        {{-- Primary links (desktop) --}}
        <div class="hidden md:flex items-center gap-1 font-semibold ml-4">
            <div class="flex items-center gap-1 px-1 py-1 rounded-2xl bg-white/5 border border-white/10 shadow-[0_12px_32px_rgba(0,0,0,0.35)]">
                @foreach($links as $link)
                    @php $active = request()->routeIs($link['route'].'*'); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="group relative px-4 py-2 rounded-xl transition @if($active) text-white bg-white/10 border border-white/10 shadow-inner @else text-slate-200 hover:text-white hover:bg-white/10 @endif">
                        <span>{{ $link['label'] }}</span>
                        <span class="pointer-events-none absolute left-3 right-3 -bottom-1 h-px bg-gradient-to-r from-transparent via-amber-300/80 to-transparent transform origin-center transition duration-200 @if($active) scale-x-100 @else scale-x-0 group-hover:scale-x-100 @endif"></span>
                    </a>
                @endforeach
            </div>
        </div>

        @if($activeCoupon && isset($activeCoupon['percent']))
            <div class="hidden md:flex items-center gap-2 ml-4 px-3 py-1 rounded-2xl border border-emerald-400/40 bg-emerald-500/10 text-emerald-100 text-xs font-semibold">
                <span>🎁</span>
                <span>Купон -{{ $activeCoupon['percent'] }}%</span>
            </div>
        @endif

        {{-- Mobile toggle --}}
        <button
            class="md:hidden ml-auto inline-flex items-center justify-center h-10 w-10 rounded-xl border border-white/10 bg-white/5 hover:border-amber-300 hover:text-amber-200 transition"
            @click="menu = !menu"
            :aria-expanded="menu"
            aria-label="Toggle navigation"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        {{-- Right cluster --}}
        <div class="hidden md:flex items-center gap-2 ml-auto">

            {{-- Cart --}}
            <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-gradient-to-r from-amber-400/95 to-amber-300 text-slate-950 font-semibold shadow-[0_16px_42px_rgba(249,200,80,0.35)] hover:from-amber-300 hover:to-amber-200 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M3 5h2l1.6 9h11.3L20 8H7" />
                    <circle cx="9" cy="19" r="1.25" />
                    <circle cx="17" cy="19" r="1.25" />
                </svg>
                Кошик
                @if(session('cart') && count(session('cart')) > 0)
                    <span class="absolute -top-2 -right-3 bg-red-600 text-[11px] font-bold text-white px-1.5 py-0.5 rounded-full">
                        {{ count(session('cart')) }}
                    </span>
                @endif
            </a>

            {{-- Admin dropdown --}}
            @if(Auth::user() && Auth::user()->is_admin)
                <div class="relative" @keydown.escape.window="adminOpen = false">
                    <button
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-white/10 bg-white/5 hover:border-amber-300 hover:text-amber-200 transition"
                        @click="adminOpen = !adminOpen"
                        :aria-expanded="adminOpen"
                        aria-haspopup="true"
                        type="button"
                    >
                        <span class="font-semibold">Admin</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 9l6 6 6-6" />
                        </svg>
                    </button>
                    <div
                        x-show="adminOpen"
                        x-transition.opacity.duration.150ms
                        x-transition.scale.origin.top.duration.150ms
                        @click.outside="adminOpen = false"
                        x-cloak
                        style="display: none; z-index: 100000; top: calc(100% + 12px);"
                        class="absolute right-0 w-52 rounded-2xl border border-white/10 bg-slate-950/95 backdrop-blur-2xl shadow-[0_20px_60px_rgba(0,0,0,0.55)] p-2 space-y-1 origin-top-right"
                    >
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition">
                            <span class="text-slate-200">Дашборд</span>
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition">
                            <span class="text-slate-200">Товари</span>
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition">
                            <span class="text-slate-200">Категорії</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="flex items-center gap-3 w-full text-left px-3 py-2 rounded-xl hover:bg-white/5 transition text-red-300 font-semibold">
                                Вийти
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- User badge / auth --}}
            @auth
                <div class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-xl border border-white/10 bg-white/5 text-xs uppercase tracking-[0.15em]">
                    {{ Auth::user()->name }}
                </div>
            @else
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-white/10 bg-white/5 hover:border-amber-300 hover:text-amber-200 transition text-xs uppercase tracking-[0.14em]">
                    Увійти
                </a>
            @endauth
        </div>
    </nav>

    {{-- Mobile panel --}}
    <div
        x-show="menu"
        x-transition.opacity.duration.150ms
        x-transition.scale.origin.top.duration.150ms
        x-cloak
        style="display: none;"
        class="md:hidden mx-4 mt-2 rounded-2xl border border-white/10 bg-slate-950/95 backdrop-blur-2xl shadow-[0_18px_60px_rgba(0,0,0,0.55)] p-3 space-y-2 text-slate-100"
    >
        @foreach($links as $link)
            <a href="{{ route($link['route']) }}" class="block px-3 py-2 rounded-xl hover:bg-white/5 transition">
                {{ $link['label'] }}
            </a>
        @endforeach

        @if($activeCoupon && isset($activeCoupon['percent']))
            <div class="rounded-2xl border border-emerald-400/30 bg-emerald-500/10 px-3 py-2 text-sm text-emerald-100">
                🎁 Купон -{{ $activeCoupon['percent'] }}% активний
            </div>
        @endif

        <div class="flex gap-2 pt-1">
            <a href="{{ route('favorites.index') }}" class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl border border-white/10 bg-white/5 hover:border-amber-300 hover:text-amber-200 transition">
                Вибране
            </a>
            <a href="{{ route('cart.index') }}" class="flex-1 inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-gradient-to-r from-amber-400/95 to-amber-300 text-slate-950 font-semibold shadow-[0_12px_36px_rgba(249,200,80,0.35)] hover:from-amber-300 hover:to-amber-200 transition">
                Кошик
            </a>
        </div>

        @if(Auth::user() && Auth::user()->is_admin)
            <div class="pt-1 border-t border-white/5 mt-2">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400 px-1 pb-1">Admin</p>
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl hover:bg-white/5 transition">Дашборд</a>
                <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-xl hover:bg-white/5 transition">Товари</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded-xl hover:bg-white/5 transition">Категорії</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-3 py-2 rounded-xl hover:bg-white/5 transition text-red-300 font-semibold">
                        Вийти
                    </button>
                </form>
            </div>
        @endif

        <div class="pt-1 border-t border-white/5 mt-2">
            @auth
                <div class="px-3 py-2 rounded-xl bg-white/5 border border-white/10 text-xs uppercase tracking-[0.15em]">
                    {{ Auth::user()->name }}
                </div>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-xl border border-white/10 bg-white/5 hover:border-amber-300 hover:text-amber-200 transition text-xs uppercase tracking-[0.14em]">
                    Увійти
                </a>
            @endauth
        </div>
    </div>
</div>
