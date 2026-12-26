@php
    $setting = \Illuminate\Support\Facades\Schema::hasTable('site_settings') ? \App\Models\SiteSetting::query()->first() : null;
    $siteName = $setting->site_name ?? 'Unit Bahasa';
    $email = $setting->email ?? 'unitbahasa@kampus.ac.id';
    $phone = $setting->phone ?? '-';
    $whatsapp = $setting->whatsapp ?? '';
    $address = $setting->address ?? 'Alamat kampus (informasi lengkap tersedia di Unit Bahasa).';
@endphp
<footer class="border-t border-primary/20 bg-primary-container text-on-primary-container">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:px-8">
        <div class="lg:col-span-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-accent text-on-accent">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">translate</span>
                </div>
                <div>
                    <p class="font-display text-lg font-bold leading-tight text-on-primary">{{ $siteName }}</p>
                    <p class="text-xs text-secondary-container">Pusat Layanan Bahasa</p>
                </div>
            </div>
            <p class="mt-5 max-w-sm text-sm leading-relaxed text-secondary-container">
                Pusat layanan informasi, pengujian, kursus, dan penerjemahan bahasa bagi civitas akademika serta masyarakat umum.
            </p>
        </div>

        <div class="lg:col-span-2">
            <h4 class="font-display text-base font-semibold text-on-primary">Navigasi</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-secondary-container">
                <li><a href="{{ route('home') }}#profil" class="transition hover:text-on-primary">Profil</a></li>
                <li><a href="{{ route('home') }}#layanan" class="transition hover:text-on-primary">Layanan</a></li>
                <li><a href="{{ route('home') }}#jadwal" class="transition hover:text-on-primary">Jadwal Tes</a></li>
                <li><a href="{{ route('home') }}#tarif" class="transition hover:text-on-primary">Tarif</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h4 class="font-display text-base font-semibold text-on-primary">Informasi</h4>
            <ul class="mt-4 space-y-2.5 text-sm text-secondary-container">
                <li><a href="{{ route('home') }}#berita" class="transition hover:text-on-primary">Berita & Pengumuman</a></li>
                <li><a href="{{ route('home') }}#galeri" class="transition hover:text-on-primary">Galeri</a></li>
                <li><a href="{{ route('home') }}#faq" class="transition hover:text-on-primary">FAQ</a></li>
                <li><a href="{{ route('login') }}" class="transition hover:text-on-primary">Masuk Admin</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h4 class="font-display text-base font-semibold text-on-primary">Kontak</h4>
            <ul class="mt-4 space-y-3 text-sm text-secondary-container">
                <li class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined mt-0.5 text-[18px] text-accent" aria-hidden="true">location_on</span>
                    <span>{{ $address }}</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined mt-0.5 text-[18px] text-accent" aria-hidden="true">mail</span>
                    <a href="mailto:{{ $email }}" class="transition hover:text-on-primary">{{ $email }}</a>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="material-symbols-outlined mt-0.5 text-[18px] text-accent" aria-hidden="true">call</span>
                    <span>{{ $phone }}{{ $whatsapp ? ' / ' . $whatsapp : '' }}</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-3 px-4 py-5 text-xs text-secondary-container sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <p>© {{ date('Y') }} {{ $siteName }}. Seluruh hak cipta dilindungi.</p>
            <p>Portal Informasi & Layanan Bahasa</p>
        </div>
    </div>
</footer>
