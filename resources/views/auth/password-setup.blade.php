<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Buat Password - {{ config('app.name', 'KasirApp') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-white text-gray-900">

    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-6 py-12">

        {{-- Background Glow --}}
        <div class="absolute -top-32 -left-32 h-80 w-80 rounded-full bg-green-100/60 blur-3xl"></div>
        <div class="absolute -bottom-40 -right-32 h-96 w-96 rounded-full bg-emerald-100/60 blur-3xl"></div>

        <div class="relative z-10 w-full max-w-md">

            {{-- Logo --}}
            <div class="mb-8 text-center">

                <a href="/" class="inline-flex items-center gap-3">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-600 shadow-lg shadow-green-600/20">
                        <svg
                            class="h-6 w-6 text-white"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2
                                   3 .895 3 2-1.343 2-3 2m0-8c1.11 0
                                   2.08.402 2.599 1M12 8V7m0 1v8m0
                                   0v1m0-1c-1.11 0-2.08-.402-2.599-1
                                   M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>

                    <div class="text-left">
                        <div class="text-2xl font-bold tracking-tight text-gray-900">
                            Kasir<span class="text-green-600">App</span>
                        </div>

                        <div class="text-[9px] uppercase tracking-[0.18em] text-gray-400">
                            Smart Business Solution
                        </div>
                    </div>

                </a>

                <h1 class="mt-8 text-2xl font-bold text-gray-900">
                    Buat Password
                </h1>

                <p class="mt-2 text-sm leading-6 text-gray-500">
                    Siapkan password untuk mengaktifkan akses akun bisnis kamu.
                </p>

            </div>

            {{-- Setup Card --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-7 shadow-xl shadow-gray-200/60 sm:p-8">

                {{-- Account Info --}}
                <div class="mb-6 rounded-xl border border-green-100 bg-green-50 px-4 py-4">

                    <div class="flex items-start gap-3">

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-green-100 text-green-600">
                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0z
                                       M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                />
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-green-600">
                                Akun
                            </p>

                            <p class="mt-1 font-semibold text-gray-900">
                                {{ $user->name }}
                            </p>

                            <p class="mt-0.5 text-sm text-gray-500">
                                {{ $user->email }}
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">

                        <div class="flex items-start gap-3">

                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
                                <svg
                                    class="h-4 w-4"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0
                                           9 9 0 0118 0z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-red-800">
                                    Periksa kembali input kamu.
                                </p>

                                <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>

                    </div>
                @endif

                {{-- Form --}}
                <form
                    method="POST"
                    action="{{ route('password.setup.store', $token) }}"
                    class="space-y-5"
                >
                    @csrf

                    {{-- Password --}}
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
                            placeholder="Buat password"
                            class="block w-full rounded-xl border-gray-200 px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                        >
                    </div>

                    {{-- Password Confirmation --}}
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
                            placeholder="Ulangi password"
                            class="block w-full rounded-xl border-gray-200 px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                        >
                    </div>

                    {{-- Submit --}}
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-green-600 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:-translate-y-0.5 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                    >
                        Simpan Password
                    </button>

                </form>

            </div>

            {{-- Expiry Notice --}}
            <div class="mt-6 flex items-center justify-center gap-2 text-center text-xs text-gray-400">
                <svg
                    class="h-4 w-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0
                           9 9 0 0118 0z"
                    />
                </svg>

                <span>
                    Link setup password berlaku selama 48 jam.
                </span>
            </div>

        </div>
    </div>

</body>
</html>