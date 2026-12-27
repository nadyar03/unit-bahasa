@php
    $navItems = [
        ['label' => 'Beranda', 'href' => route('home') . '#beranda'],
        ['label' => 'Profil', 'href' => route('home') . '#profil'],
        ['label' => 'Layanan', 'href' => route('home') . '#layanan'],
        ['label' => 'Jadwal', 'href' => route('home') . '#jadwal'],
        ['label' => 'Tarif', 'href' => route('home') . '#tarif'],
        ['label' => 'Berita', 'href' => route('home') . '#berita'],
        ['label' => 'Fasilitas', 'href' => route('home') . '#fasilitas'],
        ['label' => 'Galeri', 'href' => route('home') . '#galeri'],
        ['label' => 'Kontak', 'href' => route('home') . '#kontak'],
    ];
    $setting = \Illuminate\Support\Facades\Schema::hasTable('site_settings') ? \App\Models\SiteSetting::query()->first() : null;
    $siteName = $setting->site_name ?? 'Unit Bahasa';
    $tagline = $setting->tagline ?? 'Pusat Layanan Bahasa';
    $logoUrl = $setting?->logo_url;
@endphp
<div x-data="{ open: false, scrolled: false, activeSection: '' }"
     x-init="
        scrolled = window.scrollY > 10;
        window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 }, { passive: true });
        const sections = Array.from(document.querySelectorAll('section[id]'));
        const setActive = () => {
            const y = window.scrollY + 140;
            let current = '';
            sections.forEach(s => { if (s.offsetTop <= y) current = s.id; });
            activeSection = current || (window.location.pathname === '/' ? 'beranda' : '');
        };
        setActive();
        window.addEventListener('scroll', setActive, { passive: true });
        window.addEventListener('hashchange', setActive);
     "
     class="fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
    <header class="mx-auto max-w-7xl rounded-2xl border transition-all duration-300"
            :class="scrolled ? 'border-outline-variant/80 bg-surface/95 shadow-[0_10px_30px_-18px_rgba(18,59,99,0.45)] backdrop-blur-xl' : 'border-white/60 bg-surface/88 shadow-[0_8px_24px_-18px_rgba(18,59,99,0.35)] backdrop-blur-md'">
        <div class="flex h-[72px] items-center justify-between gap-4 px-4 sm:px-5 lg:px-6">
            <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-3 rounded-xl focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="h-10 w-10 shrink-0 rounded-xl object-contain bg-surface-container-low p-1 ring-1 ring-outline-variant/60">
                @else
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-primary to-secondary text-on-primary shadow-sm transition-transform duration-200 group-hover:scale-105">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">translate</span>
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="truncate font-display text-[17px] font-extrabold leading-tight tracking-tight text-primary">{{ $siteName }}</p>
                    <p class="hidden truncate text-[11px] font-semibold tracking-[0.12em] text-on-surface-variant/90 uppercase sm:block">{{ $tagline }}</p>
                </div>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-0.5 xl:flex">
                @foreach($navItems as $item)
                    @php $sectionId = \Illuminate\Support\Str::after($item['href'], '#'); @endphp
                    <a href="{{ $item['href'] }}"
                       data-nav-link="{{ $sectionId }}"
                       :class="activeSection === '{{ $sectionId }}' ? 'bg-secondary-container/70 text-primary shadow-sm' : 'text-on-surface-variant'"
                       class="relative rounded-lg px-3 py-2 text-[13px] font-semibold transition-all duration-200 hover:bg-secondary-container/60 hover:text-primary">
                        {{ $item['label'] }}
                        <span class="absolute inset-x-3 -bottom-0.5 h-0.5 rounded-full bg-secondary transition-opacity duration-200" :class="activeSection === '{{ $sectionId }}' ? 'opacity-100' : 'opacity-0'"></span>
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-2 xl:flex">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl border border-outline-variant bg-surface px-4 py-2.5 text-sm font-semibold text-primary transition-all duration-200 hover:-translate-y-0.5 hover:border-secondary/40 hover:bg-surface-container-low hover:shadow-sm active:scale-[0.98]">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                    <span>Masuk Admin</span>
                </a>
            </div>

            <button type="button" @click="open = !open"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-outline-variant bg-surface text-primary transition duration-200 hover:bg-surface-container-low active:scale-95 xl:hidden"
                    :aria-expanded="open.toString()" aria-controls="mobile-nav" aria-label="Buka menu navigasi">
                <span class="material-symbols-outlined transition-transform duration-200" :class="open ? 'rotate-90' : ''" x-text="open ? 'close' : 'menu'" aria-hidden="true"></span>
            </button>
        </div>

        <div id="mobile-nav" x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             @click.outside="open = false" @keydown.escape.window="open = false"
             class="border-t border-outline-variant/70 px-4 pb-4 pt-3 xl:hidden">
            <nav aria-label="Navigasi mobile" class="grid gap-1 sm:grid-cols-2">
                @foreach($navItems as $item)
                    @php $sectionId = \Illuminate\Support\Str::after($item['href'], '#'); @endphp
                    <a href="{{ $item['href'] }}" @click="open = false"
                       :class="activeSection === '{{ $sectionId }}' ? 'bg-secondary-container/70 text-primary' : 'text-on-surface-variant'"
                       class="rounded-xl px-3 py-2.5 text-sm font-medium transition hover:bg-surface-container-low hover:text-primary">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="mt-3 border-t border-outline-variant/70 pt-3">
                <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-outline-variant bg-surface px-4 py-3 text-sm font-semibold text-primary transition hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                    <span>Masuk Admin</span>
                </a>
            </div>
        </div>
    </header>
</div>
<div class="h-[96px] sm:h-[104px]" aria-hidden="true"></div>
