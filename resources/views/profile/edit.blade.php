<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-gray-900">
                Profil
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Kelola informasi akun dan keamanan password kamu.
            </p>
        </div>
    </x-slot>

    <div class="relative min-h-screen overflow-hidden bg-gray-50 py-10 sm:py-12">

        {{-- Soft Emerald Glow --}}
        <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-emerald-200/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-emerald-100/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Informasi Profil --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:shadow-md">
                <div class="border-b border-gray-100 bg-gradient-to-r from-emerald-50/80 to-white px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-base font-bold text-gray-900">
                                Informasi Profil
                            </h3>

                            <p class="mt-0.5 text-sm text-gray-500">
                                Perbarui nama dan alamat email akun kamu.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            {{-- Update Password --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:shadow-md">
                <div class="border-b border-gray-100 bg-gradient-to-r from-emerald-50/80 to-white px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 7a3 3 0 11-6 0 3 3 0 016 0zM6 21v-2a6 6 0 0112 0v2M19 11l2 2m0 0l-2 2m2-2h-5"
                                />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-base font-bold text-gray-900">
                                Ubah Password
                            </h3>

                            <p class="mt-0.5 text-sm text-gray-500">
                                Pastikan akun kamu menggunakan password yang kuat.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            {{-- Delete Account --}}
            <div class="overflow-hidden rounded-2xl border border-red-100 bg-white shadow-sm">
                <div class="border-b border-red-100 bg-red-50/60 px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600">
                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-3l-1-1H8a1 1 0 00-1 1v2m-2 0h14"
                                />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-base font-bold text-gray-900">
                                Hapus Akun
                            </h3>

                            <p class="mt-0.5 text-sm text-red-600">
                                Tindakan ini bersifat permanen.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>