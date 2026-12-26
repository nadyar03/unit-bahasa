@extends('layouts.public')

@section('title', $service->name . ' - Unit Bahasa')
@section('meta_description', \Illuminate\Support\Str::limit($service->short_description ?: $service->description, 150))

@section('content')
    <section class="border-b border-outline-variant bg-surface-container-low/40">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <a href="{{ route('home') }}#layanan" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:underline">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Layanan</span>
            </a>
            <div class="mt-6 grid gap-8 lg:grid-cols-2 lg:items-start">
                <div class="overflow-hidden rounded-2xl border border-outline-variant bg-surface shadow-sm">
                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="h-[280px] w-full object-cover sm:h-[400px]" onerror="this.src='{{ asset('images/services/inggris.svg') }}'">
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Layanan Unit Bahasa</p>
                    <h1 class="mt-3 font-display text-3xl font-bold tracking-tight text-primary sm:text-4xl">{{ $service->name }}</h1>
                    <p class="mt-4 text-base leading-relaxed text-on-surface-variant">{{ $service->short_description }}</p>

                    <div class="mt-6 rounded-xl border border-outline-variant bg-surface p-5">
                        <dl class="space-y-3 text-sm">
                            <div class="flex items-start justify-between gap-4 border-b border-outline-variant pb-3">
                                <dt class="text-on-surface-variant">Biaya (contoh)</dt>
                                <dd class="font-semibold text-primary">{{ $service->formatted_price }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4 border-b border-outline-variant pb-3">
                                <dt class="text-on-surface-variant">Durasi / Ketentuan</dt>
                                <dd class="text-right text-on-surface">{{ $service->duration ?: '-' }}</dd>
                            </div>
                            <div class="flex items-start justify-between gap-4">
                                <dt class="text-on-surface-variant">Persyaratan</dt>
                                <dd class="text-right text-on-surface">{{ $service->requirements ?: '-' }}</dd>
                            </div>
                        </dl>
                        <p class="mt-4 text-xs text-on-surface-variant">* Biaya ditampilkan sebagai contoh (demonstrasi) dan dapat berubah. Konfirmasi tarif resmi ke Unit Bahasa.</p>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        @php
                            $wa = $setting->whatsapp ?? '';
                            $waLink = $wa ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', $wa) . '?text=' . rawurlencode('Halo Unit Bahasa, saya ingin bertanya tentang layanan: ' . $service->name) : null;
                            $email = $setting->email ?? 'unitbahasa@kampus.ac.id';
                        @endphp
                        @if($waLink)
                            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg bg-primary px-5 py-3 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span><span>Tanya via WhatsApp</span>
                            </a>
                        @endif
                        <a href="mailto:{{ $email }}?subject={{ rawurlencode('Pertanyaan Layanan: ' . $service->name) }}" class="inline-flex items-center gap-2 rounded-lg border border-outline-variant bg-surface px-5 py-3 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span><span>Kirim Email</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-surface reveal">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Deskripsi Layanan</p>
                <h2 class="mt-3 font-display text-2xl font-bold text-primary">Tentang layanan ini</h2>
                <div class="mt-4 whitespace-pre-line text-base leading-relaxed text-on-surface-variant">{{ $service->description ?: $service->short_description }}</div>
            </div>

            @if($otherServices->count())
                <div class="mt-14 border-t border-outline-variant pt-10">
                    <div class="flex items-end justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Layanan Lainnya</p>
                            <h3 class="mt-2 font-display text-2xl font-bold text-primary">Lihat layanan lain</h3>
                        </div>
                        <a href="{{ route('home') }}#layanan" class="text-sm font-semibold text-primary hover:underline">Lihat semua</a>
                    </div>
                    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($otherServices as $other)
                            <article class="overflow-hidden rounded-xl border border-outline-variant bg-surface shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                                <img src="{{ $other->image_url }}" alt="{{ $other->name }}" class="h-44 w-full object-cover bg-surface-container-low" loading="lazy" onerror="this.src='{{ asset('images/services/inggris.svg') }}'">
                                <div class="p-5">
                                    <h4 class="font-display text-lg font-semibold text-on-surface">{{ $other->name }}</h4>
                                    <p class="mt-2 text-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($other->short_description, 90) }}</p>
                                    <p class="mt-3 text-sm font-semibold text-primary">{{ $other->formatted_price }}</p>
                                    <a href="{{ route('services.show', $other) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline">Lihat detail <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
