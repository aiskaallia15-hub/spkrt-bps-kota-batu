@extends('layouts.admin', ['title' => 'Komoditas'])

@section('banner')
<div class="hero relative mb-6 overflow-hidden rounded-3xl px-6 py-7 text-white shadow-lg shadow-brand-900/15 sm:px-9 sm:py-9">
    <div class="flex items-center justify-between gap-8">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Kelola Komoditas</h1>
            <p class="mt-2 max-w-lg text-brand-100">Atur komoditas, satuan lokal, dan beratnya untuk halaman konversi.</p>
        </div>
        {{-- Ilustrasi dekoratif: ikan, sayur ikat, wortel --}}
        <div class="hidden shrink-0 items-center gap-3 lg:flex" aria-hidden="true">
            <span class="grid size-24 -rotate-6 place-items-center rounded-3xl bg-sky-50 shadow-lg shadow-brand-900/20">
                <svg viewBox="0 0 120 70" class="w-18">
                    <path d="M92 35l22-18v36Z" fill="#38bdf8"/>
                    <ellipse cx="54" cy="35" rx="44" ry="22" fill="#7dd3fc"/>
                    <path d="M50 14c6 6 6 14 0 21M64 15c5 6 5 13 0 20" stroke="#38bdf8" stroke-width="2.5" fill="none" stroke-linecap="round"/>
                    <circle cx="26" cy="31" r="5" fill="#fff"/><circle cx="25" cy="31" r="2.5" fill="#0f172a"/>
                    <path d="M44 56l8 8 6-8" fill="#38bdf8"/>
                </svg>
            </span>
            <span class="grid size-28 place-items-center rounded-3xl bg-green-50 shadow-lg shadow-brand-900/20">
                <svg viewBox="0 0 100 80" class="h-20">
                    <path d="M50 78V40" stroke="#16a34a" stroke-width="4" stroke-linecap="round"/>
                    <path d="M44 78l4-36M56 78l-4-36" stroke="#15803d" stroke-width="3" stroke-linecap="round"/>
                    <ellipse cx="34" cy="26" rx="14" ry="20" fill="#4ade80" transform="rotate(-25 34 26)"/>
                    <ellipse cx="66" cy="26" rx="14" ry="20" fill="#22c55e" transform="rotate(25 66 26)"/>
                    <ellipse cx="50" cy="20" rx="13" ry="20" fill="#86efac"/>
                    <rect x="40" y="52" width="20" height="7" rx="3" fill="#f59e0b"/>
                </svg>
            </span>
            <span class="grid size-24 rotate-6 place-items-center rounded-3xl bg-orange-50 shadow-lg shadow-brand-900/20">
                <svg viewBox="0 0 100 80" class="h-16">
                    <path d="M58 20c6-12 14-16 22-14-4 6-10 10-16 12M58 20c2-10-2-16-8-18 0 8 2 14 6 18M60 22c10-4 18-2 22 4-8 2-14 0-20-2" fill="#22c55e"/>
                    <path d="M62 22c6 4 6 10 2 16L22 72c-4 3-8-1-5-5l33-44c4-4 8-4 12-1Z" fill="#fb923c"/>
                    <path d="M40 40l6 4M32 52l5 3M48 30l5 3" stroke="#ea580c" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
            </span>
        </div>
    </div>
    <div class="mt-7 flex flex-wrap items-center justify-between gap-5">
        <dl class="grid w-full grid-cols-3 gap-2 sm:gap-3 lg:max-w-2xl">
            @foreach ([
                ['Komoditas', $stat['komoditas'], 'bg-sky-100 text-sky-700', 'M4 8l8-4 8 4v8l-8 4-8-4V8Zm0 0 8 4 8-4M12 12v8'],
                ['Satuan lokal', $stat['satuan'], 'bg-amber-100 text-amber-700', 'M5 20h14l-2-11H7L5 20ZM12 9V5M8 5h8'],
                ['Ditampilkan', $stat['aktif'], 'bg-green-100 text-green-700', 'M3 12s3.5-6 9-6 9 6 9 6-3.5 6-9 6-9-6-9-6Zm9 2.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z'],
            ] as [$label, $nilai, $warna, $ikon])
                <div class="flex items-center gap-3 rounded-2xl bg-white px-3 py-3 shadow-md shadow-brand-900/15 sm:px-4">
                    <span class="hidden size-11 shrink-0 place-items-center rounded-xl sm:grid {{ $warna }}">
                        <svg viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ikon }}"/></svg>
                    </span>
                    <div class="flex min-w-0 flex-col-reverse">
                        <dt class="text-xs font-medium text-slate-600 sm:text-sm">{{ $label }}</dt>
                        <dd class="text-2xl leading-tight font-extrabold tracking-tight text-slate-900">{{ $nilai }}</dd>
                    </div>
                </div>
            @endforeach
        </dl>
        <a href="{{ route('admin.komoditas.create') }}" class="btn-cta w-full sm:w-auto">+ Tambah Komoditas</a>
    </div>
</div>
@endsection

