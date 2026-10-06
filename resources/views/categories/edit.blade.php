<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold tracking-tight text-gray-900">
                Edit Kategori
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi dan gambar kategori produk.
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
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m1.5-8.5a2.121 2.121 0 113 3L12 15l-4 1 1-4 7.5-7.5z"/>
                            </svg>
                        </div>

                        <div>
                            <h1 class="text-lg font-semibold text-gray-900">
                                Informasi Kategori
                            </h1>

                            <p class="mt-1 text-sm leading-6 text-gray-500">
                                Perbarui nama atau gambar kategori yang sudah ada.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Form --}}
                <form
                    method="POST"
                    action="{{ route('categories.update', $category) }}"
                    enctype="multipart/form-data"
                    class="px-6 py-7 sm:px-8"
                >
                    @csrf
                    @method('PUT')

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
                            value="{{ old('name', $category->name) }}"
                            required
                            autofocus
                            maxlength="255"
                            class="block w-full rounded-xl border-gray-200 px-4 py-3 text-sm shadow-sm transition focus:border-green-500 focus:ring-green-500"
                            placeholder="Contoh: Makanan, Minuman, Snack"
                        >
                    </div>

                    <div class="my-8 border-t border-gray-100"></div>

                    {{-- Gambar Kategori --}}
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-50 text-green-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>

                            <div>
                                <h2 class="text-base font-semibold text-gray-900">
                                    Gambar Kategori
                                </h2>

                                <p class="mt-1 text-sm text-gray-500">
                                    Gunakan gambar baru jika ingin mengganti gambar saat ini.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Current Image --}}
                    @if ($category->image)
                        <div class="mt-5 rounded-2xl border border-gray-100 bg-gray-50 p-5">
                            <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-400">
                                Gambar Saat Ini
                            </p>

                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <img
                                    src="{{ asset('storage/' . $category->image) }}"
                                    alt="{{ $category->name }}"
                                    class="h-32 w-32 rounded-xl border border-gray-200 object-cover shadow-sm"
                                >

                                <div>
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $category->name }}
                                    </p>

                                    <p class="mt-1 text-xs leading-5 text-gray-500">
                                        Gambar ini akan tetap digunakan jika kamu tidak mengunggah gambar baru.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- New Image --}}
                    <div class="mt-5">
                        <label
                            for="image"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            {{ $category->image ? 'Ganti Gambar' : 'Upload Gambar' }}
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
                                    Upload gambar baru jika ingin mengganti gambar lama.
                                    JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                </p>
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
                            Simpan Perubahan
                        </button>

                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>