<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-gray-900">
                Tambah Kategori
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Tambahkan kategori baru untuk mengelompokkan produk bisnis kamu.
            </p>
        </div>
    </x-slot>

    <div class="relative min-h-full overflow-hidden bg-gray-50 py-8">

        {{-- Background Glow --}}
        <div class="pointer-events-none absolute -left-40 -top-40 h-80 w-80 rounded-full bg-green-100/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-40 -right-40 h-96 w-96 rounded-full bg-emerald-100/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

            {{-- Error Message --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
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
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">
                                Informasi Kategori
                            </h1>

                            <p class="mt-1 text-sm leading-6 text-gray-500">
                                Masukkan nama dan gambar untuk kategori produk baru.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Form --}}
                <form
                    method="POST"
                    action="{{ route('categories.store') }}"
                    enctype="multipart/form-data"
                    class="px-6 py-7 sm:px-8"
                >
                    @csrf

                    <div class="space-y-6">

                        {{-- Nama Kategori --}}
                        <div>
                            <label
                                for="name"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Nama Kategori
                                <span class="text-green-600">*</span>
                            </label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                maxlength="255"
                                class="block w-full rounded-xl border-gray-200 px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                                placeholder="Contoh: Makanan, Minuman, Snack"
                            >
                        </div>

                        {{-- Gambar Kategori --}}
                        <div>
                            <label
                                for="image"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Gambar Kategori
                            </label>

                            <div class="rounded-2xl border border-dashed border-gray-200 bg-gray-50 p-5 transition hover:border-green-300 hover:bg-green-50/30">
                                <input
                                    id="image"
                                    type="file"
                                    name="image"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    class="block w-full text-sm text-gray-700 file:mr-4 file:rounded-xl file:border-0 file:bg-green-100 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-green-700 file:transition hover:file:bg-green-200"
                                >

                                <div class="mt-3 flex items-start gap-2">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>

                                    <p class="text-xs leading-5 text-gray-500">
                                        JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-100 pt-6">

                        <a
                            href="{{ route('categories.index') }}"
                            class="rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:border-gray-300 hover:bg-gray-50"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-green-600/20 transition hover:-translate-y-0.5 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Kategori
                        </button>

                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>