@section('content')
<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <form method="GET" role="search" class="flex w-full gap-2 sm:max-w-lg">
        <div class="relative flex-1">
            <svg class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m16 16 4 4"/></svg>
            <input type="search" name="q" value="{{ request('q') }}" class="input" style="padding-left: 2.9rem" placeholder="Cari komoditas…" aria-label="Cari komoditas">
        </div>
        <button class="btn-primary">Cari</button>
    </form>
    <p class="text-sm text-slate-600">
        @if (request()->filled('q'))
            <strong class="text-slate-900">{{ $komoditas->total() }}</strong> hasil untuk “{{ request('q') }}” ·
            <a href="{{ route('admin.komoditas.index') }}" class="font-semibold text-brand-700 hover:underline">Tampilkan semua</a>
        @elseif ($komoditas->total())
            Menampilkan {{ $komoditas->firstItem() }}–{{ $komoditas->lastItem() }} dari {{ $komoditas->total() }}
        @endif
    </p>
</div>

@if ($komoditas->isEmpty())
    <div class="card px-6 py-16 text-center">
        <p class="text-lg font-bold text-slate-900">{{ request()->filled('q') ? 'Komoditas tidak ditemukan' : 'Belum ada komoditas' }}</p>
        <p class="mt-1 text-sm text-slate-500">{{ request()->filled('q') ? 'Coba kata kunci lain, atau tambahkan sebagai komoditas baru.' : 'Tambahkan komoditas pertama agar bisa dikonversi.' }}</p>
        <a href="{{ route('admin.komoditas.create') }}" class="btn-primary mt-5">+ Tambah Komoditas</a>
    </div>
@else
    <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($komoditas as $k)
            <li class="card group flex min-w-0 flex-col overflow-hidden transition duration-200 hover:-translate-y-1 hover:border-brand-200 hover:shadow-xl hover:shadow-brand-900/10">
                <a href="{{ route('admin.komoditas.edit', $k) }}" class="relative block aspect-[4/3] overflow-hidden border-b border-slate-100 bg-white" tabindex="-1" aria-hidden="true">
                    @if ($k->foto_url)
                        <img src="{{ $k->foto_url }}" alt="" loading="lazy" @class(['h-full w-full object-contain transition duration-300 group-hover:scale-105', 'opacity-50 grayscale' => ! $k->aktif])>
                    @else
                        <span class="grid h-full place-items-center bg-brand-50 text-sm font-medium text-brand-700">Belum ada foto</span>
                    @endif
                    @unless ($k->aktif)
                        <span class="absolute top-3 left-3 rounded-full bg-slate-700 px-2.5 py-1 text-xs font-bold text-white">Disembunyikan</span>
                    @endunless
                </a>
                <div class="flex flex-1 flex-col p-4">
                    <h2 class="font-bold break-words text-slate-900">{{ $k->nama }}</h2>
                    @unless ($k->aktif)<span class="sr-only">Disembunyikan dari halaman konversi</span>@endunless
                    <ul class="mt-2.5 mb-4 space-y-1.5 text-sm">
                        @foreach ($k->satuan as $s)
                            <li class="flex items-baseline justify-between gap-3">
                                <span class="min-w-0 break-words text-slate-600">1 {{ $s->nama }}</span>
                                <strong class="shrink-0 text-brand-700 tabular-nums">{{ \App\Support\Angka::format($s->berat, 3) }} {{ $s->satuan_standar }}</strong>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-auto flex gap-2">
                        <a href="{{ route('admin.komoditas.edit', $k) }}" aria-label="Ubah {{ $k->nama }}" class="btn flex-1 bg-brand-50 text-brand-700 hover:bg-brand-100 focus:ring-brand-100">Ubah</a>
                        <form method="POST" action="{{ route('admin.komoditas.destroy', $k) }}" data-confirm="Hapus {{ $k->nama }}?">
                            @csrf @method('DELETE')
                            <button aria-label="Hapus {{ $k->nama }}" title="Hapus" class="btn px-3 text-slate-500 hover:bg-red-50 hover:text-red-600 focus:ring-red-100">
                                <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
    @if ($komoditas->hasPages())
        <nav class="mt-8 flex flex-wrap items-center justify-center gap-2" aria-label="Halaman">
            @if (! $komoditas->onFirstPage())<a href="{{ $komoditas->previousPageUrl() }}" class="btn-secondary">← Sebelumnya</a>@endif
            @foreach ($komoditas->getUrlRange(max(1, $komoditas->currentPage() - 2), min($komoditas->lastPage(), $komoditas->currentPage() + 2)) as $hal => $url)
                <a href="{{ $url }}" @class([$hal === $komoditas->currentPage() ? 'btn-primary' : 'btn-secondary']) @if ($hal === $komoditas->currentPage()) aria-current="page" @endif>{{ $hal }}</a>
            @endforeach
            @if ($komoditas->hasMorePages())<a href="{{ $komoditas->nextPageUrl() }}" class="btn-secondary">Berikutnya →</a>@endif
        </nav>
    @endif
@endif
@endsection
