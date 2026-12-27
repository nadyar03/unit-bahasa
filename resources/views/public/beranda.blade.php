@extends('layouts.public')

@section('title', 'Unit Bahasa | Portal Resmi Layanan Bahasa')
@section('meta_description', 'Portal resmi Unit Bahasa: informasi layanan tes, jadwal, tarif, berita, dan kontak layanan bahasa.')

@php
    $siteName = $setting->site_name ?? 'Unit Bahasa';
    $tagline = $setting->tagline ?? 'Pusat Layanan Bahasa';
    $email = $setting->email ?? 'unitbahasa@kampus.ac.id';
    $phone = $setting->phone ?? '-';
    $whatsapp = $setting->whatsapp ?? '';
    $waLink = $whatsapp ? 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsapp) : null;
    $address = $setting->address ?? 'Alamat kampus (informasi lengkap tersedia di Unit Bahasa).';
    $mapsUrl = $setting->maps_url ?? 'https://www.google.com/maps';
    $heroImage = $setting?->hero_image_url ?: asset('images/hero/hero-campus.jpg');

    $serviceList = $services ?? collect();
    $usingDemoServices = false;
    $activeServiceCount = $serviceList->where('is_active', true)->count() ?: $serviceList->count();
@endphp

@section('content')
    {{-- HERO --}}
    <section id="beranda" class="relative overflow-hidden border-b border-outline-variant/70 bg-surface">
        <div class="pointer-events-none absolute inset-0">
            <div class="hero-float-slow absolute -left-20 -top-24 h-72 w-72 rounded-full bg-[#55B8B0]/14 blur-3xl"></div>
            <div class="hero-float absolute right-0 top-8 h-80 w-80 rounded-full bg-[#F2B66D]/18 blur-3xl"></div>
            <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-background to-transparent"></div>
        </div>
        <div class="relative mx-auto grid max-w-7xl gap-10 px-4 pb-14 pt-6 sm:px-6 lg:grid-cols-2 lg:items-center lg:gap-14 lg:px-8 lg:pb-20 lg:pt-10">
            <div class="max-w-2xl">
                <p class="hero-enter inline-flex items-center gap-2 rounded-full border border-secondary/20 bg-white/85 px-4 py-2 text-[11px] font-bold tracking-[0.16em] text-secondary shadow-sm backdrop-blur">
                    <span class="inline-block h-1.5 w-1.5 rounded-full bg-[#55B8B0]"></span>
                    PUSAT LAYANAN BAHASA KAMPUS
                </p>
                <h1 class="hero-enter hero-enter-delay-1 mt-6 font-display text-4xl font-extrabold leading-[1.08] tracking-tight text-primary sm:text-5xl lg:text-[3.55rem]">
                    Tingkatkan kemampuan <span class="text-secondary">bahasa</span> dengan layanan yang terpercaya.
                </h1>
                <p class="hero-enter hero-enter-delay-2 mt-5 max-w-xl text-base leading-relaxed text-on-surface-variant sm:text-lg">
                    {{ $setting?->hero_subtitle ?: 'Akses informasi tes, jadwal, tarif, kursus, dan penerjemahan secara mudah dalam satu portal.' }}
                </p>
                <div class="hero-enter hero-enter-delay-3 mt-8 flex flex-wrap items-center gap-3">
                    <a href="#layanan" class="btn-primary">
                        <span>Lihat Layanan</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="#jadwal" class="btn-secondary">
                        <span class="material-symbols-outlined text-[18px] text-secondary" aria-hidden="true">calendar_month</span>
                        <span>Cek Jadwal Tes</span>
                    </a>
                </div>

                <div class="hero-enter hero-enter-delay-4 mt-10 grid grid-cols-3 gap-3 sm:gap-5">
                    <div class="rounded-2xl border border-outline-variant/80 bg-white/80 p-4 shadow-sm">
                        <p class="font-display text-2xl font-extrabold text-primary sm:text-3xl">{{ $activeServiceCount }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-on-surface-variant sm:text-sm">Layanan aktif</p>
                    </div>
                    <div class="rounded-2xl border border-outline-variant/80 bg-white/80 p-4 shadow-sm">
                        <p class="font-display text-2xl font-extrabold text-primary sm:text-3xl">{{ $languageTests->count() }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-on-surface-variant sm:text-sm">Jadwal tersedia</p>
                    </div>
                    <div class="rounded-2xl border border-outline-variant/80 bg-white/80 p-4 shadow-sm">
                        <p class="font-display text-2xl font-extrabold text-primary sm:text-3xl">{{ $testTariffs->count() }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-on-surface-variant sm:text-sm">Info tarif tes</p>
                    </div>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -inset-3 -z-10 rounded-[2rem] bg-gradient-to-br from-[#176B87]/12 via-[#55B8B0]/10 to-[#F2B66D]/18 blur-xl"></div>
                <div class="group overflow-hidden rounded-[2rem] border border-white/70 bg-surface shadow-[0_25px_60px_-28px_rgba(18,59,99,0.45)] ring-1 ring-outline-variant/50">
                    <div class="relative overflow-hidden">
                        <img src="{{ $heroImage }}" alt="Mahasiswa belajar bahasa di lingkungan akademik" class="h-[320px] w-full object-cover transition duration-700 ease-out group-hover:scale-[1.03] sm:h-[430px] lg:h-[520px]" loading="eager" fetchpriority="high">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/35 via-transparent to-transparent"></div>
                    </div>
                </div>
                <div class="mt-4 flex items-center gap-3 rounded-2xl border border-outline-variant/80 bg-white/90 p-4 shadow-sm backdrop-blur">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-secondary-container text-secondary">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">support_agent</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-on-surface">Butuh bantuan pendaftaran?</p>
                        <p class="mt-0.5 text-xs leading-relaxed text-on-surface-variant">Hubungi tim Unit Bahasa untuk informasi layanan dan jadwal.</p>
                    </div>
                    <a href="#kontak" class="hidden shrink-0 items-center gap-1 rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container sm:inline-flex">
                        Kontak
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- PROFIL --}}
    <section id="profil" class="border-b border-outline-variant bg-surface reveal">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-20">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Profil Unit Bahasa</p>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-primary sm:text-4xl">Mendukung kompetensi bahasa civitas akademika</h2>
                <p class="mt-5 text-base leading-relaxed text-on-surface-variant">
                    {{ $setting?->about_text ?: 'Unit Bahasa menyediakan layanan pengujian, kursus, penerjemahan, dan pelatihan bahasa untuk mendukung kebutuhan akademik maupun profesional. Informasi layanan disajikan secara transparan agar mudah diakses oleh mahasiswa dan masyarakat umum.' }}
                </p>
                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-outline-variant bg-surface-container-low p-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-md bg-secondary-container text-primary"><span class="material-symbols-outlined" aria-hidden="true">visibility</span></div>
                        <h3 class="mt-4 font-display text-lg font-semibold text-on-surface">Visi</h3>
                        <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">Menjadi pusat layanan bahasa yang profesional, terpercaya, dan mendukung pengembangan kompetensi bahasa.</p>
                    </div>
                    <div class="rounded-xl border border-outline-variant bg-surface-container-low p-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-md bg-secondary-container text-primary"><span class="material-symbols-outlined" aria-hidden="true">flag</span></div>
                        <h3 class="mt-4 font-display text-lg font-semibold text-on-surface">Misi</h3>
                        <div class="mt-2 text-sm leading-relaxed text-on-surface-variant">
                            <ul class="list-disc space-y-1 pl-4">
                                <li>Menyelenggarakan layanan tes dan pelatihan bahasa berkualitas.</li>
                                <li>Memberikan layanan yang ramah, cepat, dan informatif.</li>
                                <li>Mendukung pengembangan kompetensi bahasa akademik dan profesional.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-outline-variant bg-surface p-5 transition hover:shadow-sm">
                    <span class="material-symbols-outlined text-primary" aria-hidden="true">schedule</span>
                    <p class="mt-3 text-sm font-semibold text-on-surface">Jam Layanan</p>
                    <p class="mt-1 text-sm text-on-surface-variant">Senin – Jumat<br>08.00 – 16.00 WIB</p>
                </div>
                <div class="rounded-xl border border-outline-variant bg-surface p-5 transition hover:shadow-sm">
                    <span class="material-symbols-outlined text-primary" aria-hidden="true">groups</span>
                    <p class="mt-3 text-sm font-semibold text-on-surface">Peserta</p>
                    <p class="mt-1 text-sm text-on-surface-variant">Mahasiswa, dosen, staf, dan masyarakat umum.</p>
                </div>
                <div class="rounded-xl border border-outline-variant bg-surface p-5 transition hover:shadow-sm">
                    <span class="material-symbols-outlined text-primary" aria-hidden="true">workspace_premium</span>
                    <p class="mt-3 text-sm font-semibold text-on-surface">Layanan Terstandar</p>
                    <p class="mt-1 text-sm text-on-surface-variant">Prosedur tes dan layanan dikelola secara tertib dan jelas.</p>
                </div>
                <div class="rounded-xl border border-outline-variant bg-surface p-5 transition hover:shadow-sm">
                    <span class="material-symbols-outlined text-primary" aria-hidden="true">support_agent</span>
                    <p class="mt-3 text-sm font-semibold text-on-surface">Informasi Mudah Diakses</p>
                    <p class="mt-1 text-sm text-on-surface-variant">Jadwal, tarif, dan ketentuan dapat dicek melalui portal ini.</p>
                </div>
                <div class="sm:col-span-2 rounded-xl border border-secondary-container bg-surface-container-low p-6">
                    <p class="text-sm font-semibold text-primary">Catatan layanan</p>
                    <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">Untuk pendaftaran atau pertanyaan layanan, silakan hubungi kontak resmi Unit Bahasa. Jadwal dan kuota mengikuti ketersediaan pada halaman jadwal.</p>
                    <a href="#kontak" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:gap-3">Hubungi Unit Bahasa <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                </div>
            </div>
        </div>
    </section>

    {{-- LAYANAN --}}
    <section id="layanan" class="border-b border-outline-variant bg-surface-container-low/40 reveal">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Layanan Unit Bahasa</p>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-primary sm:text-4xl">Pilih layanan yang Anda butuhkan</h2>
                <p class="mt-4 text-base leading-relaxed text-on-surface-variant">Layanan bahasa untuk kebutuhan tes, kursus, penerjemahan, pelatihan, dan konsultasi.</p>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($serviceList as $service)
                    @php
                        $isActive = $service->is_active ?? true;
                        $waText = rawurlencode('Halo Unit Bahasa, saya ingin bertanya tentang layanan: ' . $service->name);
                        $contactLink = $waLink ? $waLink . '?text=' . $waText : '#kontak';
                        $detailPayload = e(json_encode([
                            'name' => $service->name,
                            'description' => $service->description ?? $service->short_description,
                            'price' => $service->formatted_price ?? '-',
                            'duration' => $service->duration ?? '',
                            'requirements' => $service->requirements ?? '',
                            'image' => $service->image_url,
                            'contact' => $contactLink,
                        ]));
                    @endphp
                    <article class="interactive-card group flex h-full flex-col overflow-hidden rounded-2xl border border-outline-variant bg-surface shadow-sm">
                        <div class="relative aspect-[4/3] overflow-hidden bg-surface-container-low">
                            <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy" onerror="this.src='{{ asset('images/services/inggris.svg') }}'">
                            <div class="absolute left-3 top-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[11px] font-semibold {{ $isActive ? 'bg-success-container text-on-success-container' : 'bg-surface-container-high text-on-surface-variant' }}">
                                    {{ $isActive ? 'Tersedia' : 'Tidak aktif' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="font-display text-xl font-semibold text-on-surface">{{ $service->name }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">{{ $service->short_description }}</p>
                            <dl class="mt-4 space-y-2 text-sm">
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="text-on-surface-variant">Biaya</dt>
                                    <dd class="font-semibold text-primary">{{ $service->formatted_price }}</dd>
                                </div>
                                <div class="flex items-start justify-between gap-3">
                                    <dt class="text-on-surface-variant">Durasi/Ketentuan</dt>
                                    <dd class="text-right text-on-surface">{{ $service->duration ?: '-' }}</dd>
                                </div>
                            </dl>
                            <p class="mt-3 text-xs leading-relaxed text-on-surface-variant">{{ \Illuminate\Support\Str::limit($service->description ?? '', 110) }}</p>
                            <div class="mt-5 flex items-center gap-2 border-t border-outline-variant pt-4">
                                @if(!$usingDemoServices && isset($service->slug) && isset($service->id))
                                    <a href="{{ route('services.show', $service) }}" class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-primary px-3 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">
                                        <span>Detail</span>
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                    </a>
                                @else
                                    <button type="button" data-service-detail="{{ $detailPayload }}" class="service-detail-btn inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-primary px-3 py-2.5 text-sm font-semibold text-on-primary transition hover:bg-primary-container">
                                        <span>Detail</span>
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                    </button>
                                @endif
                                <a href="{{ $contactLink }}" @if($waLink) target="_blank" rel="noopener" @endif class="inline-flex items-center justify-center rounded-lg border border-outline-variant bg-surface px-3 py-2.5 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low" aria-label="Tanya layanan {{ $service->name }}">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- MODAL DETAIL LAYANAN (untuk data demo/fallback) --}}
    <div id="serviceModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-[#49392f]/45 p-4" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Detail layanan">
        <div class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-outline-variant bg-surface shadow-xl">
            <div class="flex items-start justify-between gap-4 border-b border-outline-variant p-5">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-primary">Detail Layanan</p>
                    <h3 id="modalServiceName" class="mt-2 font-display text-2xl font-bold text-on-surface"></h3>
                </div>
                <button type="button" id="closeServiceModal" class="rounded-md border border-outline-variant p-2 text-on-surface-variant hover:bg-surface-container-low" aria-label="Tutup detail">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="grid gap-5 p-5 sm:grid-cols-2">
                <img id="modalServiceImage" src="" alt="" class="h-56 w-full rounded-xl border border-outline-variant bg-surface-container-low object-cover">
                <div>
                    <p id="modalServicePrice" class="text-lg font-bold text-primary"></p>
                    <p id="modalServiceDuration" class="mt-1 text-sm text-on-surface-variant"></p>
                    <p id="modalServiceRequirements" class="mt-3 text-sm text-on-surface-variant"></p>
                    <div class="mt-4 rounded-lg bg-surface-container-low p-4 text-sm leading-relaxed text-on-surface-variant" id="modalServiceDescription"></div>
                    <p class="mt-3 text-xs text-on-surface-variant">* Untuk konfirmasi tarif dan ketersediaan terbaru, silakan hubungi Unit Bahasa.</p>
                    <a id="modalServiceContact" href="#kontak" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary hover:bg-primary-container">Tanya Layanan Ini</a>
                </div>
            </div>
        </div>
    </div>

    {{-- JADWAL TES --}}
    <section id="jadwal" class="border-b border-outline-variant/70 bg-background reveal">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="section-kicker"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">calendar_month</span>Jadwal Tes</p>
                    <h2 class="section-title">Jadwal tes bahasa yang tersedia</h2>
                    <p class="section-lead">Pantau jadwal tes terbaru, kuota peserta, dan lokasi pelaksanaan sebelum melakukan pendaftaran.</p>
                </div>
                <a href="#kontak" class="inline-flex w-fit items-center gap-2 rounded-xl border border-outline-variant bg-surface px-4 py-2.5 text-sm font-semibold text-primary transition hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">support_agent</span>
                    <span>Tanya Pendaftaran</span>
                </a>
            </div>
            <p id="tariffFallbackMsg" class="mt-4 hidden rounded-xl border border-warning/30 bg-warning-container/60 px-4 py-3 text-sm font-medium text-on-warning-container" aria-live="polite"></p>
            <div class="mt-8 overflow-hidden rounded-2xl border border-outline-variant bg-surface shadow-sm">
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full min-w-[820px] border-collapse text-left">
                        <thead class="bg-surface-container-low/80">
                            <tr class="border-b border-outline-variant">
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Nama Tes</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Tanggal</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Waktu</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Lokasi</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Kuota</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Status</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @forelse($languageTests as $test)
                                @php
                                    $status = $test->status ?? 'tersedia';
                                    $statusLabel = match($status) { 'penuh' => 'Penuh', 'ditutup' => 'Ditutup', default => 'Tersedia' };
                                    $statusClass = match($status) { 'penuh' => 'bg-warning-container text-on-warning-container', 'ditutup' => 'bg-surface-container-high text-on-surface-variant', default => 'bg-success-container text-on-success-container' };
                                    $dotClass = match($status) { 'penuh' => 'bg-warning', 'ditutup' => 'bg-outline', default => 'bg-success' };
                                    $start = $test->start_time ? \Carbon\Carbon::parse($test->start_time)->format('H:i') : '-';
                                    $end = $test->end_time ? \Carbon\Carbon::parse($test->end_time)->format('H:i') : null;
                                    $tariffTarget = 'tarif-test-' . $test->id;
                                @endphp
                                <tr class="transition duration-200 hover:bg-secondary-container/20">
                                    <td class="px-5 py-4 text-sm font-semibold text-on-surface">{{ $test->test_name }}</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $test->test_date ? $test->test_date->translatedFormat('d F Y') : '-' }}</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $start }}@if($end) - {{ $end }}@endif WIB</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $test->location ?? '-' }}</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $test->quota ?? 0 }} peserta</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full {{ $statusClass }} px-2.5 py-1 text-xs font-semibold">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $dotClass }}"></span>{{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <button type="button" data-scroll-to-tariff="{{ $tariffTarget }}" class="inline-flex items-center gap-1.5 rounded-lg border border-secondary/25 bg-secondary-container/40 px-3 py-2 text-xs font-semibold text-primary transition duration-200 hover:-translate-y-0.5 hover:bg-secondary-container hover:shadow-sm active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true">payments</span>
                                            <span>Info Tarif</span>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center">
                                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-surface-container text-secondary"><span class="material-symbols-outlined">event_busy</span></div>
                                        <p class="mt-4 text-sm font-semibold text-on-surface">Belum ada jadwal tes yang tersedia.</p>
                                        <p class="mt-1 text-sm text-on-surface-variant">Silakan cek kembali nanti atau hubungi Unit Bahasa untuk informasi terbaru.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-col gap-3 p-4 md:hidden">
                    @forelse($languageTests as $test)
                        @php
                            $status = $test->status ?? 'tersedia';
                            $statusLabel = match($status) { 'penuh' => 'Penuh', 'ditutup' => 'Ditutup', default => 'Tersedia' };
                            $statusClass = match($status) { 'penuh' => 'bg-warning-container text-on-warning-container', 'ditutup' => 'bg-surface-container-high text-on-surface-variant', default => 'bg-success-container text-on-success-container' };
                            $start = $test->start_time ? \Carbon\Carbon::parse($test->start_time)->format('H:i') : '-';
                            $end = $test->end_time ? \Carbon\Carbon::parse($test->end_time)->format('H:i') : null;
                        @endphp
                        @php $tariffTarget = 'tarif-test-' . $test->id; @endphp
                        <article class="rounded-xl border border-outline-variant bg-surface-container-low/40 p-4 transition duration-200 hover:border-secondary/25 hover:bg-surface-container-low/70">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-sm font-bold text-on-surface">{{ $test->test_name }}</h3>
                                <span class="inline-flex shrink-0 items-center rounded-full {{ $statusClass }} px-2.5 py-1 text-[11px] font-semibold">{{ $statusLabel }}</span>
                            </div>
                            <dl class="mt-3 space-y-1.5 text-sm text-on-surface-variant">
                                <div class="flex gap-2"><dt class="w-16 shrink-0 font-medium text-on-surface">Tanggal</dt><dd>{{ $test->test_date ? $test->test_date->translatedFormat('d F Y') : '-' }}</dd></div>
                                <div class="flex gap-2"><dt class="w-16 shrink-0 font-medium text-on-surface">Waktu</dt><dd>{{ $start }}@if($end) - {{ $end }}@endif WIB</dd></div>
                                <div class="flex gap-2"><dt class="w-16 shrink-0 font-medium text-on-surface">Lokasi</dt><dd>{{ $test->location ?? '-' }}</dd></div>
                                <div class="flex gap-2"><dt class="w-16 shrink-0 font-medium text-on-surface">Kuota</dt><dd>{{ $test->quota ?? 0 }} peserta</dd></div>
                            </dl>
                            <div class="mt-4 border-t border-outline-variant/70 pt-3">
                                <button type="button" data-scroll-to-tariff="{{ $tariffTarget }}" class="inline-flex w-full items-center justify-center gap-1.5 rounded-lg border border-secondary/25 bg-surface px-3 py-2.5 text-xs font-semibold text-primary transition duration-200 hover:bg-secondary-container/40 active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">payments</span>
                                    <span>Lihat Info Tarif</span>
                                </button>
                            </div>
                        </article>
                    @empty
                        <div class="rounded-lg border border-dashed border-outline-variant p-8 text-center text-sm text-on-surface-variant">Belum ada jadwal tes yang tersedia saat ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- TARIF (sumber: language_tests / modul utama) --}}
    <section id="tarif" class="border-b border-outline-variant bg-surface-container-low/40 reveal">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Informasi Tarif</p>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-primary sm:text-4xl">Tarif Tes Bahasa</h2>
                    <p class="mt-4 text-base leading-relaxed text-on-surface-variant">Daftar tarif tes bahasa yang dikelola Unit Bahasa. Informasi ini mengikuti data jadwal dan tarif tes yang berlaku.</p>
                </div>
                <p class="text-sm font-medium text-on-surface-variant">{{ $testTariffs->count() }} tarif tes</p>
            </div>
            <div class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @forelse($testTariffs as $item)
                    @php
                        $waText = rawurlencode('Halo Unit Bahasa, saya ingin bertanya tentang tarif tes: ' . $item->test_name);
                        $contactLink = $waLink ? $waLink . '?text=' . $waText : '#kontak';
                        $status = $item->status ?? 'tersedia';
                        $statusLabel = match($status) { 'penuh' => 'Penuh', 'ditutup' => 'Ditutup', default => 'Tersedia' };
                        $statusClass = match($status) { 'penuh' => 'bg-warning-container text-on-warning-container', 'ditutup' => 'bg-surface-container-high text-on-surface-variant', default => 'bg-success-container text-on-success-container' };
                    @endphp
                    <article id="tarif-test-{{ $item->id }}" data-tariff-card="{{ $item->id }}" class="tariff-card interactive-card flex h-full scroll-mt-28 flex-col overflow-hidden rounded-2xl border border-outline-variant bg-surface shadow-sm">
                        <div class="flex items-start gap-4 border-b border-outline-variant bg-surface-container-low/50 p-5">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-secondary-container text-secondary"><span class="material-symbols-outlined" aria-hidden="true">payments</span></div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold leading-snug text-on-surface">{{ $item->test_name }}</p>
                                <p class="mt-1 text-xs text-on-surface-variant">{{ $item->test_date ? $item->test_date->translatedFormat('d F Y') : 'Jadwal menyesuaikan' }}</p>
                            </div>
                            <span class="tariff-highlight-badge inline-flex items-center rounded-full bg-secondary-container px-2 py-1 text-[10px] font-bold text-secondary">Dipilih</span>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-on-surface-variant">Biaya</p>
                            <p class="mt-2 font-display text-2xl font-bold text-primary">Rp {{ number_format((float) $item->fee, 0, ',', '.') }}</p>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->description ?: 'Informasi biaya tes bahasa.', 100) }}</p>
                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-outline-variant pt-4">
                                <span class="inline-flex items-center rounded-full {{ $statusClass }} px-2.5 py-1 text-[11px] font-semibold">{{ $statusLabel }}</span>
                                <a href="{{ $contactLink }}" @if($waLink) target="_blank" rel="noopener" @endif class="inline-flex items-center gap-1 text-sm font-semibold text-primary transition hover:gap-1.5 hover:underline">Tanya <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span></a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-outline-variant bg-surface p-10 text-center">
                        <p class="text-sm font-semibold text-on-surface">Belum ada data tarif tes bahasa.</p>
                        <p class="mt-1 text-sm text-on-surface-variant">Informasi tarif akan diperbarui oleh admin.</p>
                    </div>
                @endforelse
            </div>
            <p class="mt-6 text-xs text-on-surface-variant">* Tarif mengikuti data jadwal tes bahasa Unit Bahasa. Untuk konfirmasi terbaru, silakan hubungi Unit Bahasa.</p>
        </div>
    </section>
    {{-- BERITA & PENGUMUMAN --}}
    <section id="berita" class="border-b border-outline-variant/70 bg-background reveal">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="section-kicker"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">campaign</span>Berita &amp; Pengumuman</p>
                    <h2 class="section-title">Informasi terbaru dari Unit Bahasa</h2>
                    <p class="section-lead">Ikuti pengumuman dan berita terbaru seputar kegiatan, jadwal, dan layanan Unit Bahasa.</p>
                </div>
                <a href="{{ route('news.index') }}" class="inline-flex w-fit items-center gap-2 rounded-xl border border-outline-variant bg-surface px-4 py-2.5 text-sm font-semibold text-primary transition hover:bg-surface-container-low">
                    <span>Lihat semua</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @forelse($posts as $post)
                    <article class="interactive-card group flex h-full flex-col overflow-hidden rounded-2xl border border-outline-variant bg-surface shadow-sm">
                        <a href="{{ route('news.show', $post) }}" class="block overflow-hidden">
                            @if($post->cover_url)
                                <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="h-48 w-full object-cover bg-surface-container-low transition duration-500 group-hover:scale-[1.03]" loading="lazy">
                            @else
                                <div class="flex h-48 items-center justify-center bg-gradient-to-br from-secondary-container to-surface-container-low text-secondary"><span class="material-symbols-outlined text-[44px]" aria-hidden="true">article</span></div>
                            @endif
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center gap-2 text-xs text-on-surface-variant">
                                <span class="rounded-full bg-secondary-container px-2.5 py-1 font-semibold text-secondary">{{ $post->type_label }}</span>
                                <span>{{ optional($post->published_at)->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="mt-3 font-display text-lg font-bold leading-snug text-on-surface">
                                <a href="{{ route('news.show', $post) }}" class="transition hover:text-primary">{{ $post->title }}</a>
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->content), 100) }}</p>
                            <div class="mt-4 border-t border-outline-variant pt-3">
                                <a href="{{ route('news.show', $post) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-secondary transition hover:gap-2 hover:text-primary">
                                    <span>Baca selengkapnya</span>
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-outline-variant bg-surface p-10 text-center">
                        <span class="material-symbols-outlined text-[40px] text-secondary/50" aria-hidden="true">campaign</span>
                        <p class="mt-3 text-sm font-semibold text-on-surface">Belum ada berita atau pengumuman.</p>
                        <p class="mt-1 text-sm text-on-surface-variant">Informasi terbaru akan ditampilkan di sini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- FASILITAS --}}
    <section id="fasilitas" class="border-b border-outline-variant/70 bg-surface reveal">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-2xl">
                <p class="section-kicker"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">apartment</span>Fasilitas</p>
                <h2 class="section-title">Fasilitas pendukung pembelajaran</h2>
                <p class="section-lead">Lingkungan dan sarana yang mendukung kegiatan belajar serta layanan bahasa di Unit Bahasa.</p>
            </div>
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($facilities as $facility)
                    <article class="interactive-card group overflow-hidden rounded-2xl border border-outline-variant bg-surface shadow-sm">
                        <div class="h-[168px] overflow-hidden bg-surface-container-low sm:h-[180px]">
                            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]" loading="lazy" decoding="async">
                        </div>
                        <div class="p-5">
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary-container text-secondary">
                                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">apartment</span>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-display text-lg font-bold text-on-surface">{{ $facility->name }}</h3>
                                    <p class="mt-1.5 text-sm leading-relaxed text-on-surface-variant">{{ $facility->description ?: 'Fasilitas pendukung kegiatan Unit Bahasa.' }}</p>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-outline-variant bg-surface-container-low/40 p-10 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-surface-container text-secondary"><span class="material-symbols-outlined">apartment</span></div>
                        <p class="mt-4 text-sm font-semibold text-on-surface">Informasi fasilitas belum tersedia.</p>
                        <p class="mt-1 text-sm text-on-surface-variant">Data fasilitas akan ditampilkan di sini setelah ditambahkan oleh admin.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- GALERI --}}
    <section id="galeri" class="border-b border-outline-variant/70 bg-background reveal">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="section-kicker"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">photo_library</span>Galeri</p>
                    <h2 class="section-title">Dokumentasi kegiatan</h2>
                    <p class="section-lead">Suasana kegiatan belajar, tes, dan layanan di Unit Bahasa.</p>
                </div>
            </div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($galleries as $item)
                    <figure class="interactive-card group overflow-hidden rounded-2xl border border-outline-variant bg-surface shadow-sm">
                        <button type="button" class="gallery-open relative block aspect-[4/3] w-full overflow-hidden bg-surface-container-low" data-gallery-src="{{ $item->image_url }}" data-gallery-title="{{ e($item->title) }}" data-gallery-caption="{{ e($item->caption ?? '') }}" aria-label="Buka foto {{ $item->title }}">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.04]" loading="lazy" decoding="async">
                            <div class="absolute inset-0 flex items-end bg-gradient-to-t from-primary/55 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100">
                                <span class="m-4 inline-flex items-center gap-1.5 rounded-lg bg-white/95 px-3 py-1.5 text-xs font-semibold text-primary shadow-sm">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">zoom_in</span>Lihat foto
                                </span>
                            </div>
                        </button>
                        <figcaption class="p-4">
                            <p class="text-sm font-semibold text-on-surface">{{ $item->title }}</p>
                            @if($item->caption)<p class="mt-1 text-xs leading-relaxed text-on-surface-variant">{{ $item->caption }}</p>@endif
                        </figcaption>
                    </figure>
                @empty
                    @foreach([
                        ['images/gallery/gallery-1.jpg','Kegiatan Pembelajaran','Suasana belajar bahasa bersama pengajar.'],
                        ['images/gallery/gallery-2.jpg','Diskusi Mahasiswa','Kolaborasi dan praktik komunikasi.'],
                        ['images/gallery/gallery-3.jpg','Sesi Pelatihan','Kegiatan pelatihan bahasa yang interaktif.'],
                        ['images/gallery/gallery-4.jpg','Aktivitas Kelas','Pembelajaran bahasa di ruang kelas.'],
                        ['images/gallery/gallery-5.jpg','Kegiatan Kampus','Aktivitas akademik mahasiswa.'],
                        ['images/gallery/gallery-6.jpg','Workshop Bahasa','Workshop pengembangan kemampuan bahasa.'],
                    ] as $ph)
                        <figure class="overflow-hidden rounded-2xl border border-outline-variant bg-surface shadow-sm">
                            <img src="{{ asset($ph[0]) }}" alt="{{ $ph[1] }}" class="aspect-[4/3] h-auto w-full object-cover bg-surface-container-low" loading="lazy" decoding="async">
                            <figcaption class="p-4">
                                <p class="text-sm font-semibold text-on-surface">{{ $ph[1] }}</p>
                                <p class="mt-1 text-xs leading-relaxed text-on-surface-variant">{{ $ph[2] }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="border-b border-outline-variant/70 bg-background reveal">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-20">
            <div class="lg:col-span-4">
                <p class="section-kicker"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">help</span>FAQ</p>
                <h2 class="section-title">Pertanyaan umum</h2>
                <p class="section-lead">Jawaban singkat sebelum Anda menghubungi Unit Bahasa.</p>
                <a href="#kontak" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-secondary transition hover:text-primary">
                    Masih ada pertanyaan? Hubungi kami
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="space-y-3 lg:col-span-8" x-data="{ open: 1 }">
                @foreach([
                    ['q' => 'Bagaimana cara mendaftar tes bahasa?', 'a' => 'Cek jadwal tes yang tersedia, lalu hubungi Unit Bahasa melalui WhatsApp atau email untuk konfirmasi pendaftaran.'],
                    ['q' => 'Apakah layanan terbuka untuk umum?', 'a' => 'Ya. Layanan dapat diikuti mahasiswa, dosen, staf, maupun masyarakat umum sesuai ketentuan layanan.'],
                    ['q' => 'Apa yang perlu dibawa saat tes?', 'a' => 'Umumnya identitas diri dan bukti pendaftaran/pembayaran (jika ada). Ketentuan dapat berbeda tiap jenis tes.'],
                    ['q' => 'Apakah biaya yang tertera bersifat final?', 'a' => 'Biaya dapat berubah sesuai kebijakan. Silakan konfirmasi tarif terbaru melalui kontak resmi Unit Bahasa.'],
                ] as $i => $faq)
                    @php $faqId = 'faq-panel-' . ($i + 1); $faqBtnId = 'faq-btn-' . ($i + 1); @endphp
                    <div class="faq-item rounded-2xl border border-outline-variant bg-surface shadow-sm" :class="open === {{ $i + 1 }} ? 'is-open' : ''">
                        <button type="button"
                                id="{{ $faqBtnId }}"
                                @click="open = open === {{ $i + 1 }} ? null : {{ $i + 1 }}"
                                class="faq-trigger flex w-full items-center justify-between gap-4 rounded-2xl px-5 py-4 text-left"
                                :aria-expanded="(open === {{ $i + 1 }}).toString()"
                                aria-controls="{{ $faqId }}">
                            <span class="text-sm font-semibold text-on-surface sm:text-[15px]">{{ $faq['q'] }}</span>
                            <span class="faq-icon material-symbols-outlined shrink-0 rounded-full bg-surface-container-low p-1.5 text-primary" aria-hidden="true">expand_more</span>
                        </button>
                        <div id="{{ $faqId }}"
                             role="region"
                             aria-labelledby="{{ $faqBtnId }}"
                             class="faq-answer"
                             :class="open === {{ $i + 1 }} ? 'is-open' : ''">
                            <div class="faq-answer-inner">
                                <div class="faq-answer-content">
                                    <p class="text-sm leading-relaxed text-on-surface-variant">{{ $faq['a'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KONTAK --}}
    <section id="kontak" class="bg-surface reveal">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:gap-10 lg:px-8 lg:py-20">
            <div>
                <p class="section-kicker"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">contact_mail</span>Kontak</p>
                <h2 class="section-title">Hubungi Unit Bahasa</h2>
                <p class="section-lead">Untuk pendaftaran, jadwal, atau informasi layanan, hubungi kanal resmi di bawah ini.</p>

                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-outline-variant bg-surface-container-low/45 p-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary-container text-secondary"><span class="material-symbols-outlined" aria-hidden="true">location_on</span></div>
                        <p class="mt-3 text-sm font-semibold text-on-surface">Alamat</p>
                        <p class="mt-1 text-sm leading-relaxed text-on-surface-variant">{{ $address }}</p>
                    </div>
                    <div class="rounded-2xl border border-outline-variant bg-surface-container-low/45 p-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary-container text-secondary"><span class="material-symbols-outlined" aria-hidden="true">schedule</span></div>
                        <p class="mt-3 text-sm font-semibold text-on-surface">Jam Layanan</p>
                        <p class="mt-1 text-sm leading-relaxed text-on-surface-variant">Senin – Jumat<br>08.00 – 16.00 WIB</p>
                    </div>
                    <div class="rounded-2xl border border-outline-variant bg-surface-container-low/45 p-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary-container text-secondary"><span class="material-symbols-outlined" aria-hidden="true">mail</span></div>
                        <p class="mt-3 text-sm font-semibold text-on-surface">Email</p>
                        <a href="mailto:{{ $email }}" class="mt-1 block break-all text-sm text-primary hover:underline">{{ $email }}</a>
                    </div>
                    <div class="rounded-2xl border border-outline-variant bg-surface-container-low/45 p-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary-container text-secondary"><span class="material-symbols-outlined" aria-hidden="true">call</span></div>
                        <p class="mt-3 text-sm font-semibold text-on-surface">Telepon / WhatsApp</p>
                        <p class="mt-1 text-sm text-on-surface-variant">{{ $phone }}{{ $whatsapp ? ' / ' . $whatsapp : '' }}</p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    @if($waLink)
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-primary">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span><span>WhatsApp</span>
                        </a>
                    @endif
                    <a href="mailto:{{ $email }}" class="btn-secondary">
                        <span class="material-symbols-outlined text-[18px] text-secondary" aria-hidden="true">mail</span><span>Email</span>
                    </a>
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn-secondary">
                        <span class="material-symbols-outlined text-[18px] text-secondary" aria-hidden="true">map</span><span>Maps</span>
                    </a>
                </div>
            </div>

            <div class="rounded-2xl border border-outline-variant bg-surface-container-low/35 p-6 shadow-sm sm:p-8">
                <div class="flex items-start gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary text-on-primary"><span class="material-symbols-outlined">forward_to_inbox</span></div>
                    <div>
                        <h3 class="font-display text-xl font-bold text-on-surface">Kirim pesan</h3>
                        <p class="mt-1 text-sm text-on-surface-variant">Form ini akan membuka aplikasi email Anda.</p>
                    </div>
                </div>
                <form action="mailto:{{ $email }}" method="GET" class="mt-6 space-y-4" data-mailto-form>
                    <div>
                        <label for="contact_name" class="mb-2 block text-sm font-semibold text-on-surface">Nama</label>
                        <input id="contact_name" name="subject" type="text" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface transition focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" placeholder="Nama Anda" required>
                    </div>
                    <div>
                        <label for="contact_message" class="mb-2 block text-sm font-semibold text-on-surface">Pesan</label>
                        <textarea id="contact_message" name="body" rows="5" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface transition focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary/20" placeholder="Saya ingin bertanya tentang..." required></textarea>
                    </div>
                    <button type="submit" class="btn-primary w-full justify-center sm:w-auto">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span><span>Kirim Email</span>
                    </button>
                    <p class="hidden text-sm font-medium text-secondary" data-mailto-feedback aria-live="polite">Membuka aplikasi email Anda...</p>
                </form>
            </div>
        </div>
    </section>

    {{-- LIGHTBOX GALERI --}}
    <div id="galleryLightbox" class="fixed inset-0 z-[60] hidden items-center justify-center bg-primary-container/75 p-4 backdrop-blur-sm lb-closed" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Pratinjau galeri">
        <div class="w-full max-w-5xl lb-panel" id="galleryLightboxPanel">
            <div class="mb-3 flex items-center justify-between gap-3 text-white">
                <div class="min-w-0">
                    <p id="galleryLightboxTitle" class="truncate text-sm font-semibold"></p>
                    <p id="galleryLightboxCaption" class="truncate text-xs text-white/80"></p>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <p id="galleryLightboxCounter" class="hidden text-xs font-medium text-white/80 sm:block"></p>
                    <button type="button" id="closeGalleryLightbox" class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-white ring-1 ring-white/20 transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white/70" aria-label="Tutup pratinjau">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>
            </div>
            <div class="relative">
                <button type="button" id="galleryPrev" class="absolute left-2 top-1/2 z-10 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-xl bg-primary-container/55 text-white ring-1 ring-white/20 backdrop-blur transition hover:bg-primary-container/75 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white/70 sm:left-3" aria-label="Foto sebelumnya">
                    <span class="material-symbols-outlined">chevron_left</span>
                </button>
                <img id="galleryLightboxImage" src="" alt="" class="max-h-[76vh] w-full rounded-2xl border border-white/10 bg-surface object-contain shadow-2xl transition duration-300">
                <button type="button" id="galleryNext" class="absolute right-2 top-1/2 z-10 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-xl bg-primary-container/55 text-white ring-1 ring-white/20 backdrop-blur transition hover:bg-primary-container/75 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white/70 sm:right-3" aria-label="Foto berikutnya">
                    <span class="material-symbols-outlined">chevron_right</span>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const modal = document.getElementById('serviceModal');
        const closeBtn = document.getElementById('closeServiceModal');
        if (modal) {
            function openModal(data) {
                document.getElementById('modalServiceName').textContent = data.name || '';
                document.getElementById('modalServiceImage').src = data.image || '';
                document.getElementById('modalServiceImage').alt = data.name || 'Layanan';
                document.getElementById('modalServicePrice').textContent = data.price || '';
                document.getElementById('modalServiceDuration').textContent = data.duration ? ('Durasi/Ketentuan: ' + data.duration) : '';
                document.getElementById('modalServiceRequirements').textContent = data.requirements ? ('Persyaratan: ' + data.requirements) : '';
                document.getElementById('modalServiceDescription').textContent = data.description || '';
                const contact = document.getElementById('modalServiceContact');
                contact.href = data.contact || '#kontak';
                if ((data.contact || '').startsWith('http')) { contact.target = '_blank'; contact.rel = 'noopener'; }
                else { contact.removeAttribute('target'); contact.removeAttribute('rel'); }
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }
            document.querySelectorAll('.service-detail-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    try { openModal(JSON.parse(btn.dataset.serviceDetail)); } catch (e) {}
                });
            });
            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal(); });
        }

        const lightbox = document.getElementById('galleryLightbox');
        const lightboxImg = document.getElementById('galleryLightboxImage');
        const lightboxTitle = document.getElementById('galleryLightboxTitle');
        const lightboxCaption = document.getElementById('galleryLightboxCaption');
        const lightboxCounter = document.getElementById('galleryLightboxCounter');
        const closeLightbox = document.getElementById('closeGalleryLightbox');
        const prevBtn = document.getElementById('galleryPrev');
        const nextBtn = document.getElementById('galleryNext');
        const items = Array.from(document.querySelectorAll('.gallery-open'));
        let currentIndex = 0;

        function renderLightbox(index) {
            if (!items.length) return;
            const btn = items[index];
            lightboxImg.style.opacity = '0.35';
            lightboxImg.style.transform = 'scale(0.985)';
            const src = btn.dataset.gallerySrc || '';
            lightboxTitle.textContent = btn.dataset.galleryTitle || '';
            lightboxCaption.textContent = btn.dataset.galleryCaption || '';
            lightboxCounter.textContent = (index + 1) + ' / ' + items.length;
            const img = new Image();
            img.onload = function () {
                lightboxImg.src = src;
                lightboxImg.alt = btn.dataset.galleryTitle || 'Galeri';
                requestAnimationFrame(function () {
                    lightboxImg.style.opacity = '1';
                    lightboxImg.style.transform = 'scale(1)';
                });
            };
            img.src = src;
        }
        function openLightbox(index) {
            if (!lightbox || !items.length) return;
            currentIndex = index;
            renderLightbox(currentIndex);
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            lightbox.classList.remove('lb-closed');
            requestAnimationFrame(function () { lightbox.classList.add('lb-open'); });
            document.body.style.overflow = 'hidden';
            closeLightbox && closeLightbox.focus({ preventScroll: true });
        }
        function hideLightbox() {
            if (!lightbox) return;
            lightbox.classList.remove('lb-open');
            lightbox.classList.add('lb-closed');
            document.body.style.overflow = '';
            const finish = function () {
                if (!lightbox.classList.contains('lb-closed')) return;
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                lightboxImg.src = '';
            };
            if (reduce) { finish(); } else { setTimeout(finish, 260); }
        }
        function move(step) {
            if (!items.length) return;
            currentIndex = (currentIndex + step + items.length) % items.length;
            renderLightbox(currentIndex);
        }

        if (lightbox && lightboxImg && items.length) {
            items.forEach(function (btn, idx) { btn.addEventListener('click', function () { openLightbox(idx); }); });
            prevBtn && prevBtn.addEventListener('click', function () { move(-1); });
            nextBtn && nextBtn.addEventListener('click', function () { move(1); });
            closeLightbox && closeLightbox.addEventListener('click', hideLightbox);
            lightbox.addEventListener('click', function (e) { if (e.target === lightbox) hideLightbox(); });
            document.addEventListener('keydown', function (e) {
                if (lightbox.classList.contains('hidden')) return;
                if (e.key === 'Escape') hideLightbox();
                if (e.key === 'ArrowLeft') move(-1);
                if (e.key === 'ArrowRight') move(1);
            });
            let touchX = null;
            lightbox.addEventListener('touchstart', function (e) { touchX = e.changedTouches[0].clientX; }, { passive: true });
            lightbox.addEventListener('touchend', function (e) {
                if (touchX === null) return;
                const dx = e.changedTouches[0].clientX - touchX;
                if (Math.abs(dx) > 40) move(dx > 0 ? -1 : 1);
                touchX = null;
            }, { passive: true });
        }

        // Jadwal -> Tarif: scroll + highlight (desktop & mobile)
        const tariffFallback = document.getElementById('tariffFallbackMsg');
        let tariffHighlightTimer = null;
        function clearTariffHighlight() {
            document.querySelectorAll('.tariff-card.tariff-highlight').forEach(function (el) { el.classList.remove('tariff-highlight'); });
        }
        function showTariffFallback(msg) {
            if (!tariffFallback) return;
            tariffFallback.textContent = msg;
            tariffFallback.classList.remove('hidden');
            clearTimeout(showTariffFallback._t);
            showTariffFallback._t = setTimeout(function () { tariffFallback.classList.add('hidden'); }, 3500);
        }
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-scroll-to-tariff]');
            if (!btn) return;
            e.preventDefault();
            const targetId = btn.getAttribute('data-scroll-to-tariff');
            const target = targetId ? document.getElementById(targetId) : null;
            const tarifSection = document.getElementById('tarif');

            if (!target) {
                if (tarifSection) {
                    tarifSection.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
                }
                showTariffFallback('Informasi tarif untuk jadwal ini belum tersedia. Silakan hubungi Unit Bahasa untuk konfirmasi.');
                return;
            }

            if (tariffFallback) tariffFallback.classList.add('hidden');
            clearTariffHighlight();
            target.classList.add('tariff-highlight');
            clearTimeout(tariffHighlightTimer);
            tariffHighlightTimer = setTimeout(clearTariffHighlight, 2600);

            target.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });

            target.setAttribute('tabindex', '-1');
            try { target.focus({ preventScroll: true }); } catch (err) { try { target.focus(); } catch (e2) {} }
        });
    })();
</script>
@endpush
