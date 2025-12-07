<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 lg:px-6 py-12 space-y-6 text-slate-100">
        <h1 class="text-3xl md:text-4xl font-black">Інвентар</h1>
        <div class="rounded-2xl border border-white/10 bg-[#0f1119]/80 backdrop-blur-xl p-6 md:p-8 shadow-2xl shadow-black/40 space-y-5">
            <div class="flex items-start gap-4">
                <div class="h-12 w-12 rounded-xl bg-amber-400/15 border border-amber-300/30 flex items-center justify-center text-amber-200 text-2xl">🎒</div>
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs font-semibold uppercase tracking-wide text-amber-100">Скоро</div>
                    <p class="text-slate-200 leading-relaxed">Тут з’являться ваші скіни після підключення інвентарю Steam. Зараз це заглушка, але ми вже готуємо синхронізацію.</p>
                    <ul class="text-sm text-slate-300 space-y-1 list-disc list-inside">
                        <li>Автопідтяжка списку предметів та цін</li>
                        <li>Швидке відправлення у кошик або продаж</li>
                        <li>Історія операцій та фільтри за рідкістю</li>
                    </ul>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('user.profile') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-amber-400 text-black font-semibold hover:bg-amber-300 transition">Назад у кабінет</a>
                <a href="{{ route('shop.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-white/10 bg-white/5 text-slate-100 font-semibold hover:border-amber-200 hover:text-amber-200 transition">До магазину</a>
            </div>
        </div>
    </div>
</x-app-layout>
