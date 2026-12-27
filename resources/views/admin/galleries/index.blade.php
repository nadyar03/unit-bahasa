@extends('layouts.admin')
@section('title', 'Galeri - Admin')
@section('page_title', 'Galeri Kegiatan')
@section('page_subtitle', 'Kelola foto galeri yang tampil di website')
@section('content')
    @if (! $tableReady)
        <div class="rounded-lg border border-warning/30 bg-warning-container px-5 py-4 text-sm text-on-warning-container"><p class="font-semibold">Tabel galeri belum tersedia di database.</p><p class="mt-1">Halaman dan formulir sudah siap. Data dapat disimpan setelah migration <code>galleries</code> dijalankan dengan persetujuan Anda (tanpa <code>migrate:fresh</code>).</p></div>
    @endif
    <section class="rounded-lg border border-outline-variant bg-surface shadow-sm">
        <div class="flex flex-col gap-4 border-b border-outline-variant p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div><h2 class="font-display text-xl font-bold text-primary">Daftar Galeri</h2><p class="mt-1 text-sm text-on-surface-variant">Kelola foto kegiatan Unit Bahasa.</p></div>
            <a href="{{ route('admin.galleries.create') }}" class="inline-flex items-center justify-center gap-2 self-start rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span><span>Tambah Foto</span></a>
        </div>
        <div class="p-5 sm:p-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @forelse ($galleries as $gallery)
                    <article class="overflow-hidden rounded-lg border border-outline-variant bg-surface-container-low/30">
                        <div class="h-44 overflow-hidden bg-surface-container text-on-surface-variant">
                            @if ($gallery->image_path)
                                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="h-full w-full object-cover" loading="lazy">
                            @else
                                <div class="flex h-full items-center justify-center"><span class="material-symbols-outlined text-[40px]" aria-hidden="true">image</span></div>
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div><h3 class="text-sm font-bold text-on-surface">{{ $gallery->title }}</h3><p class="mt-1 text-xs text-on-surface-variant">{{ $gallery->caption ?: '-' }}</p></div>
                                <span class="inline-flex items-center rounded-full {{ $gallery->is_published ? 'bg-success-container text-on-success-container' : 'bg-surface-container-high text-on-surface-variant' }} px-2.5 py-1 text-[11px] font-semibold">{{ $gallery->is_published ? 'Tampil' : 'Draft' }}</span>
                            </div>
                            <div class="mt-4 flex items-center gap-2 border-t border-outline-variant pt-3">
                                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="inline-flex flex-1 items-center justify-center gap-1 rounded-md border border-outline-variant bg-surface px-3 py-2 text-xs font-semibold text-primary"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span><span>Edit</span></a>
                                <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">@csrf @method('DELETE')<button type="submit" class="inline-flex w-full items-center justify-center gap-1 rounded-md border border-error/20 bg-error-container/30 px-3 py-2 text-xs font-semibold text-error"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span><span>Hapus</span></button></form>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-lg border border-dashed border-outline-variant p-10 text-center text-sm text-on-surface-variant"><p class="font-semibold text-on-surface">Belum ada foto galeri.</p><p class="mt-1">{{ $tableReady ? 'Klik "Tambah Foto" untuk menambahkan data.' : 'Data akan muncul setelah migration dijalankan dan data ditambahkan.' }}</p></div>
                @endforelse
            </div>
        </div>
        @if ($tableReady && $galleries instanceof \Illuminate\Pagination\LengthAwarePaginator && $galleries->hasPages())
            <div class="border-t border-outline-variant px-5 py-4">{{ $galleries->links() }}</div>
        @endif
    </section>
@endsection
