<x-app-layout>
    <div
        x-data="{
            activeTab: 'transactions',
            showTopup: false,
            showWithdraw: false
        }"
        @open-topup.window="showTopup = true; showWithdraw = false"
        @open-withdraw.window="showWithdraw = true; showTopup = false"
        x-cloak
        class="max-w-6xl mx-auto px-4 lg:px-6 pt-6 pb-14 space-y-8"
    >

        {{-- Breadcrumbs --}}
        <div class="flex items-center gap-2 text-sm text-slate-400">
            <a href="{{ route('shop.index') }}" class="hover:text-amber-200 transition">Головна</a>
            <span class="text-slate-600">/</span>
            <span class="text-slate-200">Особистий кабінет</span>
        </div>

        {{-- Page title --}}
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-3xl md:text-4xl font-black text-slate-100 tracking-tight">Особистий кабінет</h1>
            <span class="px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs uppercase tracking-wide text-amber-200">
                Зимовий режим
            </span>
        </div>

        {{-- Profile header --}}
        <div id="balance" class="bg-gradient-to-r from-[#0b1225] via-[#0f1c35] to-[#0b1225] border border-white/5 rounded-2xl p-6 lg:p-7 shadow-2xl shadow-black/40">
            <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
                <div class="flex items-start gap-4">
                    <div class="space-y-2">
                        <div class="h-16 w-16 lg:h-20 lg:w-20 rounded-full bg-white/10 border border-white/15 flex items-center justify-center text-2xl font-bold text-amber-200 overflow-hidden">
                            @if($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="Avatar" class="h-full w-full object-cover">
                            @else
                                {{ mb_strtoupper(mb_substr($user->name ?? 'U', 0, 1, 'UTF-8'), 'UTF-8') }}
                            @endif
                        </div>
                        <form action="{{ route('user.avatar') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <label class="cursor-pointer inline-flex items-center gap-2 bg-white/10 border border-white/20 text-[11px] text-amber-100 px-3 py-1 rounded-lg hover:border-amber-200 hover:text-white transition">
                                <input type="file" name="avatar" class="hidden" accept="image/*" onchange="this.form.submit()">
                                Змінити фото
                            </label>
                        </form>
                    </div>
                    <div class="pt-1">
                        <div class="text-lg font-semibold text-slate-100">{{ $user->name }}</div>
                        <div class="text-sm text-slate-400">ID: #{{ $user->id }}</div>
                        <div class="mt-1 flex items-center gap-2 text-xs text-amber-200">
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-amber-300/10 border border-amber-200/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-12.75a.75.75 0 00-1.5 0v4.19l-2.22 2.22a.75.75 0 101.06 1.06l2.66-2.66a.75.75 0 00.22-.53V5.25z"/>
                                </svg>
                                Зима активна
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white/5 border border-white/10 rounded-xl p-4 space-y-3">
                        <label class="text-sm text-slate-300 block">Trade URL</label>
                        <div class="flex items-center gap-3">
                            <input type="text" value="https://steamcommunity.com/tradeoffer/new/partner/..." class="w-full bg-black/30 border border-white/10 rounded-lg px-3 py-2 text-sm text-slate-100 placeholder:text-slate-600 focus:outline-none focus:border-amber-200">
                            <button class="px-3 py-2 rounded-lg bg-amber-400 text-black text-sm font-semibold hover:bg-amber-300 transition">Зберегти</button>
                        </div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-xl p-4 space-y-3">
                        <label class="text-sm text-slate-300 block">Email</label>
                        @if($user->email)
                            <div class="flex items-center gap-2 text-sm text-emerald-300">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500/10 border border-emerald-300/30">✓</span>
                                {{ $user->email }}
                            </div>
                        @else
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2 text-sm text-rose-200">
                                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-rose-500/10 border border-rose-300/30">!</span>
                                    Додайте email для безпеки та сповіщень
                                </div>
                                <button class="text-xs font-semibold text-amber-200 hover:text-white transition">Додати</button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-2 text-sm font-semibold">
            @php
                $tabs = [
                    ['label' => 'Транзакції', 'icon' => 'banknotes', 'key' => 'transactions'],
                    ['label' => 'Інвентар', 'icon' => 'archive-box', 'key' => 'inventory'],
                    ['label' => 'Безпека', 'icon' => 'shield-check', 'key' => 'security'],
                    ['label' => 'Реферали', 'icon' => 'users', 'key' => 'referral'],
                    ['label' => 'API', 'icon' => 'code-bracket', 'key' => 'api'],
                ];
                $icons = [
                    'banknotes' => '<path d="M2.25 6.75h15.5v6.5H2.25z" stroke-linecap="round" stroke-linejoin="round"></path><path d="M4 14.75h12.5c.69 0 1.25-.56 1.25-1.25V6.5c0-.69-.56-1.25-1.25-1.25H4c-.69 0-1.25.56-1.25 1.25v7c0 .69.56 1.25 1.25 1.25z" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.5 10a1.75 1.75 0 103.5 0 1.75 1.75 0 00-3.5 0z" stroke-linecap="round" stroke-linejoin="round"></path>',
                    'archive-box' => '<path d="M3.75 4.5h12.5v3.25H3.75z" stroke-linecap="round" stroke-linejoin="round"></path><path d="M6.5 4.5V3.25h7v1.25" stroke-linecap="round" stroke-linejoin="round"></path><path d="M4 7.75h12l-.7 8.05a1.25 1.25 0 01-1.24 1.12H5.94a1.25 1.25 0 01-1.24-1.12L4 7.75z" stroke-linecap="round" stroke-linejoin="round"></path><path d="M8.5 10.75h3" stroke-linecap="round" stroke-linejoin="round"></path>',
                    'shield-check' => '<path d="M10 2.75l7 3v4.5c0 4.42-3 7.81-7 8.75-4-0.94-7-4.33-7-8.75v-4.5l7-3z" stroke-linecap="round" stroke-linejoin="round"></path><path d="M7.75 10.75l1.5 1.5 3-3" stroke-linecap="round" stroke-linejoin="round"></path>',
                    'users' => '<path d="M15.25 14.25v-.5a2.75 2.75 0 00-2.75-2.75H7.5A2.75 2.75 0 004.75 13.75v.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12.75 7.75a2.75 2.75 0 11-5.5 0 2.75 2.75 0 015.5 0z" stroke-linecap="round" stroke-linejoin="round"></path><path d="M16.25 14.25v-.5a2.75 2.75 0 00-1.5-2.45" stroke-linecap="round" stroke-linejoin="round"></path><path d="M14.5 7.25a2.5 2.5 0 01-1-4.8" stroke-linecap="round" stroke-linejoin="round"></path>',
                    'code-bracket' => '<path d="M8 5.75L4.75 10 8 14.25" stroke-linecap="round" stroke-linejoin="round"></path><path d="M12 5.75L15.25 10 12 14.25" stroke-linecap="round" stroke-linejoin="round"></path>',
                ];
            @endphp
            @foreach($tabs as $tab)
                <button
                    type="button"
                    @click="activeTab = '{{ $tab['key'] }}'"
                    :class="activeTab === '{{ $tab['key'] }}' ? 'border-amber-200/40 bg-white/10 text-amber-100' : 'border-white/5 bg-white/5 text-slate-200 hover:bg-white/10 hover:border-amber-200/30'"
                    class="flex items-center justify-center gap-2 px-3 py-3 rounded-xl border transition font-semibold"
                >
                    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.3" xmlns="http://www.w3.org/2000/svg">
                        {!! $icons[$tab['icon']] !!}
                    </svg>
                    <span>{{ $tab['label'] }}</span>
                </button>
            @endforeach
        </div>

        {{-- Transactions --}}
        <div x-show="activeTab === 'transactions'" id="transactions" class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden shadow-lg shadow-black/30">
            <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
                <div class="text-lg font-bold text-slate-100 tracking-wide">Транзакції</div>
                <div class="flex items-center gap-3 text-sm">
                    <input type="text" placeholder="ID транзакції" class="bg-black/30 border border-white/10 rounded-lg px-3 py-2 text-slate-100 placeholder:text-slate-600 focus:outline-none focus:border-amber-200">
                    <input type="text" placeholder="Назва скіна" class="bg-black/30 border border-white/10 rounded-lg px-3 py-2 text-slate-100 placeholder:text-slate-600 focus:outline-none focus:border-amber-200">
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-300">
                    <thead class="uppercase text-xs tracking-wide bg-white/5 text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Тип / дата</th>
                            <th class="px-5 py-3">ID</th>
                            <th class="px-5 py-3">Статус</th>
                            <th class="px-5 py-3">Скіна</th>
                            <th class="px-5 py-3">Сума</th>
                            <th class="px-5 py-3">Платіж. система</th>
                            <th class="px-5 py-3">Куди</th>
                            <th class="px-5 py-3">Баланс</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-5 py-4 text-slate-500" colspan="8">Поки що транзакцій немає.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Inventory --}}
        <div x-show="activeTab === 'inventory'" id="inventory" class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden shadow-lg shadow-black/30">
            <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
                <div>
                    <div class="text-lg font-bold text-slate-100 tracking-wide">ІНВЕНТАР</div>
                    <div class="text-sm text-slate-400 mt-1">Доступно для виводу: 0 скіна на суму 0.00 ₴ (0.00 $)</div>
                </div>
                <button class="px-4 py-2 rounded-lg bg-amber-400 text-black font-semibold hover:bg-amber-300 transition">
                    Забрати всі скіни
                </button>
            </div>
            <div class="px-5 py-4 bg-black/30 text-sm text-slate-200 border-b border-white/5">
                Вивід доступний після розблокування. Створіть трейд протягом 36 годин після розблокування, інакше суми повернуться на баланс.
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm text-slate-300">
                    <thead class="uppercase text-xs tracking-wide bg-white/5 text-slate-400">
                        <tr>
                            <th class="px-5 py-3">Назва скіна</th>
                            <th class="px-5 py-3">ID</th>
                            <th class="px-5 py-3">Гра</th>
                            <th class="px-5 py-3">Float</th>
                            <th class="px-5 py-3">Ціна</th>
                            <th class="px-5 py-3">Буде доступно</th>
                            <th class="px-5 py-3">Статус</th>
                            <th class="px-5 py-3">Дія</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-5 py-4 text-slate-500" colspan="8">Тут з’являться ваші скіни, коли інвентар буде підключено.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Security --}}
        <div x-show="activeTab === 'security'" id="security" class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden shadow-lg shadow-black/30">
            <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
                <div class="text-lg font-bold text-slate-100 tracking-wide">Безпека</div>
            </div>
            <div class="px-5 py-4 space-y-4">
                <div class="flex items-center gap-2 text-sm">
                    <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-amber-500/10 border border-amber-300/30 text-amber-200">!</span>
                    <span class="text-slate-200">KYC не пройдено — <a href="#" class="text-amber-300 hover:text-amber-200 underline">пройти KYC</a></span>
                </div>
                <div class="text-sm text-slate-300 bg-rose-500/10 border border-rose-500/30 rounded-lg p-3">
                    KYC — це підтвердження особи, що дає додаткову безпеку. Після верифікації підвищується комфорт і захист під час використання сервісу.
                </div>
                <div class="grid md:grid-cols-2 gap-4 text-sm text-slate-300">
                    <div>
                        <div class="text-slate-400 uppercase text-xs mb-1">Активні сесії:</div>
                        <div class="bg-white/5 border border-white/10 rounded-lg p-3">—</div>
                    </div>
                    <div>
                        <div class="text-slate-400 uppercase text-xs mb-1">Останні авторизації:</div>
                        <div class="bg-white/5 border border-white/10 rounded-lg p-3">—</div>
                    </div>
                </div>
                <button class="text-sm text-amber-200 hover:text-white transition">Вийти з усіх пристроїв окрім цього</button>
            </div>
        </div>

        {{-- Referral --}}
        <div x-show="activeTab === 'referral'" id="referral" class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden shadow-lg shadow-black/30">
            <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
                <div class="text-lg font-bold text-slate-100 tracking-wide">Реферальна програма</div>
            </div>
            <div class="px-5 py-5 space-y-5">
                <div class="grid sm:grid-cols-3 gap-3">
                    <div class="bg-white/5 border border-white/10 rounded-xl p-3 text-center">
                        <div class="text-2xl font-black text-emerald-300">0 $</div>
                        <div class="text-xs text-slate-400">Всього зароблено</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-xl p-3 text-center">
                        <div class="text-2xl font-black text-amber-300">2%</div>
                        <div class="text-xs text-slate-400">Ваша частка з продажів</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-xl p-3 text-center">
                        <div class="text-2xl font-black text-sky-300">0</div>
                        <div class="text-xs text-slate-400">Запрошених користувачів</div>
                    </div>
                </div>
                <div class="text-sm text-slate-300 leading-relaxed">
                    Запрошуйте друзів і отримуйте 2% від їхніх продажів. Заборонено використовувати реферальні посилання у контекстній рекламі. При порушеннях бонуси можуть бути анульовані.
                </div>
                <div class="space-y-2">
                    <div class="text-xs text-slate-400 uppercase">Ваша реферальна лінка</div>
                    <div class="flex items-center gap-3">
                        <input type="text" readonly value="https://pixel.example/ref?u={{ $user->id }}" class="w-full bg-black/30 border border-white/10 rounded-lg px-3 py-2 text-sm text-slate-100 focus:outline-none">
                        <button class="px-3 py-2 rounded-lg bg-amber-400 text-black text-sm font-semibold hover:bg-amber-300 transition">Скопіювати</button>
                    </div>
                </div>
                <div class="text-sm text-slate-400">
                    Тут буде статистика переходів і запрошених користувачів.
                </div>
            </div>
        </div>

        {{-- API --}}
        <div x-show="activeTab === 'api'" id="api" class="bg-white/5 border border-white/10 rounded-2xl overflow-hidden shadow-lg shadow-black/30">
            <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between">
                <div class="text-lg font-bold text-slate-100 tracking-wide">API</div>
            </div>
            <div class="px-5 py-5 space-y-4 text-sm text-slate-300">
                <div><span class="text-slate-400">Ваш User ID:</span> {{ $user->id }}</div>
                <div class="flex items-center gap-3">
                        <div class="flex-1">
                            <div class="text-xs text-slate-400 uppercase mb-1">Ваш API Key:</div>
                            <input type="text" readonly value="{{ $user->api_key ?? 'Не згенеровано' }}" class="w-full bg-black/30 border border-white/10 rounded-lg px-3 py-2 text-sm text-slate-100 focus:outline-none">
                        </div>
                        <form action="{{ route('user.api.generate') }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-lg bg-amber-400 text-black text-sm font-semibold hover:bg-amber-300 transition">Згенерувати</button>
                        </form>
                    </div>
                <a href="#" class="text-amber-300 hover:text-amber-200 text-sm font-semibold">Перейти до документації</a>
            </div>
        </div>

    </div>

    {{-- Modals --}}
    <template x-teleport="body">
        <div
            x-show="showTopup"
            x-transition.opacity.duration.150ms
            x-transition.scale.origin.center.duration.150ms
            class="fixed inset-0 z-[6000] flex items-center justify-center px-4"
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
                        <input type="number" min="0" step="0.01" placeholder="0.00" class="w-full bg-black/40 border border-white/10 rounded-lg px-3 py-2 text-slate-100 focus:outline-none focus:border-amber-200">
                    </label>
                    <div class="text-xs text-slate-400">Мінімальна сума поповнення: 42 ₴</div>
                    <div class="grid grid-cols-4 gap-2 text-xs">
                        @foreach(['USDT TRC-20','USDT ERC-20','USDT BSC','USDT TON','Bitcoin','Ethereum','Litecoin','USDC','SOLANA','CARTS'] as $method)
                            <button class="px-2 py-2 rounded-lg bg-white/5 border border-white/10 hover:border-amber-200/40 text-slate-100 transition">{{ $method }}</button>
                        @endforeach
                    </div>
                    <label class="block space-y-2">
                        <span class="text-slate-400 text-xs uppercase">Email для квитанції</span>
                        <input type="email" placeholder="you@example.com" class="w-full bg-black/40 border border-white/10 rounded-lg px-3 py-2 text-slate-100 focus:outline-none focus:border-amber-200">
                    </label>
                    <button class="w-full mt-2 px-4 py-3 rounded-lg bg-amber-400 text-black font-semibold hover:bg-amber-300 transition">Оплатити</button>
                </div>
            </div>
        </div>

        <div
            x-show="showWithdraw"
            x-transition.opacity.duration.150ms
            x-transition.scale.origin.center.duration.150ms
            class="fixed inset-0 z-[6000] flex items-center justify-center px-4"
            style="background: rgba(0,0,0,0.65);"
            @click.self="showWithdraw = false"
        >
            <div class="w-full max-w-lg bg-slate-900/95 border border-white/10 rounded-2xl shadow-2xl shadow-black/50 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div class="text-lg font-bold text-slate-100">Вивід з балансу</div>
                    <button class="text-slate-400 hover:text-white" @click="showWithdraw=false">✕</button>
                </div>
                <div class="space-y-3 text-sm text-slate-200">
                    <label class="block space-y-2">
                        <span class="text-slate-400 text-xs uppercase">Сума виводу</span>
                        <input type="number" min="0" step="0.01" placeholder="0.00" class="w-full bg-black/40 border border-white/10 rounded-lg px-3 py-2 text-slate-100 focus:outline-none focus:border-amber-200">
                    </label>
                    <div class="text-xs text-slate-400">Доступний баланс: 0.00 ₴</div>
                    <div class="grid grid-cols-4 gap-2 text-xs">
                        @foreach(['USDT TRC-20','USDT ERC-20','USDT BSC','USDT TON','Bitcoin','Ethereum','Litecoin','USDC','SOLANA','CARTS'] as $method)
                            <button class="px-2 py-2 rounded-lg bg-white/5 border border-white/10 hover:border-amber-200/40 text-slate-100 transition">{{ $method }}</button>
                        @endforeach
                    </div>
                    <label class="block space-y-2">
                        <span class="text-slate-400 text-xs uppercase">Реквізити для виплати</span>
                        <input type="text" placeholder="Гаманець / карта / email" class="w-full bg-black/40 border border-white/10 rounded-lg px-3 py-2 text-slate-100 focus:outline-none focus:border-amber-200">
                    </label>
                    <button class="w-full mt-2 px-4 py-3 rounded-lg bg-amber-400 text-black font-semibold hover:bg-amber-300 transition">Отримати виплату</button>
                </div>
            </div>
        </div>
    </template>
</x-app-layout>
