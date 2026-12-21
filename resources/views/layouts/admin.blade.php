<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body class="page-bg min-h-screen font-sans text-slate-800 antialiased">
    {{-- Logo BPS: letakkan file di public/images/logo-bps.(svg|png|webp) --}}
    @php($logo = collect(['logo-bps.svg', 'logo-bps.png', 'logo-bps.webp'])->first(fn ($f) => is_file(public_path('images/'.$f))))
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3 sm:px-6">
            @if ($logo)
                <a href="{{ route('admin.komoditas.index') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/'.$logo) }}" alt="Logo BPS Kota Batu" class="size-10 shrink-0">
                    <span class="leading-tight">
                        <span class="block text-base font-extrabold tracking-tight text-slate-900">Admin SPKRT</span>
                        <span class="block text-xs font-medium text-slate-500">BPS Kota Batu</span>
                    </span>
                </a>
            @else
                @include('partials.logo')
            @endif
            <nav class="order-last flex w-full gap-1 overflow-x-auto sm:order-none sm:w-auto" aria-label="Menu admin">
                <a href="{{ route('admin.komoditas.index') }}" @class(['nav-link whitespace-nowrap', 'nav-link-active' => request()->routeIs('admin.komoditas.*')])>Komoditas</a>
                <a href="{{ route('konversi.index') }}" class="nav-link whitespace-nowrap" target="_blank">Halaman Konversi ↗</a>
            </nav>
            <div class="ml-auto flex items-center gap-3">
                <span class="hidden items-center gap-2.5 text-sm font-semibold text-slate-700 md:flex">
                    <span class="grid size-9 place-items-center rounded-full bg-brand-600 text-sm font-bold text-white" aria-hidden="true">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                    {{ auth()->user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn-secondary py-2">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8">
        @hasSection('banner')
            @yield('banner')
        @else
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">{{ $title ?? '' }}</h1>
                @hasSection('subtitle')<p class="mt-1 text-sm text-slate-500">@yield('subtitle')</p>@endif
            </div>
            @yield('actions')
        </div>
        @endif
        @include('partials.flash')
        @yield('content')
    </main>

    {{-- Dialog konfirmasi untuk form[data-confirm] --}}
    <dialog id="dialog-konfirmasi" aria-labelledby="dialog-judul" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-3xl bg-white p-6 text-center shadow-2xl backdrop:bg-slate-900/60 backdrop:backdrop-blur-sm open:animate-pop">
        <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-red-50 text-red-600">
            <svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/></svg>
        </span>
        <p id="dialog-judul" class="mt-4 text-lg font-bold break-words text-slate-900"></p>
        <p class="mt-1 text-sm text-slate-500">Data dan fotonya tidak bisa dikembalikan.</p>
        <form method="dialog" class="mt-6 flex gap-2">
            <button value="batal" class="btn-secondary flex-1" autofocus>Batal</button>
            <button value="ya" class="btn-danger flex-1">Ya, hapus</button>
        </form>
    </dialog>
</body>
</html>
