@php
    $navItems = [
        ['label' => 'Beranda', 'href' => route('home') . '#beranda'],
        ['label' => 'Profil', 'href' => route('home') . '#profil'],
        ['label' => 'Layanan', 'href' => route('home') . '#layanan'],
        ['label' => 'Jadwal Tes', 'href' => route('home') . '#jadwal'],
        ['label' => 'Tarif', 'href' => route('home') . '#tarif'],
        ['label' => 'Berita', 'href' => route('home') . '#berita'],
        ['label' => 'Galeri', 'href' => route('home') . '#galeri'],
        ['label' => 'Kontak', 'href' => route('home') . '#kontak'],
    ];
@endphp
<div x-data="{ open: false, scrolled: false }"
     x-init="scrolled = window.scrollY > 10; window.addEventListener('scroll', () => { scrolled = window.scrollY > 10 }, { passive: true })"
     class="fixed inset-x-0 top-0 z-50 px-3 pt-3 sm:px-5 sm:pt-4">
    <header class="mx-auto max-w-7xl rounded-2xl border transition-all duration-300"
            :class="scrolled ? 'border-outline-variant/80 bg-surface/96 shadow-lg backdrop-blur-md' : 'border-outline-variant/50 bg-surface/90 shadow-md backdrop-blur-sm'">
        <div class="flex h-[68px] items-center justify-between gap-4 px-4 sm:px-5 lg:px-6">
            <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-3 rounded-md focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary text-on-primary shadow-sm transition-transform duration-200 group-hover:scale-105">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">translate</span>
                </div>
                <div class="min-w-0">
                    <p class="truncate font-display text-[17px] font-bold leading-tight text-primary">Unit Bahasa</p>
                    <p class="hidden truncate text-[11px] font-medium tracking-wide text-on-surface-variant sm:block">Pusat Layanan Bahasa</p>
                </div>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 xl:flex">
                @foreach($navItems as $item)
                    <a href="{{ $item['href'] }}" class="rounded-md px-3 py-2 text-sm font-medium text-on-surface-variant transition-colors duration-150 hover:bg-surface-container-low hover:text-primary">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-2 xl:flex">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg border border-outline bg-transparent px-4 py-2.5 text-sm font-semibold text-primary transition-all duration-150 hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                    <span>Masuk Admin</span>
                </a>
            </div>

            <button type="button" @click="open = !open"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-outline-variant bg-surface text-primary transition hover:bg-surface-container-low xl:hidden"
                    :aria-expanded="open.toString()" aria-controls="mobile-nav" aria-label="Buka menu navigasi">
                <span class="material-symbols-outlined" x-show="!open" aria-hidden="true">menu</span>
                <span class="material-symbols-outlined" x-show="open" x-cloak aria-hidden="true">close</span>
            </button>
        </div>

        <div id="mobile-nav" x-show="open" x-cloak x-transition.origin.top.duration.200ms @click.outside="open = false" @keydown.escape.window="open = false"
             class="border-t border-outline-variant/70 px-4 pb-4 pt-3 xl:hidden">
            <nav aria-label="Navigasi mobile" class="flex flex-col gap-1">
                @foreach($navItems as $item)
                    <a href="{{ $item['href'] }}" @click="open = false" class="rounded-lg px-3 py-2.5 text-sm font-medium text-on-surface-variant transition hover:bg-surface-container-low hover:text-primary">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="mt-3 border-t border-outline-variant/70 pt-3">
                <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-outline bg-transparent px-4 py-2.5 text-sm font-semibold text-primary transition hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                    <span>Masuk Admin</span>
                </a>
            </div>
        </div>
    </header>
</div>
{{-- Spacer agar konten tidak tertutup navbar fixed --}}
<div class="h-[92px] sm:h-[100px]" aria-hidden="true"></div>
