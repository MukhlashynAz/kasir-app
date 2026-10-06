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
                    Daftarkan Bisnis
                </h1>

                <p class="mt-2 text-sm leading-6 text-gray-500">
                    Buat akun bisnis dan mulai kelola usaha Anda dengan lebih mudah.
                </p>
            </div>

            {{-- Register Card --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-7 shadow-xl shadow-gray-200/60 sm:p-8">

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    {{-- Business Name --}}
                    <div>
                        <x-input-label
                            for="business_name"
                            :value="__('Nama Bisnis')"
                            class="text-gray-700"
                        />

                        <x-text-input
                            id="business_name"
                            class="block mt-2 w-full rounded-xl border-gray-200 focus:border-green-500 focus:ring-green-500"
                            type="text"
                            name="business_name"
                            :value="old('business_name')"
                            required
                            autofocus
                            placeholder="Masukkan nama bisnis"
                        />

                        <x-input-error
                            :messages="$errors->get('business_name')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Business Type --}}
                    <div>
                        <x-input-label
                            for="business_type"
                            :value="__('Jenis Bisnis')"
                            class="text-gray-700"
                        />

                        <x-text-input
                            id="business_type"
                            class="block mt-2 w-full rounded-xl border-gray-200 focus:border-green-500 focus:ring-green-500"
                            type="text"
                            name="business_type"
                            :value="old('business_type')"
                            placeholder="Contoh: Cafe, Toko, Laundry"
                        />

                        <x-input-error
                            :messages="$errors->get('business_type')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Owner Name --}}
                    <div>
                        <x-input-label
                            for="name"
                            :value="__('Nama Pemilik')"
                            class="text-gray-700"
                        />

                        <x-text-input
                            id="name"
                            class="block mt-2 w-full rounded-xl border-gray-200 focus:border-green-500 focus:ring-green-500"
                            type="text"
                            name="name"
                            :value="old('name')"
                            required
                            placeholder="Masukkan nama pemilik"
                        />

                        <x-input-error
                            :messages="$errors->get('name')"
                            class="mt-2"
                        />
                    </div>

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
                            autocomplete="username"
                            placeholder="Masukkan email"
                        />

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Password --}}
                    <div>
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
                            autocomplete="new-password"
                            placeholder="Buat password"
                        />

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Password Confirmation --}}
                    <div>
                        <x-input-label
                            for="password_confirmation"
                            :value="__('Konfirmasi Password')"
                            class="text-gray-700"
                        />

                        <x-text-input
                            id="password_confirmation"
                            class="block mt-2 w-full rounded-xl border-gray-200 focus:border-green-500 focus:ring-green-500"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi password"
                        />

                        <x-input-error
                            :messages="$errors->get('password_confirmation')"
                            class="mt-2"
                        />
                    </div>

                    {{-- Actions --}}
                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:-translate-y-0.5 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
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
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3
                                       M12 15a4 4 0 100-8 4 4 0 000 8z
                                       M4 20a8 8 0 0116 0"
                                />
                            </svg>

                            Daftar Bisnis
                        </button>
                    </div>

                </form>
            </div>

            {{-- Login Link --}}
            <div class="mt-6 text-center">
                <span class="text-sm text-gray-500">
                    Sudah punya akun?
                </span>

                <a
                    href="{{ route('login') }}"
                    class="ml-1 text-sm font-medium text-green-600 transition hover:text-green-700"
                >
                    Masuk di sini
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>