@extends('layouts.admin')
@section('title', 'Tambah Fasilitas - Admin')
@section('page_title', 'Tambah Fasilitas')
@section('page_subtitle', 'Tambahkan data fasilitas baru')
@section('content')
    <div class="mb-2"><a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:text-primary-container"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Kembali ke Daftar Fasilitas</span></a></div>
    @if (! $tableReady)
        <div class="mb-4 rounded-lg border border-warning/30 bg-warning-container px-5 py-4 text-sm text-on-warning-container"><p class="font-semibold">Tabel fasilitas belum tersedia.</p><p class="mt-1">Formulir siap digunakan setelah migration <code>facilities</code> dijalankan dengan persetujuan Anda.</p></div>
    @endif
    <form action="{{ route('admin.facilities.store') }}" method="POST" enctype="multipart/form-data" class="rounded-lg border border-outline-variant bg-surface p-6 shadow-sm md:p-8">
        @csrf
        <div class="flex flex-col gap-1 border-b border-outline-variant pb-5"><h2 class="font-display text-xl font-bold text-primary">Informasi Fasilitas</h2><p class="text-sm text-on-surface-variant">Lengkapi data fasilitas Unit Bahasa.</p></div>
        <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2"><label for="name" class="mb-2 block text-sm font-semibold text-on-surface">Nama Fasilitas</label><input id="name" type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('name') border-error @enderror">@error('name')<p class="mt-1.5 text-sm text-error">{{ $message }}</p>@enderror</div>
            <div class="md:col-span-2"><label for="description" class="mb-2 block text-sm font-semibold text-on-surface">Deskripsi</label><textarea id="description" name="description" rows="4" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('description') border-error @enderror">{{ old('description') }}</textarea>@error('description')<p class="mt-1.5 text-sm text-error">{{ $message }}</p>@enderror</div>
            <div><label for="sort_order" class="mb-2 block text-sm font-semibold text-on-surface">Urutan Tampil</label><input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', 0) }}" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('sort_order') border-error @enderror">@error('sort_order')<p class="mt-1.5 text-sm text-error">{{ $message }}</p>@enderror</div>
            <div class="flex items-end pb-3"><label class="inline-flex items-center gap-3 text-sm font-semibold text-on-surface"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', true)) class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary/30"><span>Aktif (tampil di publik)</span></label></div>
            <div class="md:col-span-2"><label for="image" class="mb-2 block text-sm font-semibold text-on-surface">Gambar (opsional)</label><input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="block w-full rounded-md border border-outline-variant bg-surface px-4 py-2.5 text-sm text-on-surface file:mr-4 file:rounded-md file:border-0 file:bg-secondary-container file:px-4 file:py-2 file:text-sm file:font-semibold file:text-primary"><p class="mt-1.5 text-xs text-on-surface-variant">JPG/PNG/WEBP, maks. 2MB. Disimpan ke Supabase Storage.</p>@error('image')<p class="mt-1.5 text-sm text-error">{{ $message }}</p>@enderror</div>
        </div>
        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-outline-variant pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center rounded-md border border-outline-variant bg-surface px-5 py-2.5 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container {{ ! $tableReady ? 'opacity-60 cursor-not-allowed' : '' }}" {{ ! $tableReady ? 'disabled' : '' }}><span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span><span>Simpan Fasilitas</span></button>
        </div>
    </form>
@endsection
