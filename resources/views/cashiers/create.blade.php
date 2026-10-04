<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-900">
                Tambah Kasir
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Buat akun kasir untuk bisnis kamu.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                    <p class="font-semibold text-red-800">
                        Ada data yang perlu diperbaiki.
                    </p>

                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

                <div class="border-b border-gray-100 px-6 py-5 sm:px-8">
                    <h1 class="text-lg font-semibold text-gray-900">
                        Informasi Kasir
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Masukkan data akun yang akan digunakan untuk mengakses sistem kasir.
                    </p>
                </div>

                <form
                    method="POST"
                    action="{{ route('cashiers.store') }}"
                    class="px-6 py-6 sm:px-8"
                >
                    @csrf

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
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500"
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
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500"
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
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500"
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
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Ulangi password"
                            >
                        </div>

                    </div>

                    <div class="my-8 border-t border-gray-100"></div>

                    {{-- Business --}}
                    <div>
                        <h2 class="text-base font-semibold text-gray-900">
                            Akses Akun
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Informasi ini ditentukan otomatis oleh sistem.
                        </p>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div class="rounded-xl bg-gray-50 px-4 py-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Bisnis
                            </p>

                            <p class="mt-1 font-semibold text-gray-900">
                                {{ auth()->user()->business->name }}
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Kasir otomatis terhubung ke bisnis ini.
                            </p>
                        </div>

                        <div class="rounded-xl bg-gray-50 px-4 py-4">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Role
                            </p>

                            <p class="mt-1 font-semibold text-gray-900">
                                Kasir
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Role ditentukan otomatis oleh sistem.
                            </p>
                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-6">

                        <a
                            href="{{ route('cashiers.index') }}"
                            class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2"
                        >
                            Buat Kasir
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>