@extends('layouts.admin')

@section('title', 'Dashboard Admin - Unit Bahasa')
@section('page_title', 'Dashboard Pengelola Unit Bahasa')
@section('page_subtitle', 'Ringkasan operasional dan akses cepat pengelolaan Unit Bahasa')

@php
    $jadwalTotal = \App\Models\LanguageTest::count();
    $jadwalAktif = \App\Models\LanguageTest::where('status', 'tersedia')->count();
    $jadwalTerbaru = \App\Models\LanguageTest::latest()->take(5)->get();
    $tarifTotal = \App\Models\LanguageTest::count();
    $tarifAktif = \App\Models\LanguageTest::where('status', 'tersedia')->count();
@endphp

@section('content')
    <section class="rounded-xl border border-outline-variant bg-gradient-to-r from-primary to-secondary p-6 text-on-primary shadow-sm md:p-8">
        <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold tracking-wide text-secondary-container/90">Selamat datang di panel admin</p>
                <h2 class="mt-2 font-display text-2xl font-bold leading-tight md:text-3xl">Halo, {{ auth()->user()->name }}!</h2>
                <p class="mt-3 text-sm leading-relaxed text-secondary-container/90 md:text-base">
                    Kelola jadwal tes bahasa, tarif layanan, dan informasi Unit Bahasa melalui tampilan yang ringkas dan mudah dipantau.
                </p>
            </div>
            <a href="{{ route('admin.language-tests.create') }}" class="inline-flex items-center justify-center gap-2 self-start rounded-md bg-surface px-4 py-2.5 text-sm font-semibold text-primary shadow-sm transition hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Jadwal</span>
            </a>
        </div>
    </section>

    <section aria-label="Ringkasan statistik" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <article class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-on-surface-variant">Total Jadwal Tes</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-secondary-container text-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">event_note</span>
                </span>
            </div>
            <div class="flex items-end justify-between gap-3">
                <span class="font-display text-3xl font-bold tabular-nums text-primary">{{ $jadwalTotal }}</span>
                <span class="rounded-full bg-success-container px-2.5 py-0.5 text-xs font-semibold text-on-success-container">{{ $jadwalAktif }} tersedia</span>
            </div>
            <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-container-low">
                <div class="h-full rounded-full bg-secondary" style="width: {{ $jadwalTotal > 0 ? min(100, ($jadwalAktif / max(1, $jadwalTotal)) * 100) : 0 }}%"></div>
            </div>
            <p class="text-xs text-on-surface-variant">Data berdasarkan jadwal yang tersimpan.</p>
        </article>

        <article class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-on-surface-variant">Total Tarif Tes</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-secondary-container text-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">payments</span>
                </span>
            </div>
            <div class="flex items-end justify-between gap-3">
                <span class="font-display text-3xl font-bold tabular-nums text-primary">{{ $tarifTotal }}</span>
                <span class="rounded-full bg-surface-container px-2.5 py-0.5 text-xs font-semibold text-on-surface">{{ $tarifAktif }} aktif</span>
            </div>
            <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-container-low">
                <div class="h-full rounded-full bg-accent" style="width: {{ $tarifTotal > 0 ? min(100, ($tarifAktif / max(1, $tarifTotal)) * 100) : 0 }}%"></div>
            </div>
            <p class="text-xs text-on-surface-variant">Data berdasarkan tarif layanan yang tersimpan.</p>
        </article>

        <a href="{{ route('admin.posts.index') }}" class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-on-surface-variant">Berita & Pengumuman</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-secondary-container text-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">campaign</span>
                </span>
            </div>
            <div class="flex items-end justify-between gap-3">
                <span class="font-display text-2xl font-bold text-primary">Kelola</span>
                <span class="rounded-full bg-secondary-container px-2.5 py-0.5 text-xs font-semibold text-primary">Buka modul</span>
            </div>
            <p class="text-xs text-on-surface-variant">Kelola konten berita dan pengumuman publik.</p>
        </a>

        <a href="{{ route('admin.services.index') }}" class="flex flex-col gap-3 rounded-lg border border-outline-variant bg-surface p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-on-surface-variant">Layanan Tes</span>
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-secondary-container text-primary">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                </span>
            </div>
            <div class="flex items-end justify-between gap-3">
                <span class="font-display text-2xl font-bold text-primary">Kelola</span>
                <span class="rounded-full bg-secondary-container px-2.5 py-0.5 text-xs font-semibold text-primary">Buka modul</span>
            </div>
            <p class="text-xs text-on-surface-variant">Kelola katalog layanan tes (terpisah dari jadwal).</p>
        </a>
    </section>

    <section class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <div class="overflow-hidden rounded-lg border border-outline-variant bg-surface shadow-sm xl:col-span-2">
            <div class="flex flex-col gap-3 border-b border-outline-variant p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="font-display text-lg font-bold text-primary">Jadwal Tes Terbaru</h3>
                    <p class="mt-1 text-sm text-on-surface-variant">Data jadwal terbaru yang tersimpan di sistem.</p>
                </div>
                <a href="{{ route('admin.language-tests.index') }}" class="inline-flex items-center gap-2 self-start rounded-md border border-outline-variant bg-surface px-4 py-2 text-sm font-semibold text-primary transition hover:bg-surface-container-low">
                    <span>Kelola Jadwal</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="hidden overflow-x-auto md:block">
                <table class="w-full min-w-[680px] border-collapse text-left">
                    <thead class="border-b border-outline-variant bg-surface-container-low">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 text-sm font-semibold text-on-surface">Nama Tes</th>
                            <th scope="col" class="px-5 py-3.5 text-sm font-semibold text-on-surface">Tanggal</th>
                            <th scope="col" class="px-5 py-3.5 text-sm font-semibold text-on-surface">Lokasi</th>
                            <th scope="col" class="px-5 py-3.5 text-sm font-semibold text-on-surface">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($jadwalTerbaru as $test)
                            <tr class="transition-colors hover:bg-surface-container-low/60">
                                <td class="px-5 py-4 text-sm font-semibold text-on-surface">{{ $test->test_name }}</td>
                                <td class="px-5 py-4 text-sm text-on-surface-variant tabular-nums">
                                    {{ $test->test_date ? $test->test_date->format('d M Y') : '-' }}
                                </td>
                                <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $test->location ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    @if ($test->status === 'tersedia')
                                        <span class="inline-flex items-center rounded-full bg-success-container px-2.5 py-1 text-xs font-semibold text-on-success-container">Tersedia</span>
                                    @elseif ($test->status === 'penuh')
                                        <span class="inline-flex items-center rounded-full bg-warning-container px-2.5 py-1 text-xs font-semibold text-on-warning-container">Penuh</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-error-container px-2.5 py-1 text-xs font-semibold text-on-error-container">Ditutup</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-sm text-on-surface-variant">
                                    Belum ada data jadwal tes. <a href="{{ route('admin.language-tests.create') }}" class="font-semibold text-primary underline">Tambah jadwal pertama</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col gap-3 p-4 md:hidden">
                @forelse ($jadwalTerbaru as $test)
                    <article class="rounded-lg border border-outline-variant bg-surface-container-low/40 p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h4 class="text-sm font-semibold text-on-surface">{{ $test->test_name }}</h4>
                                <p class="mt-1 text-xs text-on-surface-variant tabular-nums">{{ $test->test_date ? $test->test_date->format('d M Y') : '-' }}</p>
                                <p class="mt-1 text-xs text-on-surface-variant">{{ $test->location ?? '-' }}</p>
                            </div>
                            @if ($test->status === 'tersedia')
                                <span class="inline-flex items-center rounded-full bg-success-container px-2.5 py-1 text-[11px] font-semibold text-on-success-container">Tersedia</span>
                            @elseif ($test->status === 'penuh')
                                <span class="inline-flex items-center rounded-full bg-warning-container px-2.5 py-1 text-[11px] font-semibold text-on-warning-container">Penuh</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-error-container px-2.5 py-1 text-[11px] font-semibold text-on-error-container">Ditutup</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg border border-dashed border-outline-variant p-6 text-center text-sm text-on-surface-variant">
                        Belum ada data jadwal tes.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="rounded-lg border border-outline-variant bg-surface p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-display text-lg font-bold text-primary">Ringkasan Data</h3>
                    <p class="mt-1 text-sm text-on-surface-variant">Gambaran jumlah data yang tersedia.</p>
                </div>
                <span class="material-symbols-outlined text-[22px] text-secondary" aria-hidden="true">monitoring</span>
            </div>

            <div class="mt-6 space-y-5">
                <div>
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="font-medium text-on-surface">Jadwal Tes</span>
                        <span class="font-semibold tabular-nums text-primary">{{ $jadwalTotal }}</span>
                    </div>
                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-surface-container-low">
                        <div class="h-full rounded-full bg-primary" style="width: {{ min(100, max(8, $jadwalTotal * 10)) }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="font-medium text-on-surface">Jadwal Tersedia</span>
                        <span class="font-semibold tabular-nums text-primary">{{ $jadwalAktif }}</span>
                    </div>
                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-surface-container-low">
                        <div class="h-full rounded-full bg-secondary" style="width: {{ $jadwalTotal > 0 ? min(100, ($jadwalAktif / max(1, $jadwalTotal)) * 100) : 8 }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="font-medium text-on-surface">Tarif Tes</span>
                        <span class="font-semibold tabular-nums text-primary">{{ $tarifTotal }}</span>
                    </div>
                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-surface-container-low">
                        <div class="h-full rounded-full bg-accent" style="width: {{ min(100, max(8, $tarifTotal * 10)) }}%"></div>
                    </div>
                </div>
                <div>
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="font-medium text-on-surface">Tarif Aktif</span>
                        <span class="font-semibold tabular-nums text-primary">{{ $tarifAktif }}</span>
                    </div>
                    <div class="h-2.5 w-full overflow-hidden rounded-full bg-surface-container-low">
                        <div class="h-full rounded-full bg-success" style="width: {{ $tarifTotal > 0 ? min(100, ($tarifAktif / max(1, $tarifTotal)) * 100) : 8 }}%"></div>
                    </div>
                </div>
            </div>

            <p class="mt-6 rounded-md bg-surface-container-low px-3 py-2 text-xs leading-relaxed text-on-surface-variant">
                Grafik menampilkan ringkasan berdasarkan data jadwal dan tarif yang saat ini tersimpan.
            </p>
        </div>
    </section>

@endsection
