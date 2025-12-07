@php
    $bonuses = [
        [
            'key' => 'cashback',
            'title' => 'Бонуси за поповнення',
            'accent' => '+15%',
            'description' => 'Кешбек повертається на баланс після поповнення і доступний для наступних покупок.',
        ],
        [
            'key' => 'stattrak',
            'title' => 'Знижки на StatTrak',
            'accent' => 'до -20%',
            'description' => 'Будь-який StatTrak предмет дешевший. Знижка обирається рулеткою і діє добу.',
        ],
        [
            'key' => 'gift',
            'title' => 'Подарунки за відгук',
            'accent' => 'скриня ❄️',
            'description' => 'Поділись враженнями — отримаєш зимову скриню з випадковим бонусом.',
        ],
    ];
@endphp

<x-app-layout>
    <div class="space-y-10">
        <section class="hero-ny p-6 md:p-10">
            <div class="flex flex-col lg:flex-row gap-8 items-stretch">
                <div class="flex-1 space-y-5">
                    <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-xs uppercase tracking-[0.35em] text-amber-200">
                        <span>1–31 ГРУДНЯ</span>
                        <span>Advent PixelSkins</span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black leading-tight text-white">
                        Зимовий Advent з бонусами
                    </h1>
                    <p class="text-slate-200 text-lg max-w-2xl">
                        Щодня відкриваємо новий подарунок: кешбек на поповнення, безкоштовне зберігання у вибраному та знижки на StatTrak позиції. Усе прозоро — тисни на рулетку й дізнавайся, що отримаєш сьогодні.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @foreach($bonuses as $item)
                            <div class="hero-ny__stat">
                                <p class="text-xs uppercase tracking-wide text-slate-400">{{ $item['title'] }}</p>
                                <p class="text-xl font-semibold text-amber-200">{{ $item['accent'] }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex gap-3 flex-wrap">
                        <a href="#advent-roulette" class="btn-hero-primary">Запустити рулетку</a>
                        <a href="{{ route('shop.index') }}" class="btn-hero-ghost">Повернутись у магазин</a>
                    </div>
                </div>
                <div class="hero-ny__promo w-full lg:max-w-sm">
                    <div class="hero-ny__promo-content space-y-4">
                        <div class="flex items-center gap-4">
                            <div class="hero-ny__icon">🎁</div>
                            <div>
                                <p class="text-xs uppercase tracking-[0.4em] text-amber-200">1–31 грудня</p>
                                <p class="text-lg font-semibold text-white">Календар подарунків</p>
                            </div>
                        </div>
                        <ul class="space-y-2 text-sm text-slate-200">
                            @foreach($bonuses as $item)
                                <li class="flex items-center justify-between">
                                    <span>{{ $item['title'] }}</span>
                                    <span class="text-emerald-300 font-semibold">{{ $item['accent'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Спершу обираємо бонус за рулеткою, потім активуємо у профілі. Якщо пропустив день — бонус автоматично зникне перед наступним запуском.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="gift-panel" class="card-neo border border-slate-700/60 p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Подарунок</p>
                    <h2 class="text-2xl font-semibold text-white">Advent скриня</h2>
                    <p class="text-sm text-slate-300 max-w-3xl">
                        Якщо рулетка видала бонус «Подарунки за відгук», відкрий скриню тут. Вона містить випадкову міні-нагороду: додатковий кешбек, free-delivery або новий купон.
                    </p>
                </div>
                <button id="toggleGiftBox" class="btn-hero-primary flex items-center gap-2">
                    <span>🎁</span> Відкрити подарунок
                </button>
            </div>

            <div id="giftBox" class="panel-dark p-5 space-y-4 hidden">
                <div>
                    <p class="text-sm uppercase tracking-[0.25em] text-slate-400">Твій подарунок</p>
                    <p id="giftBoxMessage" class="text-lg font-semibold text-amber-200">
                        Натисни «Відкрити подарунок», щоб побачити свій приз.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button id="redeemGift" class="btn-yellow hidden">Активувати купон</button>
                    <span id="redeemStatus" class="text-sm text-emerald-300 hidden"></span>
                </div>
            </div>
        </section>

        <section id="advent-roulette" class="card-neo border border-slate-700/60 p-6 space-y-6">
            <div class="flex flex-wrap items-end gap-3 justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Інтерактив</p>
                    <h2 class="text-2xl font-semibold">Рулетка бонусів</h2>
                </div>
                <button id="spinBonus" class="btn-yellow px-6 py-3 text-base">Запустити рулетку</button>
            </div>

            <div class="roulette-shell">
                <div class="roulette-track" id="bonusTrack">
                    @foreach($bonuses as $item)
                        <div class="roulette-item" data-bonus-item
                             data-title="{{ $item['title'] }}"
                             data-key="{{ $item['key'] }}"
                             data-accent="{{ $item['accent'] }}"
                             data-description="{{ $item['description'] }}">
                            <p class="text-xs uppercase tracking-wide text-slate-400">{{ $item['title'] }}</p>
                            <p class="text-2xl font-black text-white mt-1">{{ $item['accent'] }}</p>
                            <span class="text-slate-400 text-xs block mt-2">{{ $item['description'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div id="bonusResult" class="bonus-result">
                Натисни «Запустити рулетку», щоб отримати свій сьогоднішній бонус.
            </div>

            <div>
                <p class="text-sm text-slate-400 uppercase tracking-[0.25em] mb-2">Останні спіни</p>
                <ul id="bonusHistory" class="space-y-1 text-sm text-slate-200"></ul>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const items = Array.from(document.querySelectorAll('[data-bonus-item]'));
            const resultEl = document.getElementById('bonusResult');
            const historyEl = document.getElementById('bonusHistory');
            const button = document.getElementById('spinBonus');
            const COOLDOWN_MS = 2 * 60 * 1000;
            const BONUS_DURATION_MS = 24 * 60 * 60 * 1000;
            let spinning = false;
            let cooldownTimer = null;

            const safeParse = (key) => {
                try {
                    const raw = localStorage.getItem(key);
                    return raw ? JSON.parse(raw) : null;
                } catch (e) {
                    console.warn('Advent JSON parse error', e);
                    return null;
                }
            };

            const setCookie = (name, value, expiresAt) => {
                const expires = expiresAt ? new Date(expiresAt) : new Date();
                document.cookie = `${name}=${encodeURIComponent(value)}; expires=${expires.toUTCString()}; path=/`;
            };

            const syncGiftCookie = (state) => {
                if (state && state.key === 'gift') {
                    setCookie('advent_reward', JSON.stringify(state), state.expiresAt);
                } else {
                    setCookie('advent_reward', '', Date.now() - 60000);
                }
            };

            const setBonusState = (state) => {
                localStorage.setItem('adventBonus', JSON.stringify(state));
                localStorage.setItem('adventLastSpin', String(state.lastSpinAt));
                syncGiftCookie(state);
            };

            const getBonusState = () => {
                const state = safeParse('adventBonus');
                if (!state) {
                    return null;
                }
                if (state.expiresAt && Date.now() > state.expiresAt) {
                    localStorage.removeItem('adventBonus');
                    syncGiftCookie(null);
                    return null;
                }
                return state;
            };

            const history = safeParse('adventHistory') || [];

            const renderHistory = () => {
                historyEl.innerHTML = '';
                history.slice(-5).reverse().forEach(entry => {
                    const li = document.createElement('li');
                    li.textContent = `${entry.time} — ${entry.title} (${entry.accent})`;
                    historyEl.appendChild(li);
                });
            };

            const setResultText = (state) => {
                if (!state) {
                    resultEl.textContent = 'Натисни «Запустити рулетку», щоб отримати свій сьогоднішній бонус.';
                    return;
                }
                const expires = state.expiresAt ?
                    new Date(state.expiresAt).toLocaleString('uk-UA', { hour: '2-digit', minute: '2-digit' }) :
                    'без обмежень';
                let text = `<strong>${state.title}</strong> — ${state.description}`;
                if (state.key === 'stattrak' && state.discountPercent) {
                    text += `<br><span class="text-emerald-300">Advent знижка -${state.discountPercent}% активна до ${expires}</span>`;
                }
                resultEl.innerHTML = text;
            };

            const updateCooldownUI = () => {
                const lastSpin = Number(localStorage.getItem('adventLastSpin') || 0);
                const diff = Date.now() - lastSpin;
                if (diff < COOLDOWN_MS) {
                    const left = Math.max(COOLDOWN_MS - diff, 0);
                    button.disabled = true;
                    button.textContent = `Доступно через ${(left / 1000).toFixed(0)} c`;
                    cooldownTimer = requestAnimationFrame(updateCooldownUI);
                } else {
                    button.disabled = false;
                    button.textContent = 'Запустити рулетку';
                    if (cooldownTimer) cancelAnimationFrame(cooldownTimer);
                }
            };

            const initial = getBonusState();
            if (initial) {
                setResultText(initial);
            }
            renderHistory();
            updateCooldownUI();

            button.addEventListener('click', () => {
                if (spinning) return;

                const lastSpin = Number(localStorage.getItem('adventLastSpin') || 0);
                if (Date.now() - lastSpin < COOLDOWN_MS) {
                    updateCooldownUI();
                    return;
                }

                spinning = true;
                let index = 0;
                const totalCycles = items.length * 3 + Math.floor(Math.random() * items.length);

                const finishSpin = (selected) => {
                    const key = selected.dataset.key;
                    const title = selected.dataset.title;
                    const accent = selected.dataset.accent;
                    const descText = selected.dataset.description;
                    const now = Date.now();
                    let discount = null;

                    if (key === 'stattrak') {
                        discount = Math.floor(Math.random() * 16) + 5; // 5-20%
                    }

                    const state = {
                        key,
                        title,
                        accent: key === 'stattrak' && discount ? `-${discount}%` : accent,
                        description: key === 'stattrak' && discount ? `Advent знижка ${discount}% активна добу.` : descText,
                        discountPercent: discount,
                        activatedAt: now,
                        expiresAt: now + BONUS_DURATION_MS,
                        lastSpinAt: now,
                    };

                    setBonusState(state);
                    setResultText(state);
                    history.push({
                        title,
                        accent: state.accent,
                        time: new Date(now).toLocaleTimeString('uk-UA', { hour: '2-digit', minute: '2-digit' })
                    });
                    localStorage.setItem('adventHistory', JSON.stringify(history.slice(-20)));
                    renderHistory();

                    spinning = false;
                    updateCooldownUI();
                };

                const highlight = () => {
                    items.forEach(item => item.classList.remove('active'));
                    items[index % items.length].classList.add('active');
                    index++;
                    if (index <= totalCycles) {
                        const delay = Math.min(200, 80 + (index / totalCycles) * 120);
                        setTimeout(highlight, delay);
                    } else {
                        const selected = items[(index - 1) % items.length];
                        finishSpin(selected);
                    }
                };

                highlight();
            });

            const toggleGiftBtn = document.getElementById('toggleGiftBox');
            const giftBox = document.getElementById('giftBox');
            const giftMessage = document.getElementById('giftBoxMessage');
            const redeemBtn = document.getElementById('redeemGift');
            const redeemStatus = document.getElementById('redeemStatus');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const redeemUrl = "{{ route('advent.redeem') }}";
            const parseCookieReward = () => {
                const raw = document.cookie.split(';').map(c => c.trim()).find(c => c.startsWith('advent_reward='));
                if (!raw) return null;
                const value = decodeURIComponent(raw.split('=')[1] || '');
                try { return JSON.parse(value); } catch (e) { return null; }
            };

            let currentGiftReward = parseCookieReward();

            const renderGiftState = () => {
                if (!toggleGiftBtn || !giftMessage) return;
                if (!currentGiftReward) {
                    toggleGiftBtn.innerHTML = '<span>🔒</span> Скриня закрита';
                    toggleGiftBtn.classList.add('opacity-60', 'cursor-not-allowed');
                    toggleGiftBtn.disabled = true;
                    giftBox.classList.add('hidden');
                    giftMessage.textContent = 'Скриню можна відкрити лише коли рулетка видає бонус «Подарунки за відгук».';
                    return;
                }
                toggleGiftBtn.disabled = false;
                toggleGiftBtn.classList.remove('opacity-60', 'cursor-not-allowed');
                toggleGiftBtn.innerHTML = '<span>🎁</span> Відкрити подарунок';
                giftMessage.textContent = `${currentGiftReward.title}: ${currentGiftReward.description || currentGiftReward.message || ''}`;
                if (currentGiftReward.action && currentGiftReward.action.type === 'coupon') {
                    redeemBtn.classList.remove('hidden');
                    redeemBtn.disabled = false;
                    redeemBtn.textContent = 'Активувати купон';
                    redeemStatus.classList.add('hidden');
                } else {
                    if (redeemBtn) redeemBtn.classList.add('hidden');
                    redeemStatus.classList.add('hidden');
                }
            };

            if (toggleGiftBtn && giftBox && giftMessage) {
                toggleGiftBtn.addEventListener('click', () => {
                    if (!currentGiftReward) return;
                    giftBox.classList.toggle('hidden');
                });
            }

            if (redeemBtn) {
                redeemBtn.addEventListener('click', () => {
                    if (!currentGiftReward || !currentGiftReward.action) {
                        return;
                    }
                    redeemBtn.disabled = true;
                    redeemBtn.textContent = 'Активуємо...';
                    redeemStatus.classList.add('hidden');

                    fetch(redeemUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(currentGiftReward.action),
                    })
                    .then(res => res.json())
                    .then(data => {
                        redeemStatus.textContent = data.message || 'Купон активовано!';
                        redeemStatus.classList.remove('hidden');
                        giftBox.classList.add('hidden');
                        toggleGiftBtn.innerHTML = '<span>🎁</span> Відкрити подарунок';
                        currentGiftReward = null;
                        document.cookie = `advent_reward=; expires=${new Date(0).toUTCString()}; path=/`;
                        redeemBtn.classList.add('hidden');
                        if (data.coupon) {
                            window.__adventCoupon = data.coupon;
                            if (window.applyAdventDiscount) {
                                window.applyAdventDiscount();
                            }
                        }
                        renderGiftState();
                    })
                    .catch(() => {
                        redeemStatus.textContent = 'Не вийшло активувати. Спробуй ще раз пізніше.';
                        redeemStatus.classList.remove('hidden');
                    })
                    .finally(() => {
                        redeemBtn.disabled = false;
                        redeemBtn.textContent = 'Активувати купон';
                    });
                });
            }

            renderGiftState();
        });
    </script>
</x-app-layout>
