@php($edit = $komoditas->exists)
@extends('layouts.admin', ['title' => $edit ? 'Ubah Komoditas' : 'Tambah Komoditas'])

@section('banner')
<div class="hero relative mb-6 overflow-hidden rounded-3xl px-6 py-7 text-white shadow-lg shadow-brand-900/15 sm:px-9 sm:py-9">
    <svg class="pointer-events-none absolute right-8 -bottom-5 hidden h-44 sm:block" viewBox="0 0 100 80" aria-hidden="true">
        <path d="M50 78V40" stroke="#16a34a" stroke-width="4" stroke-linecap="round"/>
        <path d="M44 78l4-36M56 78l-4-36" stroke="#15803d" stroke-width="3" stroke-linecap="round"/>
        <ellipse cx="34" cy="26" rx="14" ry="20" fill="#4ade80" transform="rotate(-25 34 26)"/>
        <ellipse cx="66" cy="26" rx="14" ry="20" fill="#22c55e" transform="rotate(25 66 26)"/>
        <ellipse cx="50" cy="20" rx="13" ry="20" fill="#86efac"/>
        <rect x="40" y="52" width="20" height="7" rx="3" fill="#f59e0b"/>
    </svg>
    <div class="relative sm:pr-56">
        <a href="{{ route('admin.komoditas.index') }}" class="text-sm font-semibold text-brand-100 hover:text-white">← Daftar komoditas</a>
        <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $edit ? 'Ubah Komoditas' : 'Tambah Komoditas' }}</h1>
        <p class="mt-2 text-brand-100">{{ $edit ? 'Perbarui nama, satuan lokal, atau foto '.$komoditas->nama.'.' : 'Isi nama, satuan lokal beserta beratnya, lalu lengkapi dengan foto.' }}</p>
    </div>
</div>
@endsection

