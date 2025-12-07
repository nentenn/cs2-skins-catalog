import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const readAdventState = () => {
    try {
        const raw = localStorage.getItem('adventBonus');
        if (!raw) return null;
        const parsed = JSON.parse(raw);
        if (parsed && parsed.expiresAt && Date.now() > parsed.expiresAt) {
            localStorage.removeItem('adventBonus');
            return null;
        }
        return parsed;
    } catch (e) {
        console.warn('Advent bonus parse failed', e);
        return null;
    }
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('uk-UA', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }).format(value);
};

const getCouponState = () => {
    if (typeof window === 'undefined') return null;
    const coupon = window.__adventCoupon || null;
    if (!coupon) return null;
    if (coupon.expires_at) {
        const expires = new Date(coupon.expires_at).getTime();
        if (Date.now() > expires) {
            return null;
        }
    }
    return coupon;
};

const applyAdventDiscount = () => {
    const stattrakState = readAdventState();
    const couponState = getCouponState();

    document.querySelectorAll('[data-advent-price]').forEach((el) => {
        const basePrice = parseFloat(el.dataset.price);
        if (Number.isNaN(basePrice)) {
            return;
        }

        const isStatTrak = el.dataset.stattrak === '1';
        let percent = null;
        let label = '';

        if (
            isStatTrak &&
            stattrakState &&
            stattrakState.key === 'stattrak' &&
            stattrakState.discountPercent
        ) {
            percent = Math.min(Math.max(Number(stattrakState.discountPercent), 0), 100);
            label = `Advent знижка -${percent}%`;
        } else if (couponState && couponState.type === 'coupon' && couponState.percent) {
            percent = Math.min(Math.max(Number(couponState.percent), 0), 100);
            label = `Купон -${percent}%`;
        }

        const note = el.parentElement ? el.parentElement.querySelector('[data-advent-note]') : null;

        const originalEl = el.parentElement ? el.parentElement.querySelector('[data-advent-original]') : null;

        if (percent) {
            const discounted = Math.max(basePrice * (1 - percent / 100), 0);
            const formattedOriginal = formatCurrency(basePrice);
            const formattedDiscounted = formatCurrency(discounted);
            if (originalEl) {
                originalEl.textContent = `${formattedOriginal} UAH`;
                originalEl.classList.remove('hidden');
            } else {
                el.innerHTML = `<span class="line-through text-slate-400 mr-2">${formattedOriginal} UAH</span><span>${formattedDiscounted} UAH</span>`;
            }
            el.textContent = `${formattedDiscounted} UAH`;
            if (note) {
                note.textContent = label;
                note.classList.remove('hidden');
            }
        } else {
            if (originalEl) {
                originalEl.classList.add('hidden');
                originalEl.textContent = '';
            }
            el.textContent = `${formatCurrency(basePrice)} UAH`;
            if (note) {
                note.textContent = '';
                note.classList.add('hidden');
            }
        }
    });
};

const initSnowfall = () => {
    const container = document.querySelector('.snowfall');
    if (!container) return;

    const flakes = container.querySelectorAll('span');
    if (!flakes.length) return;

    flakes.forEach((flake) => {
        const size = 6 + Math.random() * 10; // 6–16px
        const duration = 10 + Math.random() * 10; // 10–20s
        const delay = -Math.random() * duration;
        const drift = -30 + Math.random() * 60; // -30..30px
        const driftDuration = 4 + Math.random() * 6; // 4–10s

        flake.style.setProperty('--size', `${size}px`);
        flake.style.setProperty('--dur', `${duration}s`);
        flake.style.setProperty('--delay', `${delay}s`);
        flake.style.setProperty('--drift', `${drift}px`);
        flake.style.setProperty('--driftDur', `${driftDuration}s`);
        flake.style.left = `${Math.random() * 100}%`;
    });
};

document.addEventListener('DOMContentLoaded', () => {
    applyAdventDiscount();
    initSnowfall();
});
window.applyAdventDiscount = applyAdventDiscount;
window.addEventListener('storage', (event) => {
    if (event.key === 'adventBonus') {
        applyAdventDiscount();
    }
});

let snowResizeTimer = null;
window.addEventListener('resize', () => {
    clearTimeout(snowResizeTimer);
    snowResizeTimer = setTimeout(initSnowfall, 350);
});

window.initSnowfall = initSnowfall;
