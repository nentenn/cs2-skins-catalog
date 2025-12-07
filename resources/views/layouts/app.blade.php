<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'PixelSkins' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { background: #0a0a0a; overflow-x: hidden; position: relative; z-index: 1; }
        .snow-container { position: fixed; inset: 0; width: 100%; height: 100%; pointer-events: none; overflow: hidden; z-index: 0; }
        .snowflake { position: absolute; top: -10px; color: #fff; opacity: .7; font-size: 8px; user-select: none; animation: fall linear infinite; filter: drop-shadow(0 0 3px rgba(255,255,255,.4)); }
        @keyframes fall { 0% { transform: translateY(-10px) translateX(0);} 100% { transform: translateY(105vh) translateX(15px);} }
    </style>
</head>
<body class="min-h-screen text-slate-100">
    <div class="snow-container" id="snow" aria-hidden="true"></div>

    <div
        x-data="layoutState()"
        @open-topup.window="openTopup()"
        class="relative z-10"
    >
        <div class="fixed top-0 left-0 right-0 z-50 bg-gradient-to-r from-[#040814] via-[#0b1733] to-[#040814] border-b border-white/10 shadow-xl backdrop-blur-xl">
            <nav class="max-w-7xl mx-auto px-4 lg:px-6 h-18 flex items-center gap-6 text-slate-100 flex-nowrap">
                <a href="{{ route('shop.index') }}" class="flex items-center gap-3 font-black text-xl md:text-2xl text-amber-300">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-amber-300/20 border border-amber-300/40">PX</span>
                    PixelSkins
                </a>
                <div class="hidden md:flex items-center gap-4 ml-6 text-sm font-semibold">
                    <a href="{{ route('shop.index') }}" class="hover:text-amber-200 transition">Магазин</a>
                    <a href="{{ route('favorites.index') }}" class="hover:text-amber-200 transition">Обране</a>
                    <a href="{{ route('pages.reviews') }}" class="hover:text-amber-200 transition">Відгуки</a>
                </div>
                <div class="ml-auto flex flex-row flex-nowrap items-center gap-3">
                    @guest
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl border border-white/10 bg-white/5 text-slate-100 font-semibold hover:border-amber-200 hover:text-amber-200 transition">Увійти</a>
                    @endguest

                    @auth
                        <div x-data="{ userOpen: false }" class="relative">
                            <button
                                class="flex items-center gap-3 px-3 py-2 rounded-xl border border-white/10 bg-white/5 hover:border-amber-300 hover:text-amber-200 transition shrink-0"
                                @click="userOpen = !userOpen"
                                :aria-expanded="userOpen"
                                aria-haspopup="true"
                                type="button"
                            >
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 border border-white/20 text-sm font-semibold overflow-hidden">
                                    @if(Auth::user()->avatar_url ?? false)
                                        <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="h-full w-full object-cover">
                                    @else
                                        {{ mb_strtoupper(mb_substr(Auth::user()->name ?? 'U', 0, 1, 'UTF-8'), 'UTF-8') }}
                                    @endif
                                </span>
                                <div class="text-left leading-tight">
                                    <div class="text-sm font-semibold">{{ Auth::user()->name }}</div>
                                    <div class="text-[11px] text-amber-200/80">0.00 ₴ (0.00 $)</div>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 9l6 6 6-6" /></svg>
                            </button>
                            <div
                                x-show="userOpen"
                                x-transition.opacity.duration.150ms
                                x-transition.scale.origin.top.duration.150ms
                                @click.outside="userOpen = false"
                                x-cloak
                                style="display:none; z-index:100000; top: calc(100% + 12px);"
                                class="absolute right-0 w-56 rounded-2xl border border-white/10 bg-slate-950/95 backdrop-blur-2xl shadow-[0_20px_60px_rgba(0,0,0,0.55)] p-2 space-y-1 origin-top-right"
                            >
                                <div class="px-3 pb-1 pt-2 text-xs font-semibold text-amber-200/80">{{ Auth::user()->name }}</div>
                                <button
                                    type="button"
                                    class="flex items-center gap-3 w-full text-left px-3 py-2 rounded-xl bg-white/5 text-slate-100 hover:bg-white/10 transition"
                                    @click.prevent="userOpen=false; openTopup()"
                                >
                                    Поповнити баланс
                                </button>
                                <a href="{{ route('user.profile') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition text-slate-200">Особистий кабінет</a>
                                <a href="{{ route('user.inventory') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition text-slate-200">Інвентар</a>
                                <a href="{{ route('user.referral') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition text-slate-200">Реферальний кабінет</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="flex items-center gap-3 w-full text-left px-3 py-2 rounded-xl hover:bg-white/5 transition text-red-300 font-semibold">Вийти</button>
                                </form>
                            </div>
                        </div>
                    @endauth

                    <a href="{{ route('cart.index') }}" class="px-4 py-2 rounded-xl bg-amber-400 text-black font-semibold hover:bg-amber-300 transition shrink-0">Кошик</a>

                    @if(Auth::user() && Auth::user()->is_admin)
                        <div x-data="{ adminOpen: false }" class="relative">
                            <button
                                class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-white/10 bg-white/5 hover:border-amber-300 hover:text-amber-200 transition shrink-0"
                                @click="adminOpen = !adminOpen"
                                :aria-expanded="adminOpen"
                                aria-haspopup="true"
                                type="button"
                            >
                                <span class="font-semibold">Admin</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 9l6 6 6-6" /></svg>
                            </button>
                            <div
                                x-show="adminOpen"
                                x-transition.opacity.duration.150ms
                                x-transition.scale.origin.top.duration.150ms
                                @click.outside="adminOpen = false"
                                x-cloak
                                style="display:none; z-index:100000; top: calc(100% + 12px);"
                                class="absolute right-0 w-52 rounded-2xl border border-white/10 bg-slate-950/95 backdrop-blur-2xl shadow-[0_20px_60px_rgba(0,0,0,0.55)] p-2 space-y-1 origin-top-right"
                            >
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition"><span class="text-slate-200">Дашборд</span></a>
                                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition"><span class="text-slate-200">Товари</span></a>
                                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-white/5 transition"><span class="text-slate-200">Категорії</span></a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="flex items-center gap-3 w-full text-left px-3 py-2 rounded-xl hover:bg-white/5 transition text-red-300 font-semibold">Вийти</button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </nav>
        </div>

        <main class="pt-28 max-w-7xl mx-auto px-4 lg:px-6 relative z-10">
            {{ $slot ?? '' }}
            @yield('content')
        </main>

        <!-- Modals -->
        <template x-teleport="body">
            <!-- Topup -->
            <div
                x-show="showTopup"
                x-transition.opacity.duration.150ms
                x-transition.scale.origin.center.duration.150ms
                class="fixed inset-0 z-[7000] flex items-center justify-center px-4"
                style="background: rgba(0,0,0,0.65);"
                @click.self="showTopup = false"
            >
                <div class="w-full max-w-lg bg-slate-900/95 border border-white/10 rounded-2xl shadow-2xl shadow-black/50 p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="text-lg font-bold text-slate-100">Поповнити баланс</div>
                        <button class="text-slate-400 hover:text-white" @click="showTopup=false">✕</button>
                    </div>
                    <div class="space-y-3 text-sm text-slate-200">
                        <label class="block space-y-2">
                            <span class="text-slate-400 text-xs uppercase">Сума поповнення</span>
                            <div class="flex gap-2 items-stretch">
                                <div class="px-3 flex items-center justify-center bg-black/40 border border-white/10 rounded-lg text-lg text-slate-100 min-w-[52px]" x-text="symbols[topupCurrency]"></div>
                                <input type="number" min="0" step="0.01" placeholder="0.00" class="w-full bg-black/40 border border-white/10 rounded-lg px-3 py-2 text-slate-100 focus:outline-none focus:border-amber-200">
                                <select x-model="topupCurrency" class="bg-black/40 border border-white/10 rounded-lg px-2 py-2 text-slate-100 focus:outline-none focus:border-amber-200">
                                    <option value="USD">$ USD</option>
                                    <option value="UAH">₴ UAH</option>
                                </select>
                            </div>
                        </label>
                        <div class="text-xs text-slate-400">Мінімальна сума поповнення: <span x-text="minTopup[topupCurrency]"></span> <span x-text="symbols[topupCurrency]"></span></div>
                        <div class="grid grid-cols-4 gap-2 text-xs">
                            @foreach(['USDT TRC-20','USDT ERC-20','USDT BSC','USDT TON','Bitcoin','Ethereum','Litecoin','USDC','SOLANA','CARTS'] as $method)
                                <button class="px-2 py-2 rounded-lg bg-white/5 border border-white/10 hover:border-amber-200/40 text-slate-100 transition">{{ $method }}</button>
                            @endforeach
                        </div>
                        <div class="bg-amber-500/15 border border-amber-400/40 rounded-lg px-3 py-2 text-xs text-amber-100 leading-relaxed flex items-start gap-2">
                            <span class="mt-0.5 text-amber-200">ℹ</span>
                            <span>Зверніть увагу: кошти, отримані з депозитів, можна витратити лише на покупку скінів. Вивести або перевести їх на інший акаунт неможливо.</span>
                        </div>
                        <div class="text-[11px] text-slate-400">
                            Натискаючи кнопку нижче, ви погоджуєтеся з <a href="{{ route('pages.privacy') }}" class="text-amber-200 hover:text-amber-100 underline">політикою конфіденційності</a>.
                        </div>
                        <label class="block space-y-2">
                            <span class="text-slate-400 text-xs uppercase">Email для квитанції</span>
                            <input type="email" placeholder="you@example.com" class="w-full bg-black/40 border border-white/10 rounded-lg px-3 py-2 text-slate-100 focus:outline-none focus:border-amber-200">
                        </label>
                        <button class="w-full mt-2 px-4 py-3 rounded-lg bg-amber-400 text-black font-semibold hover:bg-amber-300 transition">Оплатити</button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <script>
        const snowBox = document.getElementById('snow');
        function spawnSnowflake() {
            if (!snowBox) return;
            const flake = document.createElement('div');
            flake.classList.add('snowflake');
            flake.innerText = "❄";
            flake.style.left = Math.random() * 100 + "vw";
            flake.style.fontSize = (6 + Math.random() * 10) + "px";
            flake.style.animationDuration = (10 + Math.random() * 18) + "s";
            snowBox.appendChild(flake);
            setTimeout(() => flake.remove(), 30000);
        }
        setInterval(spawnSnowflake, 350);

        // Layout modal state + global open helpers
        function layoutState() {
            return {
                showTopup: false,
                topupCurrency: 'UAH',
                symbols: { USD: '$', UAH: '\u20b4' },
                minTopup: { USD: 1, UAH: 42 },
                openTopup() {
                    this.showTopup = true;
                },
            };
        }
        window.openTopupModal = () => document.dispatchEvent(new CustomEvent('open-topup'));
        document.addEventListener('click', (e) => {
            const target = e.target.closest('[data-open-modal]');
            if (!target) return;
            const type = target.getAttribute('data-open-modal');
            if (type === 'topup') {
                window.openTopupModal();
            }
        });
    </script>
</body>
</html>