@section('content')
@php($rows = old('satuan', $edit ? $komoditas->satuan->map->only(['id', 'nama', 'berat', 'satuan_standar'])->all() : []) ?: [[]])
<form id="form-komoditas" method="POST" enctype="multipart/form-data"
      action="{{ $edit ? route('admin.komoditas.update', $komoditas) : route('admin.komoditas.store') }}"
      class="grid items-start gap-6 lg:grid-cols-3">
    @csrf
    @if ($edit) @method('PUT') @endif

    <div class="min-w-0 space-y-6 lg:col-span-2">
        <section class="card p-5 sm:p-7">
            <div class="flex items-center gap-4">
                <span class="nomor-langkah">1</span>
                <div>
                    <h2 class="text-lg font-bold text-slate-900"><label for="nama">Nama komoditas</label></h2>
                    <p class="text-sm text-slate-500">Nama yang dicari pengguna di halaman konversi.</p>
                </div>
            </div>
            <input id="nama" name="nama" value="{{ old('nama', $komoditas->nama) }}" maxlength="150" placeholder="mis. Bayam"
                   @class(['input input-lg mt-5', 'border-red-400' => $errors->has('nama')]) required @if (! $edit) autofocus @endif>
            @error('nama')<p class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
        </section>

        <section class="card p-5 sm:p-7">
            <div class="flex items-center gap-4">
                <span class="nomor-langkah">2</span>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Satuan lokal</h2>
                    <p class="text-sm text-slate-500">Isi berat untuk <strong class="text-slate-700">1</strong> satuan, misalnya 1 ikat = 155 gram.</p>
                </div>
            </div>
            <div id="daftar-satuan" class="mt-5 space-y-3">
                @foreach ($rows as $i => $s)
                    @include('admin.komoditas._baris-satuan')
                @endforeach
            </div>
            <button type="button" id="tambah-satuan" class="mt-3 flex w-full items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-brand-200 py-3.5 text-sm font-bold text-brand-700 transition hover:border-brand-400 hover:bg-brand-50 focus:ring-4 focus:ring-brand-100 focus:outline-none">+ Tambah satuan lain</button>
        </section>

        <section class="card p-5 sm:p-7">
            <div class="flex items-center gap-4">
                <span class="nomor-langkah">3</span>
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Foto <span class="text-sm font-medium text-slate-500">(opsional)</span></h2>
                    <p class="text-sm text-slate-500">Membantu pengguna mengenali ukuran satuannya.</p>
                </div>
            </div>
            <label data-dropzone class="mt-5 flex cursor-pointer flex-col items-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-4 py-8 text-center transition focus-within:border-brand-500 focus-within:ring-4 focus-within:ring-brand-100 hover:border-brand-400 hover:bg-brand-50">
                <span class="grid size-14 place-items-center rounded-2xl bg-white text-brand-600 shadow-sm ring-1 ring-slate-200">
                    <svg viewBox="0 0 24 24" class="size-7" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="8.5" cy="9.5" r="1.8"/><path d="m4 17 5-4 3.5 3L16 12l5 5"/></svg>
                </span>
                <span data-foto-nama class="mt-3 max-w-full truncate text-sm font-bold text-slate-800">Klik untuk pilih foto</span>
                <span class="mt-1 text-xs text-slate-500">atau seret ke sini · JPG, PNG, WebP · maks. 5 MB</span>
                <input id="foto" type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="sr-only">
            </label>
            <p data-foto-error class="mt-2 hidden text-sm font-medium text-red-600" role="alert"></p>
            @error('foto')<p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
            <div class="mt-3 flex flex-wrap items-center gap-4">
                <button type="button" data-foto-batal class="hidden text-sm font-semibold text-red-600 hover:underline">Batalkan foto ini</button>
                @if ($komoditas->foto_url)
                    <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="hapus_foto" value="1" class="size-4 accent-brand-600" @checked(old('hapus_foto'))> Hapus foto saat ini</label>
                @endif
            </div>
        </section>
    </div>

    <aside class="space-y-4 lg:sticky lg:top-24">
        <div class="output-panel overflow-hidden rounded-3xl bg-brand-600 p-5 text-white shadow-xl shadow-brand-900/15">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold">Pratinjau</h2>
                <span data-pratinjau-status class="rounded-full bg-emerald-600 px-2.5 py-1 text-xs font-bold">Tampil</span>
            </div>
            <div class="mt-4 grid aspect-[4/3] place-items-center overflow-hidden rounded-2xl bg-white">
                <img data-pratinjau-foto data-lama="{{ $komoditas->foto_url }}" alt="Pratinjau foto" class="hidden h-full w-full object-contain">
                <span data-pratinjau-kosong class="text-sm font-medium text-slate-500">Belum ada foto</span>
            </div>
            <p data-pratinjau-nama class="mt-4 text-xl font-extrabold tracking-tight break-words">{{ $komoditas->nama ?: 'Nama komoditas' }}</p>
            <div data-pratinjau-satuan class="mt-2.5 flex flex-wrap gap-1.5"></div>
        </div>

        <div class="card space-y-5 p-5">
            <label class="flex cursor-pointer items-center justify-between gap-4">
                <span>
                    <span class="block text-sm font-bold text-slate-900">Tampilkan ke pengguna</span>
                    <span class="mt-0.5 block text-xs text-slate-500">Muncul di halaman konversi.</span>
                </span>
                <input type="hidden" name="aktif" value="0">
                <input type="checkbox" name="aktif" value="1" data-aktif class="peer sr-only" @checked(old('aktif', $komoditas->aktif))>
                <span class="relative h-7 w-12 shrink-0 rounded-full bg-slate-300 transition peer-checked:bg-brand-600 peer-focus-visible:ring-4 peer-focus-visible:ring-brand-200 after:absolute after:top-1 after:left-1 after:size-5 after:rounded-full after:bg-white after:shadow after:transition peer-checked:after:translate-x-5" aria-hidden="true"></span>
            </label>
            <div class="flex gap-2">
                <button class="btn-cta flex-1">{{ $edit ? 'Simpan perubahan' : 'Simpan komoditas' }}</button>
                <a href="{{ route('admin.komoditas.index') }}" class="btn-secondary">Batal</a>
            </div>
        </div>
    </aside>
</form>

<template id="template-satuan">
    @include('admin.komoditas._baris-satuan', ['i' => '__i__', 's' => []])
</template>
@endsection
