<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold text-gray-900">
                Tambah Tenant
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Buat bisnis baru dan akun Owner untuk tenant.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">
                    <div class="font-semibold text-red-800">
                        Ada data yang perlu diperbaiki.
                    </div>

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
                        Informasi Tenant
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Lengkapi data bisnis dan Owner yang akan mengelola akun.
                    </p>
                </div>

                <form
                    method="POST"
                    action="{{ route('admin.tenants.store') }}"
                    class="px-6 py-6 sm:px-8"
                >
                    @csrf

                    {{-- DATA BISNIS --}}

                    <div>
                        <h2 class="text-base font-semibold text-gray-900">
                            Data Bisnis
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Informasi dasar bisnis yang akan menggunakan aplikasi.
                        </p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label
                                for="business_name"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Nama Bisnis *
                            </label>

                            <input
                                id="business_name"
                                type="text"
                                name="business_name"
                                value="{{ old('business_name') }}"
                                required
                                autofocus
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Contoh: Kopi Senja"
                            >
                        </div>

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
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Contoh: Cafe"
                            >
                        </div>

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
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="08xxxxxxxxxx"
                            >
                        </div>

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
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="bisnis@example.com"
                            >
                        </div>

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
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Alamat lengkap bisnis"
                            >{{ old('address') }}</textarea>
                        </div>

                    </div>

                    <div class="my-8 border-t border-gray-100"></div>

                    {{-- DATA OWNER --}}

                    <div>
                        <h2 class="text-base font-semibold text-gray-900">
                            Data Owner
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Owner akan menerima invitation untuk membuat password sendiri.
                        </p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <label
                                for="owner_name"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Nama Owner *
                            </label>

                            <input
                                id="owner_name"
                                type="text"
                                name="owner_name"
                                value="{{ old('owner_name') }}"
                                required
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Nama lengkap Owner"
                            >
                        </div>

                        <div>
                            <label
                                for="owner_email"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Email Owner *
                            </label>

                            <input
                                id="owner_email"
                                type="email"
                                name="owner_email"
                                value="{{ old('owner_email') }}"
                                required
                                class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="owner@example.com"
                            >
                        </div>

                    </div>

                    <div class="mt-4 rounded-xl bg-gray-50 px-4 py-3">
                        <p class="text-sm text-gray-600">
                            Invitation setup password akan dikirim ke email Owner
                            setelah tenant berhasil dibuat.
                        </p>
                    </div>

                    {{-- BUTTON --}}

                    <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-6">

                        <a
                            href="{{ route('admin.tenants.index') }}"
                            class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2"
                        >
                            Buat Tenant
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>