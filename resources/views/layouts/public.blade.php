<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Unit Bahasa | Portal Akademik')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Unit Bahasa: informasi layanan tes, jadwal, tarif, berita, dan kontak.')">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24; line-height: 1; vertical-align: middle; }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: 0.01ms !important; animation-iteration-count: 1 !important; transition-duration: 0.01ms !important; }
        }
        .reveal { opacity: 0; transform: translateY(18px); transition: opacity .6s ease, transform .6s ease; }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }
        @media (prefers-reduced-motion: reduce) { .reveal { opacity: 1; transform: none; transition: none; } }
    </style>
</head>
<body class="bg-background font-sans text-on-surface antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-xl focus:bg-primary focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-on-primary focus:shadow-lg">Lewati ke konten</a>
    <x-public.navbar />
    <main id="konten-utama" class="flex-1">
        @yield('content')
    </main>
    <x-public.footer />
    @stack('scripts')
    <script>
        (function () {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // reveal on scroll
            const items = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-stagger');
            if (items.length) {
                if (reduce) {
                    items.forEach(el => el.classList.add('is-visible'));
                } else {
                    const io = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) { entry.target.classList.add('is-visible'); io.unobserve(entry.target); }
                        });
                    }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });
                    items.forEach(el => io.observe(el));
                }
            }

            // button ripple
            if (!reduce) {
                document.addEventListener('click', function (e) {
                    const btn = e.target.closest('.btn-primary, .btn-secondary');
                    if (!btn) return;
                    const rect = btn.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const ripple = document.createElement('span');
                    ripple.className = 'btn-ripple';
                    ripple.style.width = ripple.style.height = size + 'px';
                    ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
                    ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
                    btn.appendChild(ripple);
                    setTimeout(() => ripple.remove(), 600);
                });
            }

            // mailto form feedback
            document.querySelectorAll('[data-mailto-form]').forEach(function (form) {
                form.addEventListener('submit', function () {
                    const feedback = form.querySelector('[data-mailto-feedback]');
                    const btn = form.querySelector('button[type="submit"]');
                    if (feedback) feedback.classList.remove('hidden');
                    if (btn) {
                        btn.dataset.original = btn.innerHTML;
                        btn.disabled = true;
                        btn.classList.add('opacity-80');
                        btn.innerHTML = '<span class="material-symbols-outlined text-[18px]">hourglass_top</span><span>Membuka email...</span>';
                        setTimeout(function () {
                            btn.disabled = false;
                            btn.classList.remove('opacity-80');
                            btn.innerHTML = btn.dataset.original;
                            if (feedback) feedback.classList.add('hidden');
                        }, 1800);
                    }
                });
            });
        })();
    </script>
</body>
</html>
