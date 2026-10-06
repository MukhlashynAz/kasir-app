<x-app-layout>

<x-slot name="header">
    <div>
        <h2 class="text-xl font-bold tracking-tight text-gray-800">
            Edit Produk
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Perbarui informasi produk dan gambar produk.
        </p>
    </div>
</x-slot>

<div class="relative min-h-screen overflow-hidden bg-gray-50 py-8 sm:py-10">

    {{-- Emerald Glow --}}
    <div class="pointer-events-none absolute -left-32 -top-24 h-72 w-72 rounded-full bg-emerald-100/50 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-32 top-40 h-72 w-72 rounded-full bg-green-100/40 blur-3xl"></div>

    <div class="relative mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                <div class="flex gap-3">

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
                        !
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-red-800">
                            Terdapat kesalahan pada formulir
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
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

            {{-- Card Header --}}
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
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-7.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 7.5-7.5z"
                            />
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-base font-bold text-gray-900">
                            Informasi Produk
                        </h3>

                        <p class="text-sm text-gray-500">
                            Perbarui informasi produk sesuai kebutuhan.
                        </p>
                    </div>

                </div>

            </div>

            <div class="p-6 sm:p-8">

                <form
                    method="POST"
                    action="{{ route('products.update', $product) }}"
                    enctype="multipart/form-data"
                    class="space-y-6"
                >
                    @csrf
                    @method('PUT')

                    {{-- Nama Produk --}}
                    <div>
                        <label
                            for="name"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Nama Produk
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $product->name) }}"
                            required
                            autofocus
                            class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                        >
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label
                            for="category_id"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Kategori
                        </label>

                        <select
                            id="category_id"
                            name="category_id"
                            required
                            class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                        >
                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id', $product->category_id) == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @if ($categories->isEmpty())
                            <div class="mt-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                                <p class="text-sm font-medium text-red-700">
                                    Belum ada kategori.
                                </p>

                                <p class="mt-0.5 text-sm text-red-600">
                                    Silakan buat kategori terlebih dahulu.
                                </p>
                            </div>
                        @endif
                    </div>

                    {{-- Gambar Produk --}}
                    <div>
                        <label
                            for="image"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            Gambar Produk
                        </label>

                        @if ($product->image)
                            <div class="mb-4 rounded-xl border border-gray-200 bg-gray-50 p-4">

                                <p class="mb-3 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Gambar Saat Ini
                                </p>

                                <div class="flex items-center gap-4">

                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="h-28 w-28 rounded-xl border border-gray-200 object-cover shadow-sm"
                                    >

                                    <div>
                                        <p class="text-sm font-medium text-gray-700">
                                            {{ $product->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">
                                            Upload gambar baru di bawah jika ingin menggantinya.
                                        </p>
                                    </div>

                                </div>

                            </div>
                        @endif

                        <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4 transition hover:border-emerald-300 hover:bg-emerald-50/30">

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="block w-full text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100"
                            >

                            <p class="mt-2 text-xs text-gray-500">
                                Upload gambar baru jika ingin mengganti gambar lama.
                                JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </p>

                        </div>
                    </div>

                    {{-- SKU --}}
                    <div>
                        <label
                            for="sku"
                            class="mb-2 block text-sm font-semibold text-gray-700"
                        >
                            SKU
                        </label>

                        <input
                            type="text"
                            id="sku"
                            name="sku"
                            value="{{ old('sku', $product->sku) }}"
                            placeholder="Contoh: KOP-001"
                            class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                        >

                        <p class="mt-1.5 text-xs text-gray-500">
                            Boleh dikosongkan jika bisnis tidak menggunakan SKU.
                        </p>
                    </div>

                    {{-- Harga --}}
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <div>
                            <label
                                for="price"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Harga Jual
                            </label>

                            <div class="relative">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-medium text-gray-400">
                                    Rp
                                </span>

                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    value="{{ old('price', $product->price) }}"
                                    min="0"
                                    step="0.01"
                                    required
                                    class="block w-full rounded-xl border border-gray-200 bg-white py-2.5 pl-11 pr-4 text-sm text-gray-900 shadow-sm transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                                >
                            </div>
                        </div>

                        <div>
                            <label
                                for="cost_price"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Harga Modal
                            </label>

                            <div class="relative">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm font-medium text-gray-400">
                                    Rp
                                </span>

                                <input
                                    type="number"
                                    id="cost_price"
                                    name="cost_price"
                                    value="{{ old('cost_price', $product->cost_price) }}"
                                    min="0"
                                    step="0.01"
                                    class="block w-full rounded-xl border border-gray-200 bg-white py-2.5 pl-11 pr-4 text-sm text-gray-900 shadow-sm transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                                >
                            </div>
                        </div>

                    </div>

                    {{-- Stok & Satuan --}}
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <div>
                            <label
                                for="stock"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Stok
                            </label>

                            <input
                                type="number"
                                id="stock"
                                name="stock"
                                value="{{ old('stock', $product->stock) }}"
                                min="0"
                                step="1"
                                required
                                class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                            >
                        </div>

                        <div>
                            <label
                                for="unit"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Satuan
                            </label>

                            <input
                                type="text"
                                id="unit"
                                name="unit"
                                value="{{ old('unit', $product->unit) }}"
                                required
                                placeholder="pcs"
                                class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                            >

                            <p class="mt-1.5 text-xs text-gray-500">
                                Contoh: pcs, botol, box, kg.
                            </p>
                        </div>

                    </div>

                    {{-- Tombol --}}
                    <div class="border-t border-gray-100 pt-6">

                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">

                            <a
                                href="{{ route('products.index') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                            >
                                Batal
                            </a>

                            <button
                                type="submit"
                                class="inline-flex items-center justify-center rounded-xl border border-transparent bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 active:bg-emerald-800"
                            >
                                Simpan Perubahan
                            </button>

                        </div>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

</x-app-layout>
