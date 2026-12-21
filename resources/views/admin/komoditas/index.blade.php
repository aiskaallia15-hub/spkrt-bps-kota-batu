@extends('layouts.admin', ['title' => 'Komoditas'])

@section('banner')
<div class="hero relative mb-6 overflow-hidden rounded-3xl px-6 py-7 text-white shadow-lg shadow-brand-900/15 sm:px-9 sm:py-9">
    <div class="flex flex-wrap items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Kelola Komoditas</h1>
            <p class="mt-2 max-w-lg text-brand-100">Atur komoditas, satuan lokal, dan beratnya untuk halaman konversi.</p>
        </div>
        <a href="{{ route('admin.komoditas.create') }}" class="btn-cta w-full sm:w-auto">+ Tambah Komoditas</a>
    </div>
    <dl class="mt-7 grid grid-cols-3 gap-2 sm:max-w-xl sm:gap-3">
        @foreach ([['Komoditas', $stat['komoditas']], ['Satuan lokal', $stat['satuan']], ['Ditampilkan', $stat['aktif']]] as [$label, $nilai])
            <div class="flex flex-col-reverse justify-end rounded-2xl bg-white/10 px-3 py-3 ring-1 ring-white/20 sm:px-5 sm:py-4">
                <dt class="text-xs font-medium text-brand-100 sm:text-sm">{{ $label }}</dt>
                <dd class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $nilai }}</dd>
            </div>
        @endforeach
    </dl>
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
