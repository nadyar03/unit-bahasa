@extends('layouts.public')

@section('title', 'Berita & Pengumuman - Unit Bahasa')
@section('meta_description', 'Daftar berita dan pengumuman terbaru Unit Bahasa.')

@section('content')
    <section class="border-b border-outline-variant bg-surface-container-low/40">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <a href="{{ route('home') }}#berita" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Beranda</span>
            </a>
            <div class="mt-5 max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Informasi</p>
                <h1 class="mt-3 font-display text-3xl font-bold tracking-tight text-primary sm:text-4xl">Berita &amp; Pengumuman</h1>
                <p class="mt-4 text-base leading-relaxed text-on-surface-variant">Informasi terbaru seputar kegiatan, layanan, dan pengumuman Unit Bahasa.</p>
            </div>

            <div class="mt-8 rounded-xl border border-outline-variant bg-surface p-4 shadow-sm sm:p-5">
                <form method="GET" action="{{ route('news.index') }}" class="flex flex-col gap-3 md:flex-row md:items-end">
                    <div class="flex-1">
                        <label for="q" class="mb-2 block text-sm font-semibold text-on-surface">Cari berita/pengumuman</label>
                        <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau isi..." class="w-full rounded-lg border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                    </div>
                    <div class="md:w-52">
                        <label for="type" class="mb-2 block text-sm font-semibold text-on-surface">Kategori</label>
                        <select id="type" name="type" class="w-full rounded-lg border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                            <option value="">Semua</option>
                            <option value="berita" @selected($type === 'berita')>Berita</option>
                            <option value="pengumuman" @selected($type === 'pengumuman')>Pengumuman</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-5 py-3 text-sm font-semibold text-on-primary transition hover:bg-primary-container">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span><span>Cari</span>
                        </button>
                        @if($search || $type)
                            <a href="{{ route('news.index') }}" class="inline-flex items-center justify-center rounded-lg border border-outline-variant bg-surface px-4 py-3 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            @if($search || $type)
                <p class="mb-6 text-sm text-on-surface-variant">
                    Menampilkan hasil
                    @if($search) untuk <span class="font-semibold text-on-surface">"{{ $search }}"</span>@endif
                    @if($type) pada kategori <span class="font-semibold text-on-surface">{{ $type === 'pengumuman' ? 'Pengumuman' : 'Berita' }}</span>@endif.
                </p>
            @endif

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse($posts as $post)
                    <article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
                        <a href="{{ route('news.show', $post) }}" class="block">
                            @if($post->cover_url)
                                <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="h-52 w-full object-cover bg-surface-container-low" loading="lazy">
                            @else
                                <div class="flex h-52 items-center justify-center bg-surface-container-low text-primary">
                                    <span class="material-symbols-outlined text-[44px]" aria-hidden="true">article</span>
                                </div>
                            @endif
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
                                <span class="rounded-full bg-secondary-container px-2.5 py-1 font-semibold text-primary">{{ $post->type_label }}</span>
                                <span>{{ optional($post->published_at)->translatedFormat('d F Y') ?? '-' }}</span>
                            </div>
                            <h2 class="mt-3 font-display text-xl font-semibold leading-snug text-on-surface">
                                <a href="{{ route('news.show', $post) }}" class="transition hover:text-primary">{{ $post->title }}</a>
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-on-surface-variant">{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->content), 140) }}</p>
                            <div class="mt-5 border-t border-outline-variant pt-4">
                                <a href="{{ route('news.show', $post) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary transition hover:gap-2">
                                    <span>Baca selengkapnya</span>
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-outline-variant bg-surface-container-low/30 p-10 text-center">
                        <span class="material-symbols-outlined text-[40px] text-primary/50" aria-hidden="true">campaign</span>
                        <p class="mt-3 text-sm font-semibold text-on-surface">Belum ada berita atau pengumuman.</p>
                        <p class="mt-1 text-sm text-on-surface-variant">
                            @if($search || $type)
                                Coba ubah kata kunci atau filter kategori.
                            @else
                                Informasi terbaru akan ditampilkan di sini.
                            @endif
                        </p>
                    </div>
                @endforelse
            </div>

            @if($posts instanceof \Illuminate\Pagination\LengthAwarePaginator && $posts->hasPages())
                <div class="mt-10">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
