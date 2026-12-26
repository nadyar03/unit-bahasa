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
    $heroImage = $setting?->hero_image_url ?: 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80';

    $serviceList = $services ?? collect();
    $usingDemoServices = false;
@endphp

@section('content')
    {{-- HERO --}}
    <section id="beranda" class="border-b border-outline-variant bg-surface-container-low/40">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 pb-14 pt-8 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8 lg:pb-20 lg:pt-12">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-2 rounded-full border border-secondary-container bg-surface px-4 py-1.5 text-xs font-semibold tracking-wide text-primary">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                    Layanan Bahasa untuk Akademik &amp; Umum
                </p>
                <h1 class="mt-6 font-display text-4xl font-extrabold leading-[1.12] tracking-tight text-primary sm:text-5xl lg:text-[3.5rem]">
                    {!! ($setting?->hero_title) ? e($setting->hero_title) : 'Tingkatkan Kompetensi <span class="text-primary-container">Bahasa</span> Anda' !!}
                </h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-on-surface-variant sm:text-lg">
                    {{ $setting?->hero_subtitle ?: ($siteName . ' menyediakan informasi layanan tes, jadwal, tarif, dan pendampingan bahasa yang mudah diakses oleh mahasiswa maupun masyarakat umum.') }}
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#layanan" class="inline-flex items-center gap-2 rounded-lg bg-primary px-6 py-3.5 text-sm font-semibold text-on-primary shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-primary-container hover:shadow-md">
                        <span>Lihat Layanan</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="#kontak" class="inline-flex items-center gap-2 rounded-lg border border-outline-variant bg-surface px-6 py-3.5 text-sm font-semibold text-on-surface transition duration-200 hover:border-primary hover:bg-surface-container-low">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">call</span>
                        <span>Hubungi Kami</span>
                    </a>
                </div>
                <div class="mt-10 flex flex-wrap gap-8 border-t border-outline-variant pt-6">
                    <div>
                        <p class="font-display text-2xl font-bold text-primary">{{ $serviceList->count() }}+</p>
                        <p class="mt-1 text-sm text-on-surface-variant">Jenis layanan</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl font-bold text-primary">{{ $languageTests->count() }}</p>
                        <p class="mt-1 text-sm text-on-surface-variant">Jadwal tes tersedia</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl font-bold text-primary">{{ $serviceList->count() }}</p>
                        <p class="mt-1 text-sm text-on-surface-variant">Layanan aktif</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-col">
                <div class="overflow-hidden rounded-2xl border border-outline-variant bg-surface shadow-xl">
                    <img src="{{ $heroImage }}" alt="Suasana layanan Unit Bahasa" class="h-[280px] w-full object-cover transition duration-500 hover:scale-[1.01] sm:h-[380px] lg:h-[440px]" loading="eager">
                </div>
                <div class="mt-4 rounded-xl border border-outline-variant bg-surface p-4 shadow-md">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-secondary-container text-primary">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">support_agent</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-on-surface">Butuh bantuan pendaftaran?</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-on-surface-variant">Tim Unit Bahasa siap membantu informasi layanan dan jadwal.</p>
                            <a href="#kontak" class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-primary transition hover:underline">Lihat Kontak <span class="material-symbols-outlined text-[14px]" aria-hidden="true">arrow_forward</span></a>
                        </div>
                    </div>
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
                    <article class="group flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">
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
    <section id="jadwal" class="border-b border-outline-variant bg-surface reveal">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Jadwal Tes</p>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-primary sm:text-4xl">Jadwal tes yang tersedia</h2>
                    <p class="mt-4 text-base leading-relaxed text-on-surface-variant">Berikut jadwal tes bahasa yang masih tersedia. Pastikan memeriksa kuota dan waktu sebelum mendaftar.</p>
                </div>
                <a href="#kontak" class="inline-flex w-fit items-center gap-2 rounded-lg border border-outline-variant bg-surface px-4 py-2.5 text-sm font-semibold text-primary transition hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">support_agent</span>
                    <span>Tanya Pendaftaran</span>
                </a>
            </div>
            <div class="mt-8 overflow-hidden rounded-xl border border-outline-variant bg-surface shadow-sm">
                <div class="hidden overflow-x-auto md:block">
                    <table class="w-full min-w-[760px] border-collapse text-left">
                        <thead class="border-b border-outline-variant bg-surface-container-low">
                            <tr>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Nama Tes</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Tanggal</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Waktu</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Lokasi</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Kuota</th>
                                <th class="px-5 py-4 text-sm font-semibold text-on-surface">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @forelse($languageTests as $test)
                                @php
                                    $status = $test->status ?? 'tersedia';
                                    $statusLabel = match($status) { 'penuh' => 'Penuh', 'ditutup' => 'Ditutup', default => 'Tersedia' };
                                    $statusClass = match($status) { 'penuh' => 'bg-warning-container text-on-warning-container', 'ditutup' => 'bg-surface-container-high text-on-surface-variant', default => 'bg-success-container text-on-success-container' };
                                    $start = $test->start_time ? \Carbon\Carbon::parse($test->start_time)->format('H:i') : '-';
                                    $end = $test->end_time ? \Carbon\Carbon::parse($test->end_time)->format('H:i') : null;
                                @endphp
                                <tr class="transition hover:bg-surface-container-low/50">
                                    <td class="px-5 py-4 text-sm font-semibold text-on-surface">{{ $test->test_name }}</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $test->test_date ? $test->test_date->translatedFormat('d F Y') : '-' }}</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $start }}@if($end) - {{ $end }}@endif WIB</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $test->location ?? '-' }}</td>
                                    <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $test->quota ?? 0 }} peserta</td>
                                    <td class="px-5 py-4"><span class="inline-flex items-center rounded-full {{ $statusClass }} px-2.5 py-1 text-xs font-semibold">{{ $statusLabel }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-10 text-center">
                                        <p class="text-sm font-semibold text-on-surface">Belum ada jadwal tes yang tersedia.</p>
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
                        <article class="rounded-lg border border-outline-variant bg-surface-container-low/30 p-4">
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
                    <article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
                        <div class="flex items-start gap-4 border-b border-outline-variant bg-surface-container-low/50 p-5">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-md bg-secondary-container text-primary"><span class="material-symbols-outlined" aria-hidden="true">payments</span></div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold leading-snug text-on-surface">{{ $item->test_name }}</p>
                                <p class="mt-1 text-xs text-on-surface-variant">{{ $item->test_date ? $item->test_date->translatedFormat('d F Y') : 'Jadwal menyesuaikan' }}</p>
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-on-surface-variant">Biaya</p>
                            <p class="mt-2 font-display text-2xl font-bold text-primary">Rp {{ number_format((float) $item->fee, 0, ',', '.') }}</p>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->description ?: 'Informasi biaya tes bahasa.', 100) }}</p>
                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-outline-variant pt-4">
                                <span class="inline-flex items-center rounded-full {{ $statusClass }} px-2.5 py-1 text-[11px] font-semibold">{{ $statusLabel }}</span>
                                <a href="{{ $contactLink }}" @if($waLink) target="_blank" rel="noopener" @endif class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:underline">Tanya <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span></a>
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
    <section id="berita" class="border-b border-outline-variant bg-surface reveal">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Berita &amp; Pengumuman</p>
                    <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-primary sm:text-4xl">Informasi terbaru</h2>
                    <p class="mt-4 text-base leading-relaxed text-on-surface-variant">Pengumuman dan berita terbaru seputar kegiatan Unit Bahasa.</p>
                </div>
                <a href="{{ route('news.index') }}" class="inline-flex w-fit items-center gap-2 rounded-lg border border-outline-variant bg-surface px-4 py-2.5 text-sm font-semibold text-primary transition hover:bg-surface-container-low">
                    <span>Lihat semua</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                @forelse($posts as $post)
                    <article class="flex h-full flex-col overflow-hidden rounded-xl border border-outline-variant bg-surface shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
                        <a href="{{ route('news.show', $post) }}" class="block">
                            @if($post->cover_url)
                                <img src="{{ $post->cover_url }}" alt="{{ $post->title }}" class="h-44 w-full object-cover bg-surface-container-low" loading="lazy">
                            @else
                                <div class="flex h-44 items-center justify-center bg-surface-container-low text-primary"><span class="material-symbols-outlined text-[40px]" aria-hidden="true">article</span></div>
                            @endif
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center gap-2 text-xs text-on-surface-variant">
                                <span class="rounded-full bg-secondary-container px-2 py-0.5 font-semibold text-primary">{{ $post->type_label }}</span>
                                <span>{{ optional($post->published_at)->translatedFormat('d M Y') }}</span>
                            </div>
                            <h3 class="mt-3 font-display text-lg font-semibold text-on-surface">
                                <a href="{{ route('news.show', $post) }}" class="transition hover:text-primary">{{ $post->title }}</a>
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->content), 100) }}</p>
                            <div class="mt-4 border-t border-outline-variant pt-3">
                                <a href="{{ route('news.show', $post) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary transition hover:gap-2">
                                    <span>Baca selengkapnya</span>
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-xl border border-dashed border-outline-variant bg-surface-container-low/30 p-10 text-center">
                        <span class="material-symbols-outlined text-[36px] text-primary/50" aria-hidden="true">campaign</span>
                        <p class="mt-3 text-sm font-semibold text-on-surface">Belum ada berita atau pengumuman.</p>
                        <p class="mt-1 text-sm text-on-surface-variant">Informasi terbaru akan ditampilkan di sini.</p>
                        <a href="{{ route('news.index') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:underline">Buka halaman berita <span class="material-symbols-outlined text-[16px]">arrow_forward</span></a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- GALERI --}}
    <section id="galeri" class="border-b border-outline-variant bg-surface-container-low/40 reveal">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-2xl">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Galeri</p>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-primary sm:text-4xl">Dokumentasi kegiatan</h2>
                <p class="mt-4 text-base leading-relaxed text-on-surface-variant">Dokumentasi kegiatan dan suasana layanan Unit Bahasa.</p>
            </div>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse($galleries as $item)
                    <figure class="overflow-hidden rounded-xl border border-outline-variant bg-surface shadow-sm transition duration-200 hover:shadow-md">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-56 w-full object-cover" loading="lazy">
                        <figcaption class="p-4">
                            <p class="text-sm font-semibold text-on-surface">{{ $item->title }}</p>
                            @if($item->caption)<p class="mt-1 text-xs text-on-surface-variant">{{ $item->caption }}</p>@endif
                        </figcaption>
                    </figure>
                @empty
                    @foreach([['images/services/inggris.svg','Kegiatan Tes Bahasa','Dokumentasi kegiatan tes bahasa.'],['images/services/kursus-inggris.svg','Kelas Bahasa','Suasana kelas dan pembelajaran bahasa.'],['images/services/pelatihan.svg','Pelatihan & Workshop','Kegiatan pelatihan bahasa untuk peserta.']] as $ph)
                        <figure class="overflow-hidden rounded-xl border border-outline-variant bg-surface shadow-sm">
                            <img src="{{ asset($ph[0]) }}" alt="{{ $ph[1] }}" class="h-56 w-full object-cover bg-surface-container-low" loading="lazy">
                            <figcaption class="p-4">
                                <p class="text-sm font-semibold text-on-surface">{{ $ph[1] }}</p>
                                <p class="mt-1 text-xs text-on-surface-variant">{{ $ph[2] }}</p>
                            </figcaption>
                        </figure>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="border-b border-outline-variant bg-surface reveal">
        <div class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="text-center">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">FAQ</p>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-primary sm:text-4xl">Pertanyaan yang sering diajukan</h2>
                <p class="mt-4 text-base leading-relaxed text-on-surface-variant">Jawaban singkat untuk membantu Anda sebelum menghubungi Unit Bahasa.</p>
            </div>
            <div class="mt-10 space-y-3" x-data="{ open: 1 }">
                @foreach([
                    ['q' => 'Bagaimana cara mendaftar tes bahasa?', 'a' => 'Lihat jadwal tes yang tersedia pada halaman ini, lalu hubungi Unit Bahasa melalui WhatsApp atau email untuk konfirmasi pendaftaran dan informasi pembayaran.'],
                    ['q' => 'Apakah layanan terbuka untuk umum?', 'a' => 'Ya, layanan Unit Bahasa dapat diikuti oleh mahasiswa, dosen, staf, maupun masyarakat umum sesuai ketentuan masing-masing layanan.'],
                    ['q' => 'Apa saja yang perlu dibawa saat tes?', 'a' => 'Umumnya peserta membawa identitas diri, bukti pendaftaran/pembayaran (jika ada), dan alat tulis. Ketentuan dapat berbeda tergantung jenis tes.'],
                    ['q' => 'Apakah biaya yang tertera bersifat final?', 'a' => 'Biaya dapat berubah sesuai kebijakan Unit Bahasa. Untuk informasi tarif terbaru, silakan konfirmasi ke Unit Bahasa melalui kontak yang tersedia.'],
                ] as $i => $faq)
                    <div class="rounded-xl border border-outline-variant bg-surface-container-low/30">
                        <button type="button" @click="open = open === {{ $i + 1 }} ? null : {{ $i + 1 }}" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left" :aria-expanded="(open === {{ $i + 1 }}).toString()">
                            <span class="text-sm font-semibold text-on-surface">{{ $faq['q'] }}</span>
                            <span class="material-symbols-outlined shrink-0 text-primary" x-text="open === {{ $i + 1 }} ? 'remove' : 'add'" aria-hidden="true"></span>
                        </button>
                        <div x-show="open === {{ $i + 1 }}" x-cloak x-transition class="px-5 pb-5 text-sm leading-relaxed text-on-surface-variant">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- KONTAK --}}
    <section id="kontak" class="bg-surface-container-low/40 reveal">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-20">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-primary">Kontak &amp; Lokasi</p>
                <h2 class="mt-3 font-display text-3xl font-bold tracking-tight text-primary sm:text-4xl">Hubungi Unit Bahasa</h2>
                <p class="mt-4 text-base leading-relaxed text-on-surface-variant">Butuh informasi pendaftaran, jadwal, atau layanan? Hubungi kami melalui kanal resmi berikut.</p>
                <div class="mt-8 space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-secondary-container text-primary"><span class="material-symbols-outlined" aria-hidden="true">location_on</span></div>
                        <div><p class="text-sm font-semibold text-on-surface">Alamat</p><p class="mt-1 text-sm text-on-surface-variant">{{ $address }}</p></div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-secondary-container text-primary"><span class="material-symbols-outlined" aria-hidden="true">mail</span></div>
                        <div><p class="text-sm font-semibold text-on-surface">Email</p><a href="mailto:{{ $email }}" class="mt-1 block text-sm text-primary hover:underline">{{ $email }}</a></div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-secondary-container text-primary"><span class="material-symbols-outlined" aria-hidden="true">call</span></div>
                        <div><p class="text-sm font-semibold text-on-surface">Telepon / WhatsApp</p><p class="mt-1 text-sm text-on-surface-variant">{{ $phone }}{{ $whatsapp ? ' / ' . $whatsapp : '' }}</p></div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-secondary-container text-primary"><span class="material-symbols-outlined" aria-hidden="true">schedule</span></div>
                        <div><p class="text-sm font-semibold text-on-surface">Jam Layanan</p><p class="mt-1 text-sm text-on-surface-variant">Senin – Jumat, 08.00 – 16.00 WIB</p></div>
                    </div>
                </div>
                <div class="mt-8 flex flex-wrap gap-3">
                    @if($waLink)
                        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg bg-primary px-5 py-3 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span><span>WhatsApp</span>
                        </a>
                    @endif
                    <a href="mailto:{{ $email }}" class="inline-flex items-center gap-2 rounded-lg border border-outline-variant bg-surface px-5 py-3 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span><span>Kirim Email</span>
                    </a>
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg border border-outline-variant bg-surface px-5 py-3 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">map</span><span>Buka Maps</span>
                    </a>
                </div>
            </div>
            <div class="rounded-2xl border border-outline-variant bg-surface p-6 shadow-sm sm:p-8">
                <h3 class="font-display text-xl font-semibold text-on-surface">Kirim pesan cepat</h3>
                <p class="mt-2 text-sm text-on-surface-variant">Form ini akan membuka aplikasi email Anda dengan pesan yang sudah terisi.</p>
                <form action="mailto:{{ $email }}" method="GET" class="mt-6 space-y-4">
                    <div>
                        <label for="contact_name" class="mb-2 block text-sm font-semibold text-on-surface">Nama</label>
                        <input id="contact_name" name="subject" type="text" class="w-full rounded-lg border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Nama Anda" required>
                    </div>
                    <div>
                        <label for="contact_message" class="mb-2 block text-sm font-semibold text-on-surface">Pesan</label>
                        <textarea id="contact_message" name="body" rows="5" class="w-full rounded-lg border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface transition focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20" placeholder="Saya ingin bertanya tentang..." required></textarea>
                    </div>
                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-primary px-5 py-3 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container sm:w-auto">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">send</span><span>Kirim Email</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('serviceModal');
        const closeBtn = document.getElementById('closeServiceModal');
        if (!modal) return;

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
                try { openModal(JSON.parse(btn.dataset.serviceDetail)); } catch (e) { /* ignore */ }
            });
        });

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
    })();
</script>
@endpush
