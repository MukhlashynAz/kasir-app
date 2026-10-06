<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-6 py-12 bg-white relative overflow-hidden">

        {{-- Background Glow --}}
        <div class="absolute -top-32 -left-32 w-80 h-80 rounded-full bg-green-100/60 blur-3xl"></div>
        <div class="absolute -bottom-40 -right-32 w-96 h-96 rounded-full bg-emerald-100/60 blur-3xl"></div>

        <div class="relative z-10 w-full max-w-md">

            {{-- Logo --}}
            <div class="text-center mb-8">

                <a href="/" class="inline-flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-green-600 flex items-center justify-center shadow-lg shadow-green-600/20">
                        <svg
                            class="w-6 h-6 text-white"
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
                    Lupa Password?
                </h1>

                <p class="mt-2 text-sm leading-6 text-gray-500">
                    Masukkan email Anda dan kami akan mengirimkan link
                    untuk membuat password baru.
                </p>

            </div>

            {{-- Reset Card --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-7 shadow-xl shadow-gray-200/60 sm:p-8">

                {{-- Session Status --}}
                <x-auth-session-status
                    class="mb-5"
                    :status="session('status')"
                />

                {{-- Info --}}
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-100 bg-green-50 px-4 py-4">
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
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                            />
                        </svg>
                    </div>

                    <p class="text-sm leading-6 text-green-700">
                        Link reset password akan dikirim ke email yang terdaftar.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <x-input-label
                            for="email"
                            :value="__('Email')"
                            class="text-gray-700"
                        />

                        <x-text-input
                            id="email"
                            class="block mt-2 w-full rounded-xl border-gray-200 focus:border-green-500 focus:ring-green-500"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Masukkan email Anda"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Button --}}
                    <button
                        type="submit"
                        class="mt-7 w-full inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                    >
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
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 01-2-2V7a2 2 0 012-2H5a2 2 0 01-2 2v10a2 2 0 002 2z"
                            />
                        </svg>

                        Kirim Link Reset Password
                    </button>

                </form>

            </div>

            {{-- Back --}}
            <div class="mt-6 text-center">
                <a
                    href="{{ route('login') }}"
                    class="text-sm text-gray-500 transition hover:text-green-600"
                >
                    ← Kembali ke halaman login
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>