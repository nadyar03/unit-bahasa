@extends('layouts.auth')

@section('title', 'Login Admin - Unit Bahasa')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-background px-4 py-10">
    <div class="w-full max-w-md">
        <a href="{{ route('home') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:text-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Beranda</span>
        </a>

        <div class="rounded-xl border border-outline-variant bg-surface p-8 shadow-sm">
            <div class="mb-8 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-primary text-2xl font-bold text-on-primary shadow-sm">
                    UB
                </div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-secondary">Portal Administrasi</p>
                <h1 class="mt-2 font-display text-2xl font-bold text-primary">Unit Bahasa</h1>
                <p class="mt-2 text-sm text-on-surface-variant">Silakan masuk untuk mengelola konten dan layanan.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-lg border border-error/20 bg-error-container px-4 py-3 text-sm text-on-error-container" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-on-surface">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('email') border-error @enderror"
                           placeholder="Masukkan email">
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-on-surface">Password</label>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20"
                           placeholder="Masukkan password">
                </div>

                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-md bg-primary px-5 py-3 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-on-surface-variant">© {{ date('Y') }} Unit Bahasa. Akses terbatas untuk pengelola.</p>
    </div>
</div>
@endsection
