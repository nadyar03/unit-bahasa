@extends('layouts.admin')
@section('title', 'Berita & Pengumuman - Admin')
@section('page_title', 'Berita & Pengumuman')
@section('page_subtitle', 'Kelola konten berita dan pengumuman website')
@section('content')
    @if (! $tableReady)
        <div class="rounded-lg border border-warning/30 bg-warning-container px-5 py-4 text-sm text-on-warning-container">
            <p class="font-semibold">Tabel berita/pengumuman belum tersedia di database.</p>
            <p class="mt-1">Halaman dan formulir sudah siap. Data dapat disimpan setelah migration <code>posts</code> dijalankan dengan persetujuan Anda (tanpa <code>migrate:fresh</code>).</p>
        </div>
    @endif
    <section class="rounded-lg border border-outline-variant bg-surface shadow-sm">
        <div class="flex flex-col gap-4 border-b border-outline-variant p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <h2 class="font-display text-xl font-bold text-primary">Daftar Berita & Pengumuman</h2>
                <p class="mt-1 text-sm text-on-surface-variant">Satu modul untuk dua jenis konten: berita dan pengumuman.</p>
            </div>
            <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center justify-center gap-2 self-start rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span><span>Tambah Konten</span></a>
        </div>
        <div class="border-b border-outline-variant px-5 py-4">
            <form method="GET" action="{{ route('admin.posts.index') }}" class="flex flex-col gap-3 md:flex-row md:items-end">
                <div class="flex-1">
                    <label for="q" class="mb-1.5 block text-xs font-semibold text-on-surface-variant">Cari judul/ringkasan</label>
                    <input id="q" type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari konten..." class="w-full rounded-md border border-outline-variant bg-surface px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                </div>
                <div class="md:w-44">
                    <label for="type" class="mb-1.5 block text-xs font-semibold text-on-surface-variant">Kategori</label>
                    <select id="type" name="type" class="w-full rounded-md border border-outline-variant bg-surface px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        <option value="">Semua</option>
                        <option value="berita" @selected(($type ?? '') === 'berita')>Berita</option>
                        <option value="pengumuman" @selected(($type ?? '') === 'pengumuman')>Pengumuman</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-container">Filter</button>
                    @if(($search ?? '') !== '' || ($type ?? '') !== '')
                        <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center justify-center rounded-md border border-outline-variant px-4 py-2.5 text-sm font-semibold text-on-surface hover:bg-surface-container-low">Reset</a>
                    @endif
                </div>
            </form>
        </div>
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[820px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-container-low">
                    <tr>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Judul</th>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Jenis</th>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Status</th>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Tanggal</th>
                        <th class="px-5 py-3.5 text-right text-sm font-semibold text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($posts as $post)
                        <tr class="transition-colors hover:bg-surface-container-low/60">
                            <td class="px-5 py-4 text-sm font-semibold text-on-surface">{{ $post->title }}</td>
                            <td class="px-5 py-4"><span class="inline-flex items-center rounded-full {{ $post->type === 'pengumuman' ? 'bg-warning-container text-on-warning-container' : 'bg-secondary-container text-primary' }} px-2.5 py-1 text-xs font-semibold">{{ ucfirst($post->type) }}</span></td>
                            <td class="px-5 py-4">
                                @if ($post->is_published)
                                    <span class="inline-flex items-center rounded-full bg-success-container px-2.5 py-1 text-xs font-semibold text-on-success-container">Terbit</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-surface-container-high px-2.5 py-1 text-xs font-semibold text-on-surface-variant">Draft</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-sm text-on-surface-variant tabular-nums">{{ $post->published_at ? $post->published_at->format('d M Y') : '-' }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex items-center gap-1 rounded-md border border-outline-variant px-3 py-1.5 text-xs font-semibold text-primary transition hover:bg-surface-container-low"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span><span>Edit</span></a>
                                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus konten ini?')">@csrf @method('DELETE')<button type="submit" class="inline-flex items-center gap-1 rounded-md border border-error/20 bg-error-container/30 px-3 py-1.5 text-xs font-semibold text-error transition hover:bg-error-container"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span><span>Hapus</span></button></form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-on-surface-variant"><p class="font-semibold text-on-surface">Belum ada konten berita/pengumuman.</p><p class="mt-1">{{ $tableReady ? 'Klik "Tambah Konten" untuk menambahkan data.' : 'Data akan muncul setelah migration dijalankan dan data ditambahkan.' }}</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col gap-3 p-4 md:hidden">
            @forelse ($posts as $post)
                <article class="rounded-lg border border-outline-variant bg-surface-container-low/30 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div><p class="text-[11px] font-semibold text-on-surface-variant">{{ ucfirst($post->type) }}</p><h3 class="mt-1 text-sm font-bold text-on-surface">{{ $post->title }}</h3><p class="mt-1 text-xs text-on-surface-variant">{{ $post->published_at ? $post->published_at->format('d M Y') : 'Draft' }}</p></div>
                        <span class="inline-flex items-center rounded-full {{ $post->is_published ? 'bg-success-container text-on-success-container' : 'bg-surface-container-high text-on-surface-variant' }} px-2.5 py-1 text-[11px] font-semibold">{{ $post->is_published ? 'Terbit' : 'Draft' }}</span>
                    </div>
                    <div class="mt-4 flex items-center gap-2 border-t border-outline-variant pt-3">
                        <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex flex-1 items-center justify-center gap-1 rounded-md border border-outline-variant bg-surface px-3 py-2 text-xs font-semibold text-primary"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span><span>Edit</span></a>
                        <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus konten ini?')">@csrf @method('DELETE')<button type="submit" class="inline-flex w-full items-center justify-center gap-1 rounded-md border border-error/20 bg-error-container/30 px-3 py-2 text-xs font-semibold text-error"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span><span>Hapus</span></button></form>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-outline-variant p-8 text-center text-sm text-on-surface-variant">Belum ada konten.</div>
            @endforelse
        </div>
        @if ($tableReady && $posts instanceof \Illuminate\Pagination\LengthAwarePaginator && $posts->hasPages())
            <div class="border-t border-outline-variant px-5 py-4">{{ $posts->links() }}</div>
        @endif
    </section>
@endsection
