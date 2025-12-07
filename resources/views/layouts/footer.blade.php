<footer class="mt-16 bg-[#0f1216] border-t border-slate-800/60 footer-wrap w-full text-slate-200">
    <div class="w-full px-6 lg:px-10 py-12 space-y-8">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 w-full">

            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-400 grid place-content-center text-black font-black text-lg shadow-lg">
                        PS
                    </div>
                    <div>
                        <p class="text-lg font-bold">PixelSkins</p>
                        <p class="text-sm text-slate-300">Надійний сервіс для продажу скінів Steam із швидкими виплатами</p>
                    </div>
                </div>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Каталог, вибране, кошик та швидке оформлення — усе в одному місці. Знайди свій скіл зі зручними переходами.
                </p>
            </div>

            <div class="space-y-3">
                <p class="text-sm uppercase tracking-[0.22em] text-slate-400">Маркет</p>
                <div class="space-y-2">
                    <a class="block hover:text-emerald-300" href="{{ route('shop.index') }}">Каталог скінів</a>
                    <a class="block hover:text-emerald-300" href="{{ route('favorites.index') }}">Вибране</a>
                    <a class="block hover:text-emerald-300" href="{{ route('cart.index') }}">Кошик</a>
                    @auth
                        <a class="block hover:text-emerald-300" href="{{ route('user.profile') }}">Профіль</a>
                    @else
                        <a class="block hover:text-emerald-300" href="{{ route('login') }}">Увійти</a>
                    @endauth
                </div>
            </div>

            <div class="space-y-3">
                <p class="text-sm uppercase tracking-[0.22em] text-slate-400">Допомога</p>
                <div class="space-y-2">
                    <a class="block hover:text-emerald-300" href="{{ route('pages.faq') }}">FAQ</a>
                    <a class="block hover:text-emerald-300" href="{{ route('pages.how') }}">Як продати всі речі в Steam</a>
                    <a class="block hover:text-emerald-300" href="{{ route('pages.guarantees') }}">Як це працює</a>
                    <a class="block hover:text-emerald-300" href="{{ route('pages.guarantees') }}">Гарантії</a>
                    <a class="block hover:text-emerald-300" href="{{ route('pages.contacts') }}">Контакти</a>
                </div>
            </div>

            <div class="space-y-3">
                <p class="text-sm uppercase tracking-[0.22em] text-slate-400">Корисне</p>
                <div class="space-y-2">
                    <a class="block hover:text-emerald-300" href="{{ route('pages.blog') }}">Блог</a>
                    <a class="block hover:text-emerald-300" href="{{ route('pages.reviews') }}">Відгуки</a>
                    <a class="block hover:text-emerald-300" href="{{ route('pages.privacy') }}">Політика конфіденційності</a>
                    <a class="block hover:text-emerald-300" href="{{ route('pages.terms') }}">Умови користування</a>
                </div>
            </div>

        </div>

        <div class="flex flex-wrap items-center justify-between text-slate-300 text-sm gap-3 w-full max-w-7xl mx-auto">
            <div class="flex items-center gap-2">
                <span class="h-8 w-8 rounded-full bg-emerald-500 grid place-content-center text-black font-bold">₴</span>
                <span>UAH</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="h-8 w-8 rounded-full bg-slate-700 grid place-content-center text-white text-xs font-bold">UA</span>
                <span>Українська</span>
            </div>
        </div>

        <div class="border-t border-slate-800/70 pt-6 text-slate-400 text-xs leading-relaxed space-y-2 w-full max-w-7xl mx-auto">
            <p>© {{ date('Y') }} PixelSkins. Всі права захищені. Steam є торговою маркою Valve Corp.</p>
            <p>Сервіс не афілійований із Valve або Steam. Усі згадані торгові марки належать їхнім власникам.</p>
        </div>

    </div>
</footer>



