
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tarif Tes</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100 font-sans text-gray-800">

    <div class="mx-auto max-w-3xl px-6 py-10">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-primary">Tambah Tarif Tes</h1>
            <p class="mt-2 text-sm text-gray-500">
                Masukkan informasi tarif layanan tes bahasa.
            </p>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">

            <form action="{{ route('admin.test-fees.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-semibold">Nama Tes</label>
                    <input
                        type="text"
                        name="test_name"
                        value="{{ old('test_name') }}"
                        placeholder="Contoh: TOEFL ITP"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                        required
                    >
                    @error('test_name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-semibold">Keterangan</label>
                    <textarea
                        name="description"
                        rows="4"
                        placeholder="Masukkan keterangan tarif tes"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="mb-2 block text-sm font-semibold">Tarif (Rupiah)</label>
                    <input
                        type="number"
                        name="fee"
                        value="{{ old('fee') }}"
                        min="0"
                        step="1000"
                        placeholder="Contoh: 150000"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-blue-500 focus:outline-none"
                        required
                    >
                    @error('fee')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-7">
                    <label class="mb-2 block text-sm font-semibold">Status</label>
                    <select
                        name="status"
                        class="w-full rounded-lg border border-gray-300 bg-white px-4 py-3 focus:border-blue-500 focus:outline-none"
                        required
                    >
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap justify-end gap-3">
                    <a
                        href="{{ route('admin.test-fees.index') }}"
                        class="rounded-lg border border-gray-300 px-6 py-3 text-sm font-semibold hover:bg-gray-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-secondary px-6 py-3 text-sm font-semibold text-white hover:bg-primary"
                    >
                        Simpan Tarif
                    </button>
                </div>

            </form>
        </div>

    </div>

</body>
</html>
