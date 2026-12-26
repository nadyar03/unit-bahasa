<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Unit Bahasa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8F9FF] flex items-center justify-center px-5">

    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-xl">
        <div class="mb-8 text-center">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#00183B] text-2xl font-bold text-white">
                UB
            </div>

            <h1 class="text-2xl font-bold text-[#00183B]">
                Unit Bahasa
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Silakan masuk ke panel administrator
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 p-3 text-sm text-red-600">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-blue-600"
                    placeholder="Masukkan email"
                >
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 outline-none focus:border-blue-600"
                    placeholder="Masukkan password"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-[#00183B] py-3 font-semibold text-white transition hover:bg-blue-800"
            >
                Masuk ke Dashboard
            </button>
        </form>

        <a href="/" class="mt-6 block text-center text-sm text-gray-500 hover:text-blue-600">
            ← Kembali ke Beranda
        </a>
    </div>

</body>
</html>
