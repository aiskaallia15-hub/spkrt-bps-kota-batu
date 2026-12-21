@extends('layouts.app', ['title' => 'Masuk Admin', 'overlayHeader' => true])

@section('content')
<section class="hero relative flex min-h-[calc(100svh-8rem)] items-center overflow-hidden px-4 pt-28 pb-16 sm:pt-32">
    @include('konversi._ilustrasi')

    <div class="animate-pop relative mx-auto w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl shadow-brand-900/40">
        <div class="h-1.5 bg-gradient-to-r from-brand-600 via-brand-400 to-accent-500"></div>
        <div class="p-6 sm:p-9">
            <div class="text-center">
                <span class="mx-auto grid size-16 place-items-center rounded-2xl bg-brand-600 text-white shadow-lg shadow-brand-600/30">
                    <svg viewBox="0 0 24 24" class="size-8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 5 6v5c0 4.6 2.9 8.3 7 10 4.1-1.7 7-5.4 7-10V6l-7-3Z"/><path d="m9 12 2.2 2.2L15.2 10"/></svg>
                </span>
                <h1 class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900">Masuk Admin</h1>
                <p class="mt-1.5 text-sm text-slate-500">Kelola data komoditas dan satuan lokalnya.</p>
            </div>

            <form id="form-login" method="POST" action="{{ route('login') }}" class="mt-7 space-y-5">
                @csrf
                <div>
                    <label for="email" class="label">Email</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 8 8 5 8-5"/></svg>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" style="padding-left: 2.9rem"
                               @class(['input input-lg', 'border-red-400' => $errors->has('email')]) @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                               placeholder="Email admin" required autofocus autocomplete="username">
                    </div>
                    @error('email')<p id="email-error" class="mt-1.5 text-sm font-medium text-red-600" role="alert">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="label">Password</label>
                    <div class="relative">
                        <svg class="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14.5v2"/></svg>
                        <input id="password" name="password" type="password" style="padding-left: 2.9rem; padding-right: 7.5rem"
                               class="input input-lg" placeholder="Password" required autocomplete="current-password">
                        <button type="button" data-lihat-password aria-pressed="false" aria-controls="password"
                                class="absolute top-1/2 right-2 -translate-y-1/2 rounded-lg px-3 py-2 text-xs font-bold text-brand-700 transition hover:bg-brand-50">Lihat</button>
                    </div>
                    @error('password')<p class="mt-1.5 text-sm font-medium text-red-600" role="alert">{{ $message }}</p>@enderror
                </div>
                <label class="flex w-fit cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="size-4 accent-brand-600"> Ingat saya
                </label>
                <button class="btn-cta group w-full">
                    Masuk
                    <svg class="size-5 transition group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </form>

            <p class="mt-6 text-center text-sm">
                <a href="{{ route('konversi.index') }}" class="font-semibold text-brand-700 hover:underline">← Kembali ke halaman konversi</a>
            </p>
        </div>
    </div>
</section>
@endsection
