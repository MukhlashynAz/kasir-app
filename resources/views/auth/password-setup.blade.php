<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Buat Password - {{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 text-gray-900">

    <div class="flex min-h-screen items-center justify-center px-4 py-8">

        <div class="w-full max-w-md">

            <div class="mb-6 text-center">
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                    Buat Password
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Siapkan password untuk mengaktifkan akses akun bisnis kamu.
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-6 rounded-xl bg-gray-50 px-4 py-3">
                    <p class="text-sm text-gray-500">
                        Akun
                    </p>

                    <p class="mt-1 font-semibold text-gray-900">
                        {{ $user->name }}
                    </p>

                    <p class="mt-0.5 text-sm text-gray-500">
                        {{ $user->email }}
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                        <p class="text-sm font-semibold text-red-800">
                            Periksa kembali input kamu.
                        </p>

                        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('password.setup.store', $token) }}"
                    class="space-y-5"
                >
                    @csrf

                    <div>
                        <label
                            for="password"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autofocus
                            autocomplete="new-password"
                            class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label
                            for="password_confirmation"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Konfirmasi Password
                        </label>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-gray-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2"
                    >
                        Simpan Password
                    </button>
                </form>

            </div>

            <p class="mt-6 text-center text-xs text-gray-400">
                Link setup password berlaku selama 48 jam.
            </p>

        </div>

    </div>

</body>
</html>