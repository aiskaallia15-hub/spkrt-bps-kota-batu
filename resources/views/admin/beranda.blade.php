@extends('layouts.admin', ['title' => 'Pilih Halaman'])

@section('banner')
<div class="mx-auto max-w-4xl pt-4 pb-8 text-center sm:pt-10">
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Selamat datang, {{ auth()->user()->name }}</h1>
    <p class="mt-2 text-slate-600">Pilih halaman yang ingin dibuka.</p>
</div>
@endsection

@section('content')
<div class="mx-auto grid max-w-4xl gap-5 sm:grid-cols-2 sm:gap-6">
    @foreach ([
        ['admin.komoditas.index', 'Komoditas', 'Kelola komoditas, satuan lokal, dan beratnya untuk halaman konversi.', 'hero', 'text-brand-700', 'M4 8l8-4 8 4v8l-8 4-8-4V8Zm0 0 8 4 8-4M12 12v8'],
        ['admin.susenas.index', 'Susenas', 'Survei Sosial Ekonomi Nasional. Halaman ini belum berisi data.', 'susenas-bg', 'text-accent-600', 'M9 4h6v3H9V4ZM9 5H6v16h12V5h-3M9 12h6M9 16h4'],
    ] as [$rute, $judul, $keterangan, $latar, $warna, $ikon])
        <a href="{{ route($rute) }}" class="card group flex flex-col overflow-hidden rounded-3xl transition duration-200 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand-900/10 focus:ring-4 focus:ring-brand-200 focus:outline-none">
            <span class="{{ $latar }} grid h-36 place-items-center sm:h-44">
                <span class="grid size-20 place-items-center rounded-3xl bg-white shadow-lg shadow-brand-900/20 {{ $warna }}">
                    <svg viewBox="0 0 24 24" class="size-10" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ikon }}"/></svg>
                </span>
            </span>
            <span class="flex flex-1 flex-col p-6">
                <span class="text-xl font-extrabold tracking-tight text-slate-900">{{ $judul }}</span>
                <span class="mt-1.5 mb-5 text-sm text-slate-600">{{ $keterangan }}</span>
                <span class="mt-auto text-sm font-bold {{ $warna }}">Buka {{ $judul }} →</span>
            </span>
        </a>
    @endforeach
</div>
@endsection
