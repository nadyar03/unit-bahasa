@props(['title' => 'Dashboard', 'subtitle' => 'Panel pengelolaan Unit Bahasa'])

<header class="sticky top-0 z-20 border-b border-outline-variant bg-surface/95 backdrop-blur">
    <div class="flex min-h-20 items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <button type="button" @click="sidebarOpen = true" class="inline-flex items-center justify-center rounded-md border border-outline-variant bg-surface p-2.5 text-primary lg:hidden" aria-label="Buka menu">
                <span class="material-symbols-outlined" aria-hidden="true">menu</span>
            </button>
            <div class="min-w-0">
                <h1 class="truncate font-display text-xl font-bold text-primary sm:text-2xl">{{ $title }}</h1>
                <p class="mt-0.5 truncate text-sm text-on-surface-variant">{{ $subtitle }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden items-center gap-2.5 border-r border-outline-variant pr-3 sm:flex">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-secondary-container font-display text-sm font-bold text-primary">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-on-surface">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <span class="text-xs text-on-surface-variant">{{ ucfirst(auth()->user()->role ?? 'admin') }}</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center gap-2 rounded-md border border-error/20 bg-error-container/40 px-3.5 py-2 text-sm font-semibold text-error transition-colors hover:bg-error-container">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</header>
