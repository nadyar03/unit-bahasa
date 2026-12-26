<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Unit Bahasa')</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24; line-height: 1; vertical-align: middle; }
    </style>
</head>
<body class="bg-background font-sans text-on-surface antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen lg:flex">
        <div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-primary-container/40 lg:hidden"></div>

        <x-admin.sidebar />

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            <x-admin.topbar :title="trim($__env->yieldContent('page_title', 'Dashboard'))" :subtitle="trim($__env->yieldContent('page_subtitle', 'Panel pengelolaan Unit Bahasa'))" />

            <main class="flex-1 p-5 md:p-8">
                <div class="mx-auto flex max-w-7xl flex-col gap-6">
                    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-on-surface-variant">
                        <a href="{{ route('admin.dashboard') }}" class="font-semibold text-primary hover:text-primary-container">Admin</a>
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
                        <span class="truncate">{{ trim($__env->yieldContent('page_title', 'Dashboard')) }}</span>
                    </nav>
                    <x-admin.flash />
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
