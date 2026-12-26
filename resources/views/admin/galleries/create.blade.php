@extends('layouts.admin')
@section('title', 'Tambah Foto Galeri - Admin')
@section('page_title', 'Tambah Foto Galeri')
@section('page_subtitle', 'Unggah foto kegiatan Unit Bahasa')
@section('content')
    <div class="mb-2"><a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:text-primary-container"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Kembali ke Galeri</span></a></div>
    @if (! $tableReady)
        <div class="mb-4 rounded-lg border border-warning/30 bg-warning-container px-5 py-4 text-sm text-on-warning-container"><p class="font-semibold">Tabel galeri belum tersedia.</p><p class="mt-1">Formulir siap digunakan setelah migration <code>galleries</code> dijalankan dengan persetujuan Anda.</p></div>
    @endif
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="rounded-lg border border-outline-variant bg-surface p-6 shadow-sm md:p-8">
        @csrf
        <div class="flex flex-col gap-1 border-b border-outline-variant pb-5"><h2 class="font-display text-xl font-bold text-primary">Informasi Foto</h2><p class="text-sm text-on-surface-variant">Unggah foto dan beri keterangan.</p></div>
        <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2"><label for="title" class="mb-2 block text-sm font-semibold text-on-surface">Judul Foto</label><input id="title" type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('title') border-error @enderror">@error('title')<p class="mt-1.5 text-sm text-error">{{ $message }}</p>@enderror</div>
            <div class="md:col-span-2"><label for="caption" class="mb-2 block text-sm font-semibold text-on-surface">Keterangan (opsional)</label><textarea id="caption" name="caption" rows="3" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('caption') border-error @enderror">{{ old('caption') }}</textarea>@error('caption')<p class="mt-1.5 text-sm text-error">{{ $message }}</p>@enderror</div>
            <div><label for="sort_order" class="mb-2 block text-sm font-semibold text-on-surface">Urutan Tampil</label><input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', 0) }}" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('sort_order') border-error @enderror">@error('sort_order')<p class="mt-1.5 text-sm text-error">{{ $message }}</p>@enderror</div>
            <div class="flex items-end pb-3"><label class="inline-flex items-center gap-3 text-sm font-semibold text-on-surface"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', true)) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary/30"><span>Tampilkan di publik</span></label></div>
            <div class="md:col-span-2"><label for="image" class="mb-2 block text-sm font-semibold text-on-surface">File Foto</label><input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $tableReady ? 'required' : '' }} class="block w-full rounded-md border border-outline-variant bg-surface px-4 py-2.5 text-sm text-on-surface file:mr-4 file:rounded-md file:border-0 file:bg-secondary-container file:px-4 file:py-2 file:text-sm file:font-semibold file:text-primary"><p class="mt-1.5 text-xs text-on-surface-variant">JPG/PNG/WEBP, maks. 2MB. Disimpan ke Supabase Storage.</p>@error('image')<p class="mt-1.5 text-sm text-error">{{ $message }}</p>@enderror</div>
        </div>
        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-outline-variant pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center justify-center rounded-md border border-outline-variant bg-surface px-5 py-2.5 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container {{ ! $tableReady ? 'opacity-60 cursor-not-allowed' : '' }}" {{ ! $tableReady ? 'disabled' : '' }}><span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span><span>Simpan Foto</span></button>
        </div>
    </form>
@endsection
