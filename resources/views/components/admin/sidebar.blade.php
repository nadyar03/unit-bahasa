@php
    $linkBase = 'flex items-center gap-3 rounded-md px-3.5 py-2.5 text-sm font-semibold transition-colors duration-150';
    $linkActive = 'bg-accent text-on-accent shadow-sm';
    $linkIdle = 'text-secondary-container hover:bg-primary hover:text-on-primary';
    $user = auth()->user();
    $isAdmin = $user && $user->role === 'admin';
@endphp

<aside class="fixed inset-y-0 left-0 z-40 flex w-72 shrink-0 flex-col overflow-y-auto border-r border-primary/40 bg-primary-container text-on-primary transition-transform duration-200 lg:static lg:inset-auto lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

    <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-accent text-on-accent shadow-sm">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">translate</span>
        </div>
        <div class="flex min-w-0 flex-col">
            <span class="font-display text-lg font-bold leading-tight text-on-primary">Unit Bahasa</span>
            <span class="text-[11px] font-medium tracking-wide text-secondary-container">Admin Portal</span>
        </div>
        <button type="button" @click="sidebarOpen = false" class="ml-auto rounded-md p-1.5 text-secondary-container hover:bg-primary lg:hidden" aria-label="Tutup menu">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
    </div>

    <nav aria-label="Navigasi admin" class="flex flex-1 flex-col gap-6 p-4">
        <div class="flex flex-col gap-1">
            <span class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-secondary-container/70">Dashboard</span>
            <a href="{{ route('admin.dashboard') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.dashboard') ? $linkActive : $linkIdle }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">dashboard</span>
                <span>Dashboard</span>
            </a>
        </div>

        <div class="flex flex-col gap-1">
            <span class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-secondary-container/70">Pengelolaan</span>
            <a href="{{ route('admin.language-tests.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.language-tests.*') ? $linkActive : $linkIdle }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">calendar_month</span>
                <span>Jadwal Tes Bahasa</span>
            </a>
            <a href="{{ route('admin.test-fees.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.test-fees.*') ? $linkActive : $linkIdle }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">payments</span>
                <span>Informasi Tarif</span>
            </a>
            <a href="{{ route('admin.services.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.services.*') ? $linkActive : $linkIdle }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">school</span>
                <span>Layanan Tes</span>
            </a>
            <a href="{{ route('admin.posts.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.posts.*') ? $linkActive : $linkIdle }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">campaign</span>
                <span>Berita &amp; Pengumuman</span>
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.galleries.*') ? $linkActive : $linkIdle }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">photo_library</span>
                <span>Galeri</span>
            </a>
            <a href="{{ route('admin.facilities.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.facilities.*') ? $linkActive : $linkIdle }}">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">apartment</span>
                <span>Fasilitas</span>
            </a>
        </div>

        @if ($isAdmin)
            <div class="flex flex-col gap-1">
                <span class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-secondary-container/70">Sistem</span>
                <a href="{{ route('admin.users.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.users.*') ? $linkActive : $linkIdle }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">group</span>
                    <span>Manajemen Pengguna</span>
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.settings.*') ? $linkActive : $linkIdle }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">settings</span>
                    <span>Pengaturan Website</span>
                </a>
            </div>
        @endif
    </nav>

    <div class="border-t border-white/10 p-4">
        <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between rounded-md bg-primary px-3.5 py-2.5 text-sm font-semibold text-secondary-container transition-colors hover:text-on-primary">
            <span class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                <span>Lihat Website</span>
            </span>
        </a>
    </div>
</aside>
