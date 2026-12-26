
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Unit Bahasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F7FC] font-sans text-[#0B1C30]">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-[#00183B] text-white min-h-screen hidden md:flex flex-col">
        <div class="p-6 border-b border-white/10">
            <h1 class="text-xl font-bold">UNIT BAHASA</h1>
            <p class="text-xs text-blue-200 mt-1">Admin Management Panel</p>
        </div>

        <nav class="p-4 space-y-2 flex-1">
            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-3 rounded-xl bg-blue-600 font-semibold">
                Dashboard
            </a>

            <a href="{{ route('admin.language-tests.index') }}"
               class="block px-4 py-3 rounded-xl hover:bg-white/10">
                Jadwal Tes Bahasa
            </a>

            <a href="{{ route('admin.test-fees.index') }}"
               class="block px-4 py-3 rounded-xl hover:bg-white/10">
                Tarif Tes Bahasa
            </a>

            <a href="#" class="block px-4 py-3 rounded-xl hover:bg-white/10">
                Berita
            </a>

            <a href="#" class="block px-4 py-3 rounded-xl hover:bg-white/10">
                Pengumuman
            </a>

            <a href="#" class="block px-4 py-3 rounded-xl hover:bg-white/10">
                Manajemen Pengguna
            </a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <a href="/" target="_blank"
               class="block text-center bg-white/10 hover:bg-white/20 rounded-xl py-3 text-sm">
                Lihat Website
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 min-w-0">

        <!-- Header -->
        <header class="bg-white border-b border-gray-200 px-5 md:px-8 py-5 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">Dashboard</h2>
                <p class="text-sm text-gray-500">Panel pengelolaan Unit Bahasa</p>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden sm:block text-right">
                    <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ auth()->user()->role }}</p>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-100">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        <div class="p-5 md:p-8 space-y-8">

            <!-- Welcome -->
            <section class="rounded-2xl bg-gradient-to-r from-[#00183B] to-[#2563EB] p-7 md:p-10 text-white">
                <p class="text-blue-200 text-sm mb-2">Selamat datang di panel admin</p>
                <h1 class="text-2xl md:text-3xl font-bold">
                    Halo, {{ auth()->user()->name }}!
                </h1>
                <p class="mt-3 text-blue-100 max-w-xl text-sm leading-relaxed">
                    Kelola informasi, jadwal tes bahasa, tarif layanan, berita,
                    dan pengumuman Unit Bahasa melalui halaman administrasi ini.
                </p>
            </section>

            <!-- Statistics -->
            <section>
                <div class="mb-5">
                    <h3 class="text-lg font-bold">Ringkasan Pengelolaan</h3>
                    <p class="text-sm text-gray-500">Informasi singkat aktivitas website.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    <a href="{{ route('admin.language-tests.index') }}"
                       class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                        <p class="text-sm text-gray-500">Jadwal Tes</p>
                        <h3 class="text-3xl font-bold mt-3">Kelola</h3>
                        <p class="text-xs text-blue-600 mt-2">Data jadwal tes bahasa →</p>
                    </a>

                    <a href="{{ route('admin.test-fees.index') }}"
                       class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                        <p class="text-sm text-gray-500">Tarif Tes</p>
                        <h3 class="text-3xl font-bold mt-3">Kelola</h3>
                        <p class="text-xs text-blue-600 mt-2">Informasi tarif layanan →</p>
                    </a>

                    <a href="#"
                       class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                        <p class="text-sm text-gray-500">Berita</p>
                        <h3 class="text-3xl font-bold mt-3">Kelola</h3>
                        <p class="text-xs text-blue-600 mt-2">Artikel website</p>
                    </a>

                    <a href="#"
                       class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                        <p class="text-sm text-gray-500">Pengumuman</p>
                        <h3 class="text-3xl font-bold mt-3">Kelola</h3>
                        <p class="text-xs text-blue-600 mt-2">Informasi pengumuman</p>
                    </a>

                </div>
            </section>

            <!-- Management Menu -->
            <section>
                <div class="mb-5">
                    <h3 class="text-lg font-bold">Menu Pengelolaan</h3>
                    <p class="text-sm text-gray-500">Pilih bagian yang ingin dikelola.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    <a href="{{ route('admin.language-tests.index') }}"
                       class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition block">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">J</div>
                        <h4 class="font-bold mt-4">Jadwal Tes Bahasa</h4>
                        <p class="text-sm text-gray-500 mt-2 leading-relaxed">
                            Kelola jadwal dan informasi pelaksanaan tes bahasa.
                        </p>
                        <p class="text-sm text-blue-600 font-semibold mt-5">
                            Buka Pengelolaan →
                        </p>
                    </a>

                    <a href="{{ route('admin.test-fees.index') }}"
                       class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md hover:-translate-y-1 transition block">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">T</div>
                        <h4 class="font-bold mt-4">Tarif Tes Bahasa</h4>
                        <p class="text-sm text-gray-500 mt-2">Kelola biaya dan informasi tarif setiap jenis tes.</p>
                        <p class="text-sm text-blue-600 font-semibold mt-5">Buka Pengelolaan →</p>
                    </a>

                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">B</div>
                        <h4 class="font-bold mt-4">Berita</h4>
                        <p class="text-sm text-gray-500 mt-2">Kelola artikel dan berita terbaru Unit Bahasa.</p>
                        <p class="text-sm text-gray-400 font-semibold mt-5">Segera tersedia</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">P</div>
                        <h4 class="font-bold mt-4">Pengumuman</h4>
                        <p class="text-sm text-gray-500 mt-2">Kelola informasi dan pengumuman untuk pengunjung.</p>
                        <p class="text-sm text-gray-400 font-semibold mt-5">Segera tersedia</p>
                    </div>

                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">M</div>
                        <h4 class="font-bold mt-4">Manajemen Pengguna</h4>
                        <p class="text-sm text-gray-500 mt-2">Kelola akun administrator dan editor.</p>
                        <p class="text-sm text-gray-400 font-semibold mt-5">Segera tersedia</p>
                    </div>

                </div>
            </section>

        </div>
    </main>
</div>

</body>
</html>
