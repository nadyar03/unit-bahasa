
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unit Bahasa | Portal Akademik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background font-sans text-on-surface">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 border-b border-gray-200 bg-white/95 shadow-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="#beranda" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary text-xl font-bold text-white">UB</div>
                <div>
                    <h1 class="text-lg font-bold text-primary">UNIT BAHASA</h1>
                    <p class="text-xs text-gray-500">Pusat Layanan Bahasa</p>
                </div>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-semibold text-gray-600 md:flex">
                <a href="#beranda" class="hover:text-secondary">Beranda</a>
                <a href="#profil" class="hover:text-secondary">Profil</a>
                <a href="#layanan" class="hover:text-secondary">Layanan</a>
                <a href="#jadwal" class="hover:text-secondary">Jadwal Tes</a>
                <a href="#tarif" class="hover:text-secondary">Tarif</a>
                <a href="#kontak" class="hover:text-secondary">Kontak</a>
            </nav>

            <a href="#jadwal" class="hidden rounded-lg bg-secondary px-5 py-3 text-sm font-semibold text-white transition hover:bg-primary md:block">
                Cek Jadwal Tes
            </a>
        </div>
    </header>

    <main>

        <!-- HERO -->
        <section id="beranda" class="overflow-hidden bg-gradient-to-br from-primary via-primary-container to-secondary text-white">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 py-16 md:grid-cols-2 md:py-24">

                <div>
                    <span class="inline-block rounded-full border border-white/30 bg-white/10 px-4 py-2 text-xs font-semibold tracking-widest">
                        PORTAL RESMI UNIT BAHASA
                    </span>

                    <h2 class="mt-7 text-4xl font-bold leading-tight md:text-5xl lg:text-6xl" style="font-family: 'Red Hat Text', sans-serif">
                        Pusat Layanan dan Pengujian Kemampuan Bahasa
                    </h2>

                    <p class="mt-6 max-w-xl text-base leading-relaxed text-blue-100 md:text-lg">
                        Temukan informasi layanan tes bahasa, jadwal pelaksanaan,
                        serta tarif pengujian dalam satu portal informasi Unit Bahasa.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="#jadwal" class="rounded-lg bg-white px-7 py-3.5 font-bold text-primary shadow-lg transition hover:bg-blue-100">
                            Lihat Jadwal Tes
                        </a>

                        <a href="#profil" class="rounded-lg border border-white/50 px-7 py-3.5 font-semibold text-white transition hover:bg-white/10">
                            Tentang Kami
                        </a>
                    </div>

                    <div class="mt-12 grid max-w-md grid-cols-3 gap-5 border-t border-white/20 pt-7">
                        <div>
                            <p class="text-2xl font-bold">4</p>
                            <p class="mt-1 text-xs text-blue-100">Jenis Layanan</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold">24/7</p>
                            <p class="mt-1 text-xs text-blue-100">Akses Informasi</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold">1</p>
                            <p class="mt-1 text-xs text-blue-100">Portal Informasi</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute -inset-4 rounded-3xl bg-white/10 blur-2xl"></div>
                    <img
                        src="{{ asset('images/beranda/image_1.png') }}"
                        alt="Kegiatan Unit Bahasa"
                        class="relative h-[330px] w-full rounded-2xl border border-white/20 object-cover shadow-2xl md:h-[460px]"
                    >
                </div>

            </div>
        </section>

        <!-- PROFIL -->
        <section id="profil" class="overflow-hidden bg-white py-20 md:py-24">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 md:grid-cols-2">

                <div class="w-full">
                    <img
                        src="{{ asset('images/beranda/image_2.png') }}"
                        alt="Profil Unit Bahasa"
                        class="block h-[300px] w-full rounded-2xl object-cover shadow-lg md:h-[420px]"
                    >
                </div>

                <div class="max-w-xl">
                    <p class="font-bold tracking-widest text-secondary">TENTANG KAMI</p>

                    <h2 class="mt-4 text-3xl font-bold leading-tight text-primary md:text-4xl" style="font-family: 'Red Hat Text', sans-serif">
                        Mendukung Peningkatan Kompetensi Bahasa
                    </h2>

                    <p class="mt-6 leading-relaxed text-gray-600">
                        Unit Bahasa merupakan pusat layanan informasi dan pengujian
                        kemampuan bahasa. Kami menyediakan berbagai informasi
                        mengenai program tes, jadwal pelaksanaan, serta tarif
                        layanan bagi mahasiswa dan masyarakat.
                    </p>

                    <p class="mt-4 leading-relaxed text-gray-600">
                        Melalui portal ini, pengunjung dapat memperoleh informasi
                        layanan secara lebih mudah, jelas, dan terorganisasi.
                    </p>

                    <a href="#layanan" class="mt-7 inline-flex items-center gap-2 font-bold text-secondary transition hover:text-primary">
                        Lihat Layanan <span>→</span>
                    </a>
                </div>

            </div>
        </section>

        <!-- LAYANAN -->
        <section id="layanan" class="bg-background py-20 md:py-24">
            <div class="mx-auto max-w-7xl px-6">

                <div class="mx-auto mb-12 max-w-2xl text-center">
                    <p class="font-bold tracking-widest text-secondary">PROGRAM KAMI</p>
                    <h2 class="mt-3 text-3xl font-bold text-primary md:text-4xl" style="font-family: 'Red Hat Text', sans-serif">
                        Layanan Tes Bahasa
                    </h2>
                    <p class="mt-4 leading-relaxed text-gray-500">
                        Pilihan layanan pengujian kemampuan bahasa yang tersedia.
                    </p>
                </div>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ([
                        ['TOEFL ITP', 'T', 'Pengujian kemampuan bahasa Inggris melalui format TOEFL ITP.'],
                        ['EPT', 'E', 'English Proficiency Test untuk mengukur kemampuan bahasa Inggris.'],
                        ['TOAFL', 'A', 'Pengujian kemampuan bahasa Arab.'],
                        ['UKBI', 'U', 'Uji Kemahiran Berbahasa Indonesia.']
                    ] as $layanan)

                        <article class="group rounded-2xl border border-gray-100 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">
                            <div class="flex h-14 w-14 items-center justify-center rounded-xl bg-blue-50 text-2xl font-bold text-secondary transition group-hover:bg-primary group-hover:text-white">
                                {{ $layanan[1] }}
                            </div>

                            <h3 class="mt-6 text-xl font-bold text-primary">{{ $layanan[0] }}</h3>

                            <p class="mt-3 text-sm leading-relaxed text-gray-500">
                                {{ $layanan[2] }}
                            </p>

                            <a href="#jadwal" class="mt-6 inline-block text-sm font-bold text-secondary">
                                Lihat Informasi →
                            </a>
                        </article>

                    @endforeach
                </div>
            </div>
        </section>

        <!-- JADWAL TES -->
        <section id="jadwal" class="bg-white py-20 md:py-24">
            <div class="mx-auto max-w-7xl px-6">

                <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                    <div>
                        <p class="font-bold tracking-widest text-secondary">INFORMASI PENDAFTARAN</p>
                        <h2 class="mt-3 text-3xl font-bold text-primary md:text-4xl" style="font-family: 'Red Hat Text', sans-serif">
                            Jadwal Tes Bahasa
                        </h2>
                        <p class="mt-3 text-gray-500">
                            Informasi pelaksanaan pengujian kemampuan bahasa.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-blue-50 px-4 py-2 text-xs font-bold text-secondary">
                        INFORMASI JADWAL
                    </span>
                </div>

                <div class="overflow-hidden rounded-2xl border border-gray-200 shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[650px] text-left">
                            <thead class="bg-primary text-sm text-white">
                                <tr>
                                    <th class="p-5">Jenis Tes</th>
                                    <th class="p-5">Tanggal</th>
                                    <th class="p-5">Waktu</th>
                                    <th class="p-5">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100 text-sm">
                                @forelse ($languageTests as $test)
                                    <tr class="transition hover:bg-blue-50/50">
                                        <td class="p-5 font-bold text-primary">
                                            {{ $test->test_name }}
                                        </td>

                                        <td class="p-5 text-gray-500">
                                            {{ $test->test_date->format('d-m-Y') }}
                                        </td>

                                        <td class="p-5 text-gray-500">
                                            {{ \Carbon\Carbon::parse($test->start_time)->format('H:i') }}
                                            @if ($test->end_time)
                                                - {{ \Carbon\Carbon::parse($test->end_time)->format('H:i') }}
                                            @endif
                                        </td>

                                        <td class="p-5">
                                            @if ($test->status === 'tersedia')
                                                <span class="rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                                    Tersedia
                                                </span>
                                            @elseif ($test->status === 'penuh')
                                                <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                                    Penuh
                                                </span>
                                            @else
                                                <span class="rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                                                    Ditutup
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-8 text-center text-gray-500">
                                            Belum ada jadwal tes yang tersedia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <p class="mt-4 text-xs text-gray-400">
                    *Jadwal diperbarui oleh pengelola Unit Bahasa.
                </p>
            </div>
        </section>

        <!-- TARIF TES -->
        <section id="tarif" class="bg-background py-20 md:py-24">
            <div class="mx-auto max-w-7xl px-6">

                <div class="mx-auto mb-12 max-w-2xl text-center">
                    <p class="font-bold tracking-widest text-secondary">BIAYA PENGUJIAN</p>
                    <h2 class="mt-3 text-3xl font-bold text-primary md:text-4xl" style="font-family: 'Red Hat Text', sans-serif">
                        Informasi Tarif Tes
                    </h2>
                    <p class="mt-4 text-gray-500">
                        Informasi biaya untuk setiap layanan pengujian bahasa.
                    </p>
                </div>

                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    @forelse ($testFees as $fee)
                        <article class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 font-bold text-secondary">
                                {{ strtoupper(substr($fee->test_name, 0, 1)) }}
                            </div>

                            <h3 class="mt-6 text-xl font-bold text-primary">
                                {{ $fee->test_name }}
                            </h3>

                            <p class="mt-3 min-h-12 text-sm leading-relaxed text-gray-500">
                                {{ $fee->description ?: 'Informasi biaya layanan dan ketentuan pendaftaran tes.' }}
                            </p>

                            <div class="mt-7 border-t border-gray-100 pt-5">
                                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                    Biaya Tes
                                </p>

                                <p class="mt-2 text-2xl font-bold text-secondary">
                                    Rp{{ number_format((float) $fee->fee, 0, ',', '.') }}
                                </p>
                            </div>

                        </article>
                    @empty
                        <div class="col-span-full rounded-2xl border border-gray-200 bg-white p-10 text-center">
                            <p class="font-semibold text-primary">
                                Informasi tarif tes belum tersedia.
                            </p>
                            <p class="mt-2 text-sm text-gray-500">
                                Silakan hubungi Unit Bahasa untuk mendapatkan informasi lebih lanjut.
                            </p>
                        </div>
                    @endforelse

                </div>
            </div>
        </section>

        <!-- BERITA DAN PENGUMUMAN -->
        <section class="bg-white py-20 md:py-24">
            <div class="mx-auto max-w-7xl px-6">

                <div class="mb-10">
                    <p class="font-bold tracking-widest text-secondary">INFORMASI TERBARU</p>
                    <h2 class="mt-3 text-3xl font-bold text-primary md:text-4xl" style="font-family: 'Red Hat Text', sans-serif">
                        Berita & Pengumuman
                    </h2>
                </div>

                <div class="grid gap-8 md:grid-cols-2">

                    <article class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:shadow-xl">
                        <img
                            src="{{ asset('images/beranda/image_3.png') }}"
                            alt="Kegiatan Unit Bahasa"
                            class="h-64 w-full object-cover"
                        >

                        <div class="p-7">
                            <span class="rounded-full bg-blue-50 px-3 py-1.5 text-xs font-bold text-secondary">
                                BERITA
                            </span>

                            <h3 class="mt-5 text-xl font-bold text-primary">
                                Informasi Kegiatan Unit Bahasa
                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-gray-500">
                                Informasi mengenai kegiatan, program, dan layanan Unit Bahasa.
                            </p>
                        </div>
                    </article>

                    <article class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:shadow-xl">
                        <img
                            src="{{ asset('images/beranda/image_4.png') }}"
                            alt="Pengumuman Unit Bahasa"
                            class="h-64 w-full object-cover"
                        >

                        <div class="p-7">
                            <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                PENGUMUMAN
                            </span>

                            <h3 class="mt-5 text-xl font-bold text-primary">
                                Pengumuman Layanan Tes Bahasa
                            </h3>

                            <p class="mt-3 text-sm leading-relaxed text-gray-500">
                                Informasi terbaru mengenai jadwal dan layanan pengujian bahasa.
                            </p>
                        </div>
                    </article>

                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer id="kontak" class="bg-primary text-white">
        <div class="mx-auto grid max-w-7xl gap-12 px-6 py-14 md:grid-cols-3">

            <div>
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 font-bold">
                        UB
                    </div>
                    <h2 class="text-xl font-bold">UNIT BAHASA</h2>
                </div>

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-blue-100">
                    Portal informasi layanan pengujian kemampuan bahasa,
                    jadwal tes, dan informasi tarif Unit Bahasa.
                </p>
            </div>

            <div>
                <h3 class="mb-5 font-bold">Navigasi</h3>

                <div class="grid grid-cols-2 gap-4 text-sm text-blue-100">
                    <a href="#beranda" class="hover:text-white">Beranda</a>
                    <a href="#profil" class="hover:text-white">Profil</a>
                    <a href="#layanan" class="hover:text-white">Layanan</a>
                    <a href="#jadwal" class="hover:text-white">Jadwal Tes</a>
                    <a href="#tarif" class="hover:text-white">Tarif</a>
                    <a href="#kontak" class="hover:text-white">Kontak</a>
                </div>
            </div>

            <div>
                <h3 class="mb-5 font-bold">Informasi Kontak</h3>
                <p class="text-sm leading-relaxed text-blue-100">
                    Informasi alamat, nomor telepon, dan email resmi
                    dapat ditambahkan melalui pengaturan Unit Bahasa.
                </p>
            </div>

        </div>

        <div class="border-t border-white/15">
            <div class="mx-auto max-w-7xl px-6 py-6 text-center text-xs text-blue-200">
                © {{ date('Y') }} Unit Bahasa. Semua hak dilindungi.
            </div>
        </div>
    </footer>

</body>
</html>
