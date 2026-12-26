@extends('layouts.admin')

@section('title', 'Tambah Tarif Tes - Admin')
@section('page_title', 'Tambah Tarif Tes')
@section('page_subtitle', 'Masukkan informasi tarif layanan tes bahasa')

@section('content')
    <div class="mb-2">
        <a href="{{ route('admin.test-fees.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:text-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Tarif</span>
        </a>
    </div>

    <form action="{{ route('admin.test-fees.store') }}" method="POST" class="rounded-lg border border-outline-variant bg-surface p-6 shadow-sm md:p-8">
        @csrf

        <div class="flex flex-col gap-1 border-b border-outline-variant pb-5">
            <h2 class="font-display text-xl font-bold text-primary">Informasi Tarif Tes</h2>
            <p class="text-sm text-on-surface-variant">Lengkapi rincian tarif layanan tes bahasa.</p>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="test_name" class="mb-2 block text-sm font-semibold text-on-surface">Nama Tes</label>
                <input id="test_name" type="text" name="test_name" value="{{ old('test_name') }}" placeholder="Contoh: TOEFL ITP"
                       class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('test_name') border-error @enderror" required>
                @error('test_name') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-semibold text-on-surface">Keterangan</label>
                <textarea id="description" name="description" rows="4" placeholder="Masukkan keterangan tarif tes"
                          class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('description') border-error @enderror">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="fee" class="mb-2 block text-sm font-semibold text-on-surface">Tarif (Rupiah)</label>
                <input id="fee" type="number" name="fee" value="{{ old('fee') }}" min="0" step="1000" placeholder="Contoh: 150000"
                       class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface placeholder:text-on-surface-variant/60 focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('fee') border-error @enderror" required>
                @error('fee') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="status" class="mb-2 block text-sm font-semibold text-on-surface">Status</label>
                <select id="status" name="status" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('status') border-error @enderror" required>
                    <option value="aktif" @selected(old('status', 'aktif') == 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status') == 'nonaktif')>Nonaktif</option>
                </select>
                @error('status') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-outline-variant pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.test-fees.index') }}" class="inline-flex items-center justify-center rounded-md border border-outline-variant bg-surface px-5 py-2.5 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span><span>Simpan Tarif</span>
            </button>
        </div>
    </form>
@endsection
