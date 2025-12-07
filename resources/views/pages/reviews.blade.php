<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-10 space-y-6">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-amber-300">Відгуки</h1>
                <p class="text-slate-300">Що кажуть користувачі про PixelSkins.</p>
            </div>
            <a href="#leave-review" class="btn-dark-outline">Залишити відгук</a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-600/20 border border-emerald-500 text-emerald-200 rounded-xl px-4 py-3">
                {{ session('success') }}
            </div>
        @endif
        @if(session('gift_awarded'))
            <div class="bg-amber-500/15 border border-amber-400 text-amber-200 rounded-xl px-4 py-3">
                {{ session('gift_awarded') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-600/20 border border-red-500 text-red-200 rounded-xl px-4 py-3 space-y-1">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($reviews as $rev)
                <div class="card-neo border border-slate-700/60 p-5 space-y-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <p class="font-semibold text-white">{{ $rev['name'] }}</p>
                        @if(!empty($rev['email']))
                            <a href="mailto:{{ $rev['email'] }}" class="text-xs text-amber-300 hover:text-amber-200 underline decoration-dotted">
                                {{ $rev['email'] }}
                            </a>
                        @endif
                    </div>
                    <p class="text-slate-200 text-sm leading-relaxed">{{ $rev['message'] }}</p>
                    @if(!empty($rev['created_at']))
                        <p class="text-xs text-slate-400">{{ \Illuminate\Support\Carbon::parse($rev['created_at'])->format('d.m.Y H:i') }}</p>
                    @endif
                </div>
            @empty
                <p class="text-slate-400">Поки немає відгуків. Будь першим!</p>
            @endforelse
        </div>

        <div id="leave-review" class="card-neo border border-slate-700/60 p-6 space-y-4">
            <h2 class="text-xl font-bold text-white">Залишити відгук</h2>
            <form action="{{ route('pages.reviews') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <input type="text" class="input-dark" placeholder="Імʼя" name="name" value="{{ old('name') }}" required>
                    <input type="email" class="input-dark" placeholder="Email (необовʼязково)" name="email" value="{{ old('email') }}">
                </div>
                <textarea class="input-dark h-28" placeholder="Твій відгук" name="message" required>{{ old('message') }}</textarea>
                <button class="btn-dark w-full md:w-fit">Надіслати</button>
            </form>
        </div>
    </div>
</x-app-layout>
