<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah Produk
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Tambahkan produk baru ke bisnis kamu.
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-md">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('products.store') }}"
                        enctype="multipart/form-data"
                        class="space-y-6"
                    >
                        @csrf

                        {{-- Nama Produk --}}
                        <div>
                            <label
                                for="name"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Nama Produk
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                class="mt-1 block w-full rounded-md border-gray-300"
                            >
                        </div>

                        {{-- Kategori --}}
                        <div>
                            <label
                                for="category_id"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Kategori
                            </label>

                            <select
                                id="category_id"
                                name="category_id"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300"
                            >
                                <option value="">
                                    -- Pilih Kategori --
                                </option>

                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected(old('category_id') == $category->id)
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @if ($categories->isEmpty())
                                <p class="mt-2 text-sm text-red-600">
                                    Belum ada kategori.
                                    Silakan buat kategori terlebih dahulu.
                                </p>
                            @endif
                        </div>

                        {{-- Gambar Produk --}}
                        <div>
                            <label
                                for="image"
                                class="block text-sm font-medium text-gray-700"
                            >
                                Gambar Produk
                            </label>

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="mt-1 block w-full text-sm text-gray-700"
                            >

                            <p class="mt-1 text-sm text-gray-500">
                                JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            </p>
                        </div>

                        {{-- SKU --}}
                        <div>
                            <label
                                for="sku"
                                class="block text-sm font-medium text-gray-700"
                            >
                                SKU
                            </label>

                            <input
                                type="text"
                                id="sku"
                                name="sku"
                                value="{{ old('sku') }}"
                                class="mt-1 block w-full rounded-md border-gray-300"
                            >

                            <p class="mt-1 text-sm text-gray-500">
                                Boleh dikosongkan jika bisnis tidak menggunakan SKU.
                            </p>
                        </div>

                        {{-- Harga --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                            <div>
                                <label
                                    for="price"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Harga Jual
                                </label>

                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    value="{{ old('price') }}"
                                    min="0"
                                    step="0.01"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300"
                                >
                            </div>

                            <div>
                                <label
                                    for="cost_price"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Harga Modal
                                </label>

                                <input
                                    type="number"
                                    id="cost_price"
                                    name="cost_price"
                                    value="{{ old('cost_price') }}"
                                    min="0"
                                    step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300"
                                >
                            </div>

                        </div>

                        {{-- Stok & Satuan --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                            <div>
                                <label
                                    for="stock"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Stok
                                </label>

                                <input
                                    type="number"
                                    id="stock"
                                    name="stock"
                                    value="{{ old('stock', 0) }}"
                                    min="0"
                                    step="1"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300"
                                >
                            </div>

                            <div>
                                <label
                                    for="unit"
                                    class="block text-sm font-medium text-gray-700"
                                >
                                    Satuan
                                </label>

                                <input
                                    type="text"
                                    id="unit"
                                    name="unit"
                                    value="{{ old('unit', 'pcs') }}"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300"
                                >

                                <p class="mt-1 text-sm text-gray-500">
                                    Contoh: pcs, botol, box, kg.
                                </p>
                            </div>

                        </div>

                        {{-- Tombol --}}
                        <div class="flex items-center justify-end gap-3">

                            <a
                                href="{{ route('products.index') }}"
                                class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300"
                            >
                                Batal
                            </a>

                            <button
                                type="submit"
                                class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                            >
                                Simpan Produk
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>