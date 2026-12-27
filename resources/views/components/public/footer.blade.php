@php
    $setting = \Illuminate\Support\Facades\Schema::hasTable('site_settings') ? \App\Models\SiteSetting::query()->first() : null;
    $siteName = $setting->site_name ?? 'Unit Bahasa';
    $tagline = $setting->tagline ?? 'Pusat Layanan Bahasa';
    $email = $setting->email ?? 'unitbahasa@kampus.ac.id';
    $phone = $setting->phone ?? '-';
    $whatsapp = $setting->whatsapp ?? '';
    $address = $setting->address ?? 'Alamat kampus (informasi lengkap tersedia di Unit Bahasa).';
    $logoUrl = $setting?->logo_url;
@endphp
<footer class="relative overflow-hidden bg-primary-container text-on-primary-container">
    <div class="pointer-events-none absolute inset-0 opacity-40" style="background-image: radial-gradient(circle at 15% 20%, rgba(85,184,176,.28), transparent 35%), radial-gradient(circle at 85% 10%, rgba(242,182,109,.22), transparent 30%);"></div>
    <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-16">
        <div class="lg:col-span-4">
            <div class="flex items-center gap-3">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="h-11 w-11 rounded-xl bg-white/10 object-contain p-1 ring-1 ring-white/15">
                @else
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-accent text-on-accent shadow-sm">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">translate</span>
                    </div>
                @endif
                <div>
                    <p class="font-display text-lg font-extrabold leading-tight tracking-tight text-white">{{ $siteName }}</p>
                    <p class="text-xs font-medium tracking-wide text-[#cfe7ef]">{{ $tagline }}</p>
                </div>
            </div>
            <p class="mt-5 max-w-sm text-sm leading-relaxed text-[#d6e8ef]">
                Pusat layanan informasi, pengujian, kursus, dan penerjemahan bahasa bagi civitas akademika serta masyarakat umum.
            </p>
            <div class="mt-6 flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1.5 text-[11px] font-semibold text-white ring-1 ring-white/10"><span class="material-symbols-outlined text-[14px]">verified</span>Resmi & Terpercaya</span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1.5 text-[11px] font-semibold text-white ring-1 ring-white/10"><span class="material-symbols-outlined text-[14px]">school</span>Ramah Mahasiswa</span>
            </div>
        </div>

        <div class="lg:col-span-2">
            <h4 class="font-display text-base font-bold text-white">Navigasi</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-[#d6e8ef]">
                <li><a href="{{ route('home') }}#profil" class="transition hover:text-white">Profil</a></li>
                <li><a href="{{ route('home') }}#layanan" class="transition hover:text-white">Layanan</a></li>
                <li><a href="{{ route('home') }}#jadwal" class="transition hover:text-white">Jadwal Tes</a></li>
                <li><a href="{{ route('home') }}#tarif" class="transition hover:text-white">Tarif</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h4 class="font-display text-base font-bold text-white">Informasi</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-[#d6e8ef]">
                <li><a href="{{ route('home') }}#berita" class="transition hover:text-white">Berita & Pengumuman</a></li>
                <li><a href="{{ route('home') }}#fasilitas" class="transition hover:text-white">Fasilitas</a></li>
                <li><a href="{{ route('home') }}#galeri" class="transition hover:text-white">Galeri</a></li>
                <li><a href="{{ route('home') }}#faq" class="transition hover:text-white">FAQ</a></li>
                <li><a href="{{ route('login') }}" class="transition hover:text-white">Masuk Admin</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h4 class="font-display text-base font-bold text-white">Kontak</h4>
            <ul class="mt-4 space-y-3 text-sm text-[#d6e8ef]">
                <li class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined mt-0.5 text-[18px] text-accent" aria-hidden="true">location_on</span>
                    <span>{{ $address }}</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined mt-0.5 text-[18px] text-accent" aria-hidden="true">mail</span>
                    <a href="mailto:{{ $email }}" class="break-all transition hover:text-white">{{ $email }}</a>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined mt-0.5 text-[18px] text-accent" aria-hidden="true">call</span>
                    <span>{{ $phone }}{{ $whatsapp ? ' / ' . $whatsapp : '' }}</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="relative border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-3 px-4 py-5 text-xs text-[#cfe1ea] sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <p>© {{ date('Y') }} {{ $siteName }}. Seluruh hak cipta dilindungi.</p>
            <p class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[14px] text-accent">auto_awesome</span>Portal Informasi & Layanan Bahasa</p>
        </div>
    </div>
</footer>
