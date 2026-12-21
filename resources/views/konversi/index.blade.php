@extends('layouts.app', ['overlayHeader' => true])

@section('content')
@php($jumlahSatuan = collect($komoditas)->sum(fn ($k) => count($k['satuan'])))
<div id="konversi-app">
    <script type="application/json" id="komoditas-data">@json($komoditas)</script>

    {{-- ================= HERO ================= --}}
    <section class="hero relative overflow-hidden pt-24 pb-40 text-white sm:pt-32 sm:pb-52">

        @include('konversi._ilustrasi')

        <div class="relative mx-auto max-w-3xl px-4 text-center sm:px-6">
            <h1 class="text-[2rem] leading-tight font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                Ubah Satuan Lokal ke
                <span class="bg-gradient-to-r from-accent-300 to-amber-200 bg-clip-text text-transparent">Satuan Standar</span>
            </h1>
            <p class="mx-auto mt-4 max-w-xl text-[15px] text-brand-100 sm:mt-5 sm:text-lg">
                Berapa gram seikat bayam? Seekor bandeng? Sebungkus kopi? Cari tahu dalam hitungan detik.
            </p>

            <div class="mt-6 inline-flex items-center gap-2 rounded-md bg-white/15 px-4 py-2 text-sm ring-1 ring-white/25 backdrop-blur-sm">
                <span class="inline-flex size-2 rounded-full bg-accent-300"></span>
                <span data-ticker class="font-semibold transition-opacity duration-300">1 ikat Bayam = 155 gram</span>
            </div>

            <div class="mx-auto mt-6 grid max-w-sm grid-cols-3 gap-2 text-xs sm:flex sm:max-w-none sm:flex-wrap sm:justify-center sm:gap-3 sm:text-sm">
                @foreach (['Pilih komoditas', 'Isi volume & satuan', 'Lihat beratnya'] as $i => $step)
                    <span class="flex flex-col items-center gap-1.5 rounded-lg bg-white/10 px-2 py-2.5 font-medium ring-1 ring-white/15 sm:flex-row sm:gap-2 sm:rounded-md sm:py-1.5 sm:pr-4 sm:pl-1.5">
                        <span class="grid size-6 place-items-center rounded-full bg-white text-xs font-bold text-brand-700">{{ $i + 1 }}</span>
                        <span class="leading-tight">{{ $step }}</span>
                    </span>
                @endforeach
            </div>
        </div>

        {{-- Gelombang bawah --}}
        <svg class="absolute inset-x-0 bottom-0 h-16 w-full text-[#eff3f8] sm:h-24" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
            <path fill="currentColor" d="M0 64c120 26 240 40 360 32S600 54 720 48s240 10 360 26 240 22 360 6v40H0Z"/>
        </svg>
    </section>

    {{-- ================= KONVERTER ================= --}}
    <section class="relative z-10 mx-auto -mt-36 max-w-6xl px-4 pb-16 sm:-mt-44 sm:px-6 sm:pb-24">
        <div class="grid overflow-hidden rounded-2xl bg-white/90 shadow-xl ring-1 shadow-brand-900/15 ring-white/60 backdrop-blur lg:grid-cols-5">
            {{-- INPUT --}}
            <div class="flex flex-col p-6 sm:p-8 lg:col-span-3 lg:p-10" aria-labelledby="judul-input">
                <div class="mb-7 flex items-center justify-between">
                    <div>
                        <h2 id="judul-input" class="text-2xl font-extrabold text-slate-900">Isi Data Komoditas</h2>
                        <p class="mt-1 text-sm text-slate-500">Pilih barang, jumlah, dan satuannya.</p>
                    </div>
                    <span class="hidden rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 sm:inline">{{ count($komoditas) }} komoditas · {{ $jumlahSatuan }} satuan</span>
                </div>

                <form method="POST" action="{{ route('konversi.store') }}" class="space-y-6" novalidate>
                    @csrf
                    <input type="hidden" name="komoditas_id" value="{{ old('komoditas_id') }}">

                    {{-- Komoditas: dropdown + search --}}
                    <div>
                        <label for="cari-komoditas" class="label">Komoditas</label>
                        <div class="relative" data-combobox>
                            <svg class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-brand-600" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.45 4.39l3.08 3.08a.75.75 0 1 1-1.06 1.06l-3.08-3.08A7 7 0 0 1 2 9Z" clip-rule="evenodd"/></svg>
                            <input id="cari-komoditas" type="search" autocomplete="off" class="input input-lg pr-11 pl-12"
                                   placeholder="Cari atau pilih komoditas…" role="combobox" aria-expanded="false"
                                   aria-controls="daftar-komoditas" aria-autocomplete="list">
                            <button type="button" data-toggle class="absolute inset-y-0 right-0 grid w-11 place-items-center text-slate-400 hover:text-slate-600" aria-label="Tampilkan daftar komoditas" tabindex="-1">
                                <svg class="size-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/></svg>
                            </button>
                            <ul id="daftar-komoditas" role="listbox"
                                class="absolute z-30 mt-2 hidden max-h-80 w-full overflow-y-auto rounded-2xl border border-slate-200 bg-white p-1.5 shadow-2xl"></ul>
                        </div>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        {{-- Volume --}}
                        <div>
                            <label for="volume" class="label">Volume</label>
                            <div class="flex rounded-2xl shadow-xs">
                                <button type="button" data-step="-1" class="stepper rounded-l-2xl border-r-0" aria-label="Kurangi">−</button>
                                <input id="volume" name="volume" type="number" inputmode="decimal" min="0" step="any"
                                       value="{{ old('volume', 1) }}" class="input input-lg rounded-none text-center font-bold shadow-none" required>
                                <button type="button" data-step="1" class="stepper rounded-r-2xl border-l-0" aria-label="Tambah">+</button>
                            </div>
                            <p class="mt-1.5 text-xs text-slate-500">Boleh desimal, mis. 1.5</p>
                        </div>

                        {{-- Satuan lokal --}}
                        <div>
                            <label for="satuan" class="label">Satuan Lokal</label>
                            <select id="satuan" name="satuan_lokal_id" class="input input-lg" data-old="{{ old('satuan_lokal_id') }}" disabled>
                                <option value="">— Pilih satuan —</option>
                            </select>
                            <p class="mt-1.5 text-xs text-slate-500" data-satuan-hint>Pilih komoditas terlebih dahulu.</p>
                        </div>
                    </div>

                    {{-- Chip satuan cepat --}}
                    <div data-satuan-chips class="hidden flex-wrap gap-2"></div>

                    <div data-error class="hidden rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert"></div>
                    @if ($errors->any())
                        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ $errors->first() }}</div>
                    @endif

                    <button type="submit" class="btn-cta group w-full">
                        Konfirmasi &amp; Hitung
                        <svg class="size-5 transition group-hover:translate-x-1" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.64l-4.22-4.22a.75.75 0 1 1 1.06-1.06l5.5 5.5a.75.75 0 0 1 0 1.06l-5.5 5.5a.75.75 0 1 1-1.06-1.06l4.22-4.22H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/></svg>
                    </button>
                </form>

            </div>

            {{-- OUTPUT --}}
            <div class="output-panel relative flex flex-col p-6 text-white sm:p-8 lg:col-span-2 lg:p-10" aria-labelledby="judul-output" aria-live="polite">
                <div class="relative">
                    <h2 id="judul-output" class="text-2xl font-extrabold">Hasil Konversi</h2>
                    <p class="mt-1 text-sm text-brand-100">Berat dalam satuan standar.</p>
                </div>

                <div class="relative mt-6">
                    <button type="button" data-zoom disabled aria-label="Perbesar foto"
                            class="group relative block aspect-[4/3] w-full overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-white/20 enabled:cursor-zoom-in">
                        <span class="block h-full w-full" data-preview></span>
                        <span data-zoom-hint class="absolute right-2.5 bottom-2.5 hidden items-center gap-1.5 rounded-full bg-slate-900/70 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur transition group-hover:bg-slate-900/85">
                            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3.28 2.22a.75.75 0 0 0-1.06 1.06L5.44 6.5H2.75a.75.75 0 0 0 0 1.5h4.5A.75.75 0 0 0 8 7.25v-4.5a.75.75 0 0 0-1.5 0v2.69L3.28 2.22ZM13.5 2.75a.75.75 0 0 0-1.5 0v4.5c0 .41.34.75.75.75h4.5a.75.75 0 0 0 0-1.5h-2.69l3.22-3.22a.75.75 0 0 0-1.06-1.06L13.5 5.44V2.75ZM3.28 17.78l3.22-3.22v2.69a.75.75 0 0 0 1.5 0v-4.5a.75.75 0 0 0-.75-.75h-4.5a.75.75 0 0 0 0 1.5h2.69l-3.22 3.22a.75.75 0 1 0 1.06 1.06ZM13.5 14.56l3.22 3.22a.75.75 0 1 0 1.06-1.06l-3.22-3.22h2.69a.75.75 0 0 0 0-1.5h-4.5a.75.75 0 0 0-.75.75v4.5a.75.75 0 0 0 1.5 0v-2.69Z"/></svg>
                            Layar penuh
                        </span>
                    </button>
                </div>

                <div class="relative mt-6 flex-1" data-output>
                    @if ($h = session('hasil'))
                        <p class="text-sm font-medium text-brand-100">Berat satuan standar</p>
                        <p class="mt-1 text-5xl font-extrabold tracking-tight">{{ $h['hasil'] }} <span class="text-2xl font-bold text-accent-300">{{ $h['satuan_standar'] }}</span></p>
                        <p class="mt-4 rounded-xl bg-white/10 px-4 py-2.5 text-sm ring-1 ring-white/20">
                            {{ $h['volume'] }} {{ $h['satuan_lokal'] }} × {{ $h['berat_satuan'] }} {{ $h['satuan_standar'] }} = <strong>{{ $h['hasil'] }} {{ $h['satuan_standar'] }}</strong>
                        </p>
                    @else
                        <p class="text-sm font-medium text-brand-100">Berat satuan standar</p>
                        <p class="mt-1 text-5xl font-extrabold tracking-tight text-white/30">— <span class="text-2xl">gram</span></p>
                        <p class="mt-4 text-sm text-brand-100">Isi data komoditas, lalu tekan <strong class="text-white">Konfirmasi &amp; Hitung</strong>.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="mx-auto mt-5 flex max-w-xl flex-col items-center gap-1.5 text-center text-sm text-slate-500 sm:flex-row sm:justify-center sm:gap-2">
            <span>Rumus:</span>
            <span class="rounded-xl bg-white px-3 py-1.5 font-semibold text-slate-700 shadow-xs ring-1 ring-slate-200">berat satuan standar = volume × berat per satuan lokal</span>
        </div>
    </section>

    {{-- ================= LIGHTBOX FOTO LAYAR PENUH ================= --}}
    <div data-lightbox class="fixed inset-0 z-50 hidden flex-col bg-slate-950/95 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Foto komoditas layar penuh">
        <div class="flex items-center justify-between gap-3 px-4 py-3 text-white sm:px-6">
            <p data-lightbox-title class="truncate text-base font-bold"></p>
            <button type="button" data-lightbox-close class="grid size-11 shrink-0 place-items-center rounded-full bg-white/10 text-white ring-1 ring-white/20 transition hover:bg-white/20" aria-label="Tutup">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div data-lightbox-stage class="relative flex min-h-0 flex-1 items-center justify-center p-3 sm:p-8" style="touch-action: pinch-zoom">
            <div data-lightbox-spinner class="absolute size-10 animate-spin rounded-full border-4 border-white/20 border-t-white"></div>
            <img data-lightbox-img alt="" class="relative max-h-full max-w-full rounded-xl bg-white object-contain opacity-0 shadow-2xl transition-opacity duration-300">
        </div>
        <p class="pb-4 text-center text-xs text-white/60">Ketuk di luar foto atau tekan Esc untuk menutup · cubit untuk memperbesar</p>
    </div>
</div>
@endsection
