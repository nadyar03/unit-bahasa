@extends('layouts.public')

@section('title', $post->title . ' - Unit Bahasa')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->content), 150))

@section('content')
    <section class="border-b border-outline-variant bg-surface-container-low/40">
        <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Berita &amp; Pengumuman</span>
            </a>

            <div class="mt-6">
                <div class="flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">
                    <span class="rounded-full bg-secondary-container px-2.5 py-1 font-semibold text-primary">{{ $post->type_label }}</span>
                    <span>{{ optional($post->published_at)->translatedFormat('d F Y') ?? '-' }}</span>
                </div>
                <h1 class="mt-4 font-display text-3xl font-bold leading-tight tracking-tight text-primary sm:text-4xl">{{ $post->title }}</h1>
                @if($post->excerpt)
                    <p class="mt-4 text-base leading-relaxed text-on-surface-variant">{{ $post->excerpt }}</p>
                @endif
            </div>
        </div>
    </section>

    <section class="bg-surface">
        <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            @if($post->cover_url)
                <div class="overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-low shadow-sm">
                    <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="max-h-[460px] w-full object-cover">
                </div>
            @endif

            <article class="prose prose-stone mt-8 max-w-none">
                <div class="whitespace-pre-line text-base leading-8 text-on-surface">
                    {{ $post->content ?: 'Konten belum tersedia.' }}
                </div>
            </article>

            <div class="mt-10 flex flex-wrap items-center gap-3 border-t border-outline-variant pt-6">
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-2 rounded-lg border border-outline-variant bg-surface px-4 py-2.5 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">list</span>
                    <span>Semua Berita</span>
                </a>
                <a href="{{ route('home') }}#kontak" class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">support_agent</span>
                    <span>Hubungi Unit Bahasa</span>
                </a>
            </div>
        </div>
    </section>

    @if($relatedPosts->count())
        <section class="border-t border-outline-variant bg-surface-container-low/40">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Informasi Lainnya</p>
                        <h2 class="mt-2 font-display text-2xl font-bold text-primary">Berita &amp; pengumuman lain</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="text-sm font-semibold text-primary hover:underline">Lihat semua</a>
                </div>
                <div class="mt-6 grid gap-6 md:grid-cols-3">
                    @foreach($relatedPosts as $item)
                        <article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <a href="{{ route('news.show', $item) }}" class="block">
                                @if($item->cover_url)
                                    <img src="{{ $item->cover_url }}" alt="{{ $item->title }}" class="h-44 w-full object-cover bg-surface-container-low" loading="lazy">
                                @else
                                    <div class="flex h-44 items-center justify-center bg-surface-container-low text-primary"><span class="material-symbols-outlined text-[36px]" aria-hidden="true">article</span></div>
                                @endif
                            </a>
                            <div class="p-5">
                                <div class="flex items-center gap-2 text-xs text-on-surface-variant">
                                    <span class="rounded-full bg-secondary-container px-2 py-0.5 font-semibold text-primary">{{ $item->type_label }}</span>
                                    <span>{{ optional($item->published_at)->translatedFormat('d M Y') ?? '-' }}</span>
                                </div>
                                <h3 class="mt-3 font-display text-lg font-semibold text-on-surface">
                                    <a href="{{ route('news.show', $item) }}" class="hover:text-primary">{{ $item->title }}</a>
                                </h3>
                                <a href="{{ route('news.show', $item) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline">Baca selengkapnya <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
