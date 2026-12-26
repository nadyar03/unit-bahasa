<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal Tes - Unit Bahasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F7FC] text-[#0B1C30]">

<header class="bg-[#00183B] text-white px-6 py-5">
    <div class="max-w-5xl mx-auto">
        <h1 class="text-xl font-bold">UNIT BAHASA</h1>
        <p class="text-sm text-blue-200">Admin Management Panel</p>
    </div>
</header>

<main class="max-w-5xl mx-auto p-6 md:p-8">

    <div class="mb-7">
        <a href="{{ route('admin.language-tests.index') }}"
           class="text-blue-600 text-sm font-semibold">
            ← Kembali ke Jadwal Tes
        </a>
        <h2 class="text-2xl font-bold mt-4">Edit Jadwal Tes</h2>
        <p class="text-gray-500 mt-1">Perbarui informasi jadwal tes bahasa.</p>
    </div>

    <form action="{{ route('admin.language-tests.update', $languageTest) }}"
          method="POST"
          class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8 space-y-5">

        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-4 rounded-xl">
                <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
                <ul class="list-disc pl-5 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div>
            <label class="block text-sm font-semibold mb-2">Nama Tes</label>
            <input type="text" name="test_name"
                   value="{{ old('test_name', $languageTest->test_name) }}"
                   class="w-full border border-gray-300 rounded-xl px-4 py-3"
                   required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-semibold mb-2">Tanggal Tes</label>
                <input type="date" name="test_date"
                       value="{{ old('test_date', $languageTest->test_date->format('Y-m-d')) }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3"
                       required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Lokasi Tes</label>
                <input type="text" name="location"
                       value="{{ old('location', $languageTest->location) }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3"
                       required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Waktu Mulai</label>
                <input type="time" name="start_time"
                       value="{{ old('start_time', $languageTest->start_time) }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3"
                       required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Waktu Selesai</label>
                <input type="time" name="end_time"
                       value="{{ old('end_time', $languageTest->end_time) }}"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Kuota Peserta</label>
                <input type="number" name="quota"
                       value="{{ old('quota', $languageTest->quota) }}"
                       min="0"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3"
                       required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Tarif Tes (Rp)</label>
                <input type="number" name="fee"
                       value="{{ old('fee', $languageTest->fee) }}"
                       min="0" step="0.01"
                       class="w-full border border-gray-300 rounded-xl px-4 py-3"
                       required>
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Deskripsi</label>
            <textarea name="description" rows="4"
                      class="w-full border border-gray-300 rounded-xl px-4 py-3">{{ old('description', $languageTest->description) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Status</label>
            <select name="status"
                    class="w-full border border-gray-300 rounded-xl px-4 py-3"
                    required>
                <option value="tersedia" @selected(old('status', $languageTest->status) == 'tersedia')>Tersedia</option>
                <option value="penuh" @selected(old('status', $languageTest->status) == 'penuh')>Penuh</option>
                <option value="ditutup" @selected(old('status', $languageTest->status) == 'ditutup')>Ditutup</option>
            </select>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.language-tests.index') }}"
               class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl text-center font-semibold">
                Batal
            </a>
        </div>

    </form>
</main>

</body>
</html>