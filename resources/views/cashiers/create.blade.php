<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-gray-900">
                Tambah Kasir
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Buat akun kasir untuk bisnis kamu.
            </p>
        </div>
    </x-slot>

    <div class="relative min-h-full overflow-hidden bg-gray-50 py-8">

        {{-- Background Glow --}}
        <div class="pointer-events-none absolute -left-40 -top-40 h-80 w-80 rounded-full bg-green-100/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-40 h-96 w-96 rounded-full bg-emerald-100/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- Error --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                    <div class="flex items-start gap-3">

                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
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
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0
                                       9 9 0 0118 0z"
                                />
                            </svg>
                        </div>

                        <div>
                            <p class="font-semibold text-red-800">
                                Ada data yang perlu diperbaiki.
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

            {{-- Main Card --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-xl shadow-gray-200/50">

                {{-- Card Header --}}
                <div class="border-b border-gray-100 px-6 py-6 sm:px-8">
                    <div class="flex items-start gap-4">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg
                                class="h-6 w-6"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 21v-2a4 4 0 00-4-4H6a4 4 0
                                       00-4 4v2m8-8a4 4 0 100-8 4 4 0
                                       000 8zm6-3a4 4 0 110 8m0-8a4
                                       4 0 010 8zm0 0h2a4 4 0 014 4v1"
                                />
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">
                                Informasi Kasir
                            </h1>

                            <p class="mt-1 text-sm leading-6 text-gray-500">
                                Masukkan data akun yang akan digunakan untuk mengakses sistem kasir.
                            </p>
                        </div>

                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('cashiers.store') }}"
                    class="px-6 py-7 sm:px-8"
                >
                    @csrf

                    {{-- Account Information --}}
                    <div class="space-y-5">

                        {{-- Nama --}}
                        <div>
                            <label
                                for="name"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Nama Kasir *
                            </label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                maxlength="255"
                                autocomplete="name"
                                class="block w-full rounded-xl border-gray-200 px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="Contoh: Budi"
                            >
                        </div>

                        {{-- Email --}}
                        <div>
                            <label
                                for="email"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Email Kasir *
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                maxlength="255"
                                autocomplete="email"
                                class="block w-full rounded-xl border-gray-200 px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="kasir@example.com"
                            >
                        </div>

                        {{-- Password --}}
                        <div>
                            <label
                                for="password"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Password *
                            </label>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                class="block w-full rounded-xl border-gray-200 px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="Masukkan password"
                            >

                            <p class="mt-2 text-xs text-gray-500">
                                Gunakan password yang sesuai dengan ketentuan keamanan sistem.
                            </p>
                        </div>

                        {{-- Konfirmasi Password --}}
                        <div>
                            <label
                                for="password_confirmation"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Konfirmasi Password *
                            </label>

                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                class="block w-full rounded-xl border-gray-200 px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="Ulangi password"
                            >
                        </div>

                    </div>

                    {{-- Divider --}}
                    <div class="my-8 border-t border-gray-100"></div>

                    {{-- Access Information --}}
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600">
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
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955
                                           11.955 0 0112 2.944a11.955
                                           11.955 0 01-8.618 3.04A12.02
                                           12.02 0 003 9c0 5.591 3.824
                                           10.29 9 11.622C17.176
                                           19.29 21 14.591 21 9c0-.655
                                          -.082-1.291-.236-1.904z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-base font-semibold text-gray-900">
                                    Akses Akun
                                </h2>

                                <p class="mt-1 text-sm text-gray-500">
                                    Informasi ini ditentukan otomatis oleh sistem.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

                        {{-- Business --}}
                        <div class="rounded-xl border border-gray-100 bg-gray-50 px-5 py-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Bisnis
                            </p>

                            <p class="mt-1 font-semibold text-gray-900">
                                {{ auth()->user()->business->name }}
                            </p>

                            <p class="mt-1 text-xs leading-5 text-gray-500">
                                Kasir otomatis terhubung ke bisnis ini.
                            </p>
                        </div>

                        {{-- Role --}}
                        <div class="rounded-xl border border-gray-100 bg-gray-50 px-5 py-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Role
                            </p>

                            <div class="mt-1 flex items-center gap-2">
                                <span class="inline-flex items-center rounded-lg bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                    Kasir
                                </span>
                            </div>

                            <p class="mt-2 text-xs leading-5 text-gray-500">
                                Role ditentukan otomatis oleh sistem.
                            </p>
                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-6">

                        <a
                            href="{{ route('cashiers.index') }}"
                            class="rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:border-gray-300 hover:bg-gray-50"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:-translate-y-0.5 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                        >
                            Buat Kasir
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>