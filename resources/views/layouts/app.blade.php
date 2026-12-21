<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include('partials.head')
</head>
<body class="page-bg min-h-screen font-sans text-slate-800 antialiased">
    @php($overlay = $overlayHeader ?? false)
    {{-- Logo BPS: letakkan file di public/images/logo-bps.(svg|png|webp) --}}
    @php($logo = collect(['logo-bps.svg', 'logo-bps.png', 'logo-bps.webp'])->first(fn ($f) => is_file(public_path('images/'.$f))))
    <header @class([
        'z-30 w-full',
        'absolute inset-x-0 top-0' => $overlay,
        'border-b border-slate-200 bg-white' => ! $overlay,
    ])>
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ route('konversi.index') }}" class="group flex items-center gap-2.5 sm:gap-3">
                @if ($logo)
                    <img src="{{ asset('images/'.$logo) }}" alt="Logo BPS Kota Batu"
                         class="size-11 shrink-0 drop-shadow-[0_4px_10px_rgb(0_0_0/0.18)] transition group-hover:scale-105 sm:size-14">
                    <span @class(['h-9 w-px shrink-0', 'bg-white/30' => $overlay, 'bg-slate-200' => ! $overlay])></span>
                @else
                <span @class([
                    'grid size-11 place-items-center rounded-2xl shadow-lg transition group-hover:scale-105',
                    'bg-white/10 text-white ring-1 ring-white/20' => $overlay,
                    'bg-brand-600 text-white' => ! $overlay,
                ])>
                    <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v3M5 9h14M7 9l-3 7a3 3 0 0 0 6 0L7 9Zm10 0-3 7a3 3 0 0 0 6 0l-3-7ZM9 21h6M12 6v15"/></svg>
                </span>
                @endif
                <span class="leading-tight">
                    <span @class(['block text-[13px] leading-snug font-extrabold tracking-tight sm:text-lg', 'text-white' => $overlay, 'text-slate-900' => ! $overlay])>Survei Pola Konsumsi Rumah Tangga (SPKRT)</span>
                    <span @class(['mt-0.5 block text-[11px] font-semibold tracking-wide sm:text-sm', 'text-brand-100' => $overlay, 'text-brand-700' => ! $overlay])>Badan Pusat Statistik Kota Batu</span>
                </span>
            </a>
            @unless (request()->routeIs('login'))
            <a href="{{ auth()->check() ? route('admin.beranda') : route('login') }}" @class([
                'ml-3 shrink-0 rounded-xl px-3 py-2 text-sm font-semibold transition',
                'bg-white/10 text-white ring-1 ring-white/20 hover:bg-white/20' => $overlay,
                'text-brand-700 hover:bg-brand-50' => ! $overlay,
            ])>{{ auth()->check() ? 'Halaman Admin' : 'Masuk Admin' }}</a>
            @endunless
        </div>
    </header>

    <main @class(['mx-auto max-w-6xl px-4 py-10 sm:px-6' => ! $overlay])>
        @yield('content')
    </main>

    @unless ($hideFooter ?? false)
    <footer class="relative overflow-hidden footer-bg text-white">
        <div class="relative mx-auto flex max-w-6xl flex-col items-center justify-between gap-6 px-4 py-10 text-center sm:flex-row sm:px-6 sm:text-left">
            <div class="flex flex-col items-center gap-3 sm:flex-row">
                @if ($logo)
                    <img src="{{ asset('images/'.$logo) }}" alt="Logo BPS Kota Batu" class="size-14 drop-shadow-[0_4px_10px_rgb(0_0_0/0.18)]">
                    <span class="hidden h-9 w-px bg-white/30 sm:block"></span>
                @endif
                <span class="leading-tight">
                    <span class="block text-sm font-extrabold tracking-tight sm:text-lg">Survei Pola Konsumsi Rumah Tangga (SPKRT)</span>
                    <span class="mt-0.5 block text-xs font-semibold tracking-wide text-brand-100 sm:text-sm">Badan Pusat Statistik Kota Batu</span>
                </span>
            </div>
            <p class="text-sm text-brand-200">&copy; {{ date('Y') }} Badan Pusat Statistik Kota Batu</p>
        </div>
    </footer>
    @endunless
</body>
</html>
