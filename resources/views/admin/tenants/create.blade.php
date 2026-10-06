<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-100 text-green-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3m6-12h6m-6 4h6m-6 4h3"
                        />
                    </svg>
                </div>

                <div>
                    <h2 class="text-xl font-bold tracking-tight text-gray-900">
                        Tambah Tenant
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Buat bisnis baru dan akun Owner untuk tenant.
                    </p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="relative min-h-[calc(100vh-65px)] overflow-hidden bg-gray-50/70 py-8">

        {{-- Background decoration --}}
        <div class="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-green-100/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-32 h-96 w-96 rounded-full bg-emerald-100/50 blur-3xl"></div>

        <div class="relative mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            {{-- Validation Error --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-100 bg-red-50 p-5">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-100 text-red-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 9v4m0 4h.01M10.29 3.86l-7.82 14a2 2 0 001.74 3h15.58a2 2 0 001.74-3l-7.82-14a2 2 0 00-3.48 0z"
                                />
                            </svg>
                        </div>

                        <div>
                            <div class="font-semibold text-red-800">
                                Ada data yang perlu diperbaiki.
                            </div>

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
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                {{-- Card Header --}}
                <div class="border-b border-gray-100 px-6 py-6 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 4v16m8-8H4"
                                />
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-lg font-bold text-gray-900">
                                Informasi Tenant
                            </h1>

                            <p class="mt-1 text-sm text-gray-500">
                                Lengkapi data bisnis dan Owner yang akan mengelola akun.
                            </p>
                        </div>
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.tenants.store') }}"
                    class="px-6 py-7 sm:px-8 sm:py-8"
                >
                    @csrf

                    {{-- DATA BISNIS --}}
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-50 text-green-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M3 21h18M5 21V5a2 2 0 012-2h10a2 2 0 012 2v16M9 7h2m-2 4h2m-2 4h2m4-8h2m-2 4h2m-2 4h2"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-base font-bold text-gray-900">
                                    Data Bisnis
                                </h2>

                                <p class="mt-0.5 text-sm text-gray-500">
                                    Informasi dasar bisnis yang akan menggunakan aplikasi.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        {{-- Business Name --}}
                        <div class="sm:col-span-2">
                            <label
                                for="business_name"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Nama Bisnis <span class="text-green-600">*</span>
                            </label>

                            <input
                                id="business_name"
                                type="text"
                                name="business_name"
                                value="{{ old('business_name') }}"
                                required
                                autofocus
                                class="block w-full rounded-xl border-gray-200 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="Contoh: Kopi Senja"
                            >
                        </div>

                        {{-- Business Type --}}
                        <div>
                            <label
                                for="business_type"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Jenis Bisnis
                            </label>

                            <input
                                id="business_type"
                                type="text"
                                name="business_type"
                                value="{{ old('business_type') }}"
                                class="block w-full rounded-xl border-gray-200 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="Contoh: Cafe"
                            >
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label
                                for="phone"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Nomor Telepon
                            </label>

                            <input
                                id="phone"
                                type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                class="block w-full rounded-xl border-gray-200 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="08xxxxxxxxxx"
                            >
                        </div>

                        {{-- Business Email --}}
                        <div>
                            <label
                                for="email"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Email Bisnis
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="block w-full rounded-xl border-gray-200 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="bisnis@example.com"
                            >
                        </div>

                        {{-- Address --}}
                        <div class="sm:col-span-2">
                            <label
                                for="address"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Alamat
                            </label>

                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                class="block w-full rounded-xl border-gray-200 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="Alamat lengkap bisnis"
                            >{{ old('address') }}</textarea>
                        </div>

                    </div>

                    <div class="my-8 border-t border-gray-100"></div>

                    {{-- DATA OWNER --}}
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-green-50 text-green-600">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-base font-bold text-gray-900">
                                    Data Owner
                                </h2>

                                <p class="mt-0.5 text-sm text-gray-500">
                                    Owner akan menerima invitation untuk membuat password sendiri.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        {{-- Owner Name --}}
                        <div>
                            <label
                                for="owner_name"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Nama Owner <span class="text-green-600">*</span>
                            </label>

                            <input
                                id="owner_name"
                                type="text"
                                name="owner_name"
                                value="{{ old('owner_name') }}"
                                required
                                class="block w-full rounded-xl border-gray-200 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="Nama lengkap Owner"
                            >
                        </div>

                        {{-- Owner Email --}}
                        <div>
                            <label
                                for="owner_email"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Email Owner <span class="text-green-600">*</span>
                            </label>

                            <input
                                id="owner_email"
                                type="email"
                                name="owner_email"
                                value="{{ old('owner_email') }}"
                                required
                                class="block w-full rounded-xl border-gray-200 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="owner@example.com"
                            >
                        </div>

                    </div>

                    {{-- Invitation Info --}}
                    <div class="mt-6 flex items-start gap-3 rounded-xl border border-green-100 bg-green-50 px-4 py-4">
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-green-100 text-green-600">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                />
                            </svg>
                        </div>

                        <div>
                            <p class="text-sm font-semibold text-green-800">
                                Invitation Owner
                            </p>

                            <p class="mt-0.5 text-sm leading-6 text-green-700">
                                Invitation setup password akan dikirim ke email Owner
                                setelah tenant berhasil dibuat.
                            </p>
                        </div>
                    </div>

                    {{-- BUTTON --}}
                    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-gray-100 pt-6 sm:flex-row sm:items-center sm:justify-end">

                        <a
                            href="{{ route('admin.tenants.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 transition hover:border-green-200 hover:bg-green-50 hover:text-green-700"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:bg-green-700 hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 4v16m8-8H4"
                                />
                            </svg>

                            Buat Tenant
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>