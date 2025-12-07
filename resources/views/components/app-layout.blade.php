@php
    $adventCoupon = session('advent_coupon');
    if ($adventCoupon && isset($adventCoupon['expires_at'])) {
        $expires = \Illuminate\Support\Carbon::parse($adventCoupon['expires_at']);
        if (now()->greaterThan($expires)) {
            session()->forget('advent_coupon');
            $adventCoupon = null;
        }
    }
@endphp

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'CS2 Skins Store' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <script>
        window.__adventCoupon = @json($adventCoupon);
    </script>

@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen text-slate-50 relative overflow-x-hidden">

    {{-- Background accents --}}
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -top-24 -left-24 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>
        <div class="absolute top-10 right-10 h-64 w-64 rounded-full bg-indigo-500/15 blur-3xl"></div>
        <div class="absolute bottom-0 left-1/3 h-60 w-96 rounded-full bg-amber-400/10 blur-3xl"></div>
    </div>
    <div class="winter-ridge winter-ridge--left" aria-hidden="true"></div>
    <div class="winter-ridge winter-ridge--right" aria-hidden="true"></div>
    <div class="side-glow" aria-hidden="true"></div>
    <div class="winter-aurora" aria-hidden="true"></div>
    <div class="winter-deco winter-deco--left" aria-hidden="true">
        <div class="winter-bubble">☃️ <span class="tag">Снігова казка</span></div>
        <div class="winter-bubble">❄️ <span class="tag">Легкий сніг</span></div>
        <div class="winter-bubble">🧤 <span class="tag">Теплі рукавиці</span></div>
    </div>
    <div class="winter-deco winter-deco--right" aria-hidden="true">
        <div class="winter-bubble">🎁 <span class="tag">Подарунки</span></div>
        <div class="winter-bubble">🧊 <span class="tag">Льодовий настрій</span></div>
        <div class="winter-bubble">⛄ <span class="tag">Зимовий вайб</span></div>
    </div>
    <div class="winter-column winter-column--left" aria-hidden="true">
        <span class="winter-flake">❄️</span>
        <span class="winter-flake small">✨</span>
        <span class="winter-flake tiny">❅</span>
        <span class="winter-flake">⛄</span>
        <span class="winter-flake small">🌟</span>
    </div>
    <div class="winter-column winter-column--right" aria-hidden="true">
        <span class="winter-flake small">❅</span>
        <span class="winter-flake">🎄</span>
        <span class="winter-flake tiny">✨</span>
        <span class="winter-flake">❄️</span>
        <span class="winter-flake small">❅</span>
    </div>
    <a href="{{ route('pages.advent') }}#gift-panel" class="winter-sticker winter-sticker--left" aria-label="Зимовий подарунок">
        <span>🎁</span>
        <span>Забрати бонус</span>
        <span class="winter-sticker__cta">GO</span>
    </a>
    <a href="{{ route('favorites.index') }}" class="winter-sticker winter-sticker--right" aria-label="Зимове вибране">
        <span>⛄</span>
        <span>Збережи теплі скіни</span>
        <span class="winter-sticker__cta">♥</span>
    </a>
    <div class="snowfall" aria-hidden="true">
        @for($i = 0; $i < 150; $i++)
            <span></span>
        @endfor
    </div>
    <canvas id="snow-canvas" class="pointer-events-none fixed inset-0 z-[99990]"></canvas>

    <div class="relative z-10">

    {{-- NAVBAR --}}
    @include('layouts.navigation', ['adventCoupon' => $adventCoupon])

    {{-- HEADER --}}
    @if (isset($header))
        <header class="max-w-7xl mx-auto px-4 py-4">
            {{ $header }}
        </header>
    @endif

    {{-- CONTENT --}}
    <main class="py-6 pt-28 max-w-7xl mx-auto px-4">
        {{ $slot }}
    </main>

    {{-- FOOTER --}}
@include('layouts.footer')

    </div>

    {{-- JS fallback снігу через canvas, якщо CSS-анімація непомітна --}}
    <script>
        (() => {
            const canvas = document.getElementById('snow-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            let w = window.innerWidth;
            let h = window.innerHeight;
            canvas.width = w;
            canvas.height = h;

            const flakes = Array.from({ length: 180 }).map(() => ({
                x: Math.random() * w,
                y: Math.random() * h,
                r: 2 + Math.random() * 3.5,
                s: 0.5 + Math.random() * 1.5,
                drift: -0.5 + Math.random(),
            }));

            const resize = () => {
                w = window.innerWidth;
                h = window.innerHeight;
                canvas.width = w;
                canvas.height = h;
            };
            window.addEventListener('resize', resize);

            const tick = () => {
                ctx.clearRect(0, 0, w, h);
                ctx.fillStyle = 'rgba(255,255,255,0.9)';
                flakes.forEach(f => {
                    ctx.beginPath();
                    ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
                    ctx.fill();
                    f.y += f.s;
                    f.x += f.drift;
                    if (f.y > h) f.y = -10;
                    if (f.x > w) f.x = 0;
                    if (f.x < 0) f.x = w;
                });
                requestAnimationFrame(tick);
            };
            tick();
        })();
    </script>
</body>
</html>
