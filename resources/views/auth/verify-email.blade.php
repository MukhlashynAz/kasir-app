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
                    Verifikasi Email
                </h1>

                <p class="mt-2 text-sm leading-6 text-gray-500">
                    Satu langkah lagi sebelum Anda mulai menggunakan KasirApp.
                </p>
            </div>

            {{-- Verification Card --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-7 shadow-xl shadow-gray-200/60 sm:p-8">

                {{-- Email Icon --}}
                <div class="mb-6 flex justify-center">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-green-50 text-green-600 ring-8 ring-green-50/50">
                        <svg
                            class="h-8 w-8"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8
                                   M5 19h14a2 2 0 002-2V7a2 2 0
                                   00-2-2H5a2 2 0 00-2 2v10a2 2
                                   0 002 2z"
                            />
                        </svg>
                    </div>
                </div>

                {{-- Message --}}
                <div class="text-center">
                    <p class="text-sm leading-6 text-gray-600">
                        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                    </p>
                </div>

                {{-- Success Status --}}
                @if (session('status') == 'verification-link-sent')
                    <div class="mt-6 rounded-xl border border-green-100 bg-green-50 px-4 py-4">
                        <div class="flex items-start gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-green-100 text-green-600">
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
                                        d="M5 13l4 4L19 7"
                                    />
                                </svg>
                            </div>

                            <p class="text-sm leading-6 text-green-700">
                                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="mt-7 space-y-3">

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf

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
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8
                                       M5 19h14a2 2 0 002-2V7a2 2 0
                                       00-2-2H5a2 2 0 00-2 2v10a2 2
                                       0 002 2z"
                                />
                            </svg>

                            Kirim Ulang Email Verifikasi
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="w-full rounded-xl border border-gray-200 bg-white px-6 py-3.5 text-sm font-semibold text-gray-600 transition hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:ring-offset-2"
                        >
                            Keluar dari Akun
                        </button>
                    </form>

                </div>
            </div>

            <p class="mt-6 text-center text-xs text-gray-400">
                Periksa folder spam atau promosi jika email belum terlihat di inbox.
            </p>

        </div>
    </div>
</x-guest-layout>