<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Tes Bahasa - Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F7FC] text-[#0B1C30]">

<div class="min-h-screen">

    <header class="bg-[#00183B] text-white px-6 py-5">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold">UNIT BAHASA</h1>
                <p class="text-sm text-blue-200">Admin Management Panel</p>
            </div>
            <a href="{{ route('admin.dashboard') }}"
               class="bg-white/10 px-4 py-2 rounded-lg hover:bg-white/20">
                Kembali ke Dashboard
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto p-6 md:p-8">

        <div class="flex flex-col sm:flex-row justify-between gap-4 mb-7">
            <div>
                <h2 class="text-2xl font-bold">Jadwal Tes Bahasa</h2>
                <p class="text-gray-500 mt-1">
                    Kelola jadwal pelaksanaan tes bahasa Unit Bahasa.
                </p>
            </div>

            <a href="{{ route('admin.language-tests.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl text-center font-semibold">
                + Tambah Jadwal
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-5">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-4">No.</th>
                        <th class="p-4">Nama Tes</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Waktu</th>
                        <th class="p-4">Lokasi</th>
                        <th class="p-4">Tarif</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($languageTests as $test)
                        <tr class="border-t border-gray-100">
                            <td class="p-4">
                                {{ $loop->iteration + ($languageTests->currentPage() - 1) * $languageTests->perPage() }}
                            </td>
                            <td class="p-4 font-semibold">{{ $test->test_name }}</td>
                            <td class="p-4">{{ $test->test_date->format('d-m-Y') }}</td>
                            <td class="p-4">{{ $test->start_time }}</td>
                            <td class="p-4">{{ $test->location }}</td>
                            <td class="p-4">Rp{{ number_format($test->fee, 0, ',', '.') }}</td>
                            <td class="p-4">{{ ucfirst($test->status) }}</td>
                            <td class="p-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.language-tests.edit', $test) }}"
                                       class="text-blue-600 font-semibold">Edit</a>

                                    <form action="{{ route('admin.language-tests.destroy', $test) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-10 text-center text-gray-500">
                                Belum ada jadwal tes bahasa.
                                Silakan tambahkan jadwal baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $languageTests->links() }}
        </div>

    </main>
</div>

</body>
</html>