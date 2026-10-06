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
                Selamat Datang Kembali
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Masuk untuk melanjutkan ke KasirApp.
            </p>

        </div>

        {{-- Login Card --}}
        <div class="bg-white border border-gray-100 rounded-2xl shadow-xl shadow-gray-200/60 p-7 sm:p-8">

            <x-auth-session-status
                class="mb-5"
                :status="session('status')"
            />

            <form method="POST" action="{{ route('login') }}">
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
                        placeholder="Masukkan email"
                    />

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2"
                    />
                </div>

                {{-- Password --}}
                <div class="mt-5">
                    <x-input-label
                        for="password"
                        :value="__('Password')"
                        class="text-gray-700"
                    />

                    <x-text-input
                        id="password"
                        class="block mt-2 w-full rounded-xl border-gray-200 focus:border-green-500 focus:ring-green-500"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password"
                    />

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2"
                    />
                </div>

                {{-- Remember --}}
                <div class="mt-5 flex items-center justify-between">

                    <label
                        for="remember_me"
                        class="inline-flex items-center cursor-pointer"
                    >
                        <input
                            id="remember_me"
                            type="checkbox"
                            class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-500"
                            name="remember"
                        >

                        <span class="ms-2 text-sm text-gray-600">
                            Ingat saya
                        </span>
                    </label>

                    @if (Route::has('password.request'))
                        <a
                            class="text-sm text-green-600 hover:text-green-700 font-medium transition"
                            href="{{ route('password.request') }}"
                        >
                            Lupa password?
                        </a>
                    @endif

                </div>

                {{-- Button --}}
                <button
                    type="submit"
                    class="mt-7 w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-green-600 text-white font-semibold shadow-lg shadow-green-600/20 hover:bg-green-700 hover:-translate-y-0.5 transition"
                >
                    Masuk ke KasirApp
                </button>

            </form>

        </div>

        {{-- Back --}}
        <div class="text-center mt-6">
            <a
                href="/"
                class="text-sm text-gray-500 hover:text-green-600 transition"
            >
                ← Kembali ke halaman utama
            </a>
        </div>

    </div>
</div>
</x-guest-layout>
