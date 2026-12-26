@extends('layouts.admin')

@section('title', 'Edit Jadwal Tes - Unit Bahasa')
@section('page_title', 'Edit Jadwal Tes')
@section('page_subtitle', 'Perbarui informasi jadwal tes bahasa')

@section('content')
    <div class="mb-2">
        <a href="{{ route('admin.language-tests.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:text-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Jadwal</span>
        </a>
    </div>

    <form action="{{ route('admin.language-tests.update', $languageTest) }}" method="POST" class="rounded-lg border border-outline-variant bg-surface p-6 shadow-sm md:p-8">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-1 border-b border-outline-variant pb-5">
            <h2 class="font-display text-xl font-bold text-primary">Informasi Jadwal Tes Bahasa</h2>
            <p class="text-sm text-on-surface-variant">Perbarui rincian jadwal tes. Perubahan akan tampil pada halaman jadwal tes publik.</p>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="test_name" class="mb-2 block text-sm font-semibold text-on-surface">Nama Tes</label>
                <input id="test_name" type="text" name="test_name"
                       value="{{ old('test_name', $languageTest->test_name) }}"
                       class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('test_name') border-error @enderror"
                       required>
                @error('test_name') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="test_date" class="mb-2 block text-sm font-semibold text-on-surface">Tanggal Tes</label>
                <input id="test_date" type="date" name="test_date"
                       value="{{ old('test_date', $languageTest->test_date ? $languageTest->test_date->format('Y-m-d') : '') }}"
                       class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('test_date') border-error @enderror"
                       required>
                @error('test_date') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="location" class="mb-2 block text-sm font-semibold text-on-surface">Lokasi Tes</label>
                <input id="location" type="text" name="location"
                       value="{{ old('location', $languageTest->location) }}"
                       class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('location') border-error @enderror"
                       required>
                @error('location') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="start_time" class="mb-2 block text-sm font-semibold text-on-surface">Waktu Mulai</label>
                <input id="start_time" type="time" name="start_time"
                       value="{{ old('start_time', $languageTest->start_time ? \Carbon\Carbon::parse($languageTest->start_time)->format('H:i') : '') }}"
                       class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('start_time') border-error @enderror"
                       required>
                @error('start_time') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="end_time" class="mb-2 block text-sm font-semibold text-on-surface">Waktu Selesai</label>
                <input id="end_time" type="time" name="end_time"
                       value="{{ old('end_time', $languageTest->end_time ? \Carbon\Carbon::parse($languageTest->end_time)->format('H:i') : '') }}"
                       class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('end_time') border-error @enderror">
                @error('end_time') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="quota" class="mb-2 block text-sm font-semibold text-on-surface">Kuota Peserta</label>
                <input id="quota" type="number" name="quota"
                       value="{{ old('quota', $languageTest->quota) }}" min="0"
                       class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('quota') border-error @enderror"
                       required>
                @error('quota') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="fee" class="mb-2 block text-sm font-semibold text-on-surface">Tarif Tes (Rp)</label>
                <input id="fee" type="number" name="fee"
                       value="{{ old('fee', $languageTest->fee) }}" min="0" step="0.01"
                       class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('fee') border-error @enderror"
                       required>
                @error('fee') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-semibold text-on-surface">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('description') border-error @enderror">{{ old('description', $languageTest->description) }}</textarea>
                @error('description') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2 md:max-w-xs">
                <label for="status" class="mb-2 block text-sm font-semibold text-on-surface">Status</label>
                <select id="status" name="status"
                        class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('status') border-error @enderror"
                        required>
                    <option value="tersedia" @selected(old('status', $languageTest->status) == 'tersedia')>Tersedia</option>
                    <option value="penuh" @selected(old('status', $languageTest->status) == 'penuh')>Penuh</option>
                    <option value="ditutup" @selected(old('status', $languageTest->status) == 'ditutup')>Ditutup</option>
                </select>
                @error('status') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-outline-variant pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.language-tests.index') }}"
               class="inline-flex items-center justify-center rounded-md border border-outline-variant bg-surface px-5 py-2.5 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">
                Batal
            </a>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                <span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
@endsection
