
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Tarif Tes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 font-sans text-gray-800">

    <div class="mx-auto max-w-7xl px-6 py-10">

        <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-3xl font-bold text-primary">
                    Pengelolaan Tarif Tes
                </h1>
                <p class="mt-2 text-sm text-gray-500">
                    Kelola informasi biaya layanan tes bahasa.
                </p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="rounded-lg border border-gray-300 bg-white px-5 py-3 text-sm font-semibold hover:bg-gray-50">
                    Kembali
                </a>

                <a href="{{ route('admin.test-fees.create') }}"
                   class="rounded-lg bg-secondary px-5 py-3 text-sm font-semibold text-white hover:bg-primary">
                    + Tambah Tarif
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th class="p-5">No.</th>
                            <th class="p-5">Nama Tes</th>
                            <th class="p-5">Keterangan</th>
                            <th class="p-5">Tarif</th>
                            <th class="p-5">Status</th>
                            <th class="p-5">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @forelse ($testFees as $fee)
                            <tr class="hover:bg-blue-50/50">
                                <td class="p-5">{{ $testFees->firstItem() + $loop->index }}</td>

                                <td class="p-5 font-semibold text-primary">
                                    {{ $fee->test_name }}
                                </td>

                                <td class="p-5 text-gray-500">
                                    {{ $fee->description ?? '-' }}
                                </td>

                                <td class="p-5 font-semibold">
                                    Rp {{ number_format($fee->fee, 0, ',', '.') }}
                                </td>

                                <td class="p-5">
                                    @if ($fee->status === 'aktif')
                                        <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="p-5">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.test-fees.edit', $fee) }}"
                                           class="font-semibold text-blue-600 hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.test-fees.destroy', $fee) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus tarif ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-semibold text-red-600 hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-10 text-center text-gray-500">
                                    Belum ada data tarif tes.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-100 p-5">
                {{ $testFees->links() }}
            </div>
        </div>

    </div>

</body>
</html>
