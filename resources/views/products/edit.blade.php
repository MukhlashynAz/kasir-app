<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Produk
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi produk.
            </p>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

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
                        action="{{ route('products.update', $product) }}"
                        class="space-y-6"
                    >
                        @csrf
                        @method('PUT')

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
                                value="{{ old('name', $product->name) }}"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300"
                            >
                        </div>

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
                                        @selected(old('category_id', $product->category_id) == $category->id)
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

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
                                value="{{ old('sku', $product->sku) }}"
                                class="mt-1 block w-full rounded-md border-gray-300"
                            >

                            <p class="mt-1 text-sm text-gray-500">
                                Boleh dikosongkan jika bisnis tidak menggunakan SKU.
                            </p>
                        </div>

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
                                    value="{{ old('price', $product->price) }}"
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
                                    value="{{ old('cost_price', $product->cost_price) }}"
                                    min="0"
                                    step="0.01"
                                    class="mt-1 block w-full rounded-md border-gray-300"
                                >
                            </div>

                        </div>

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
                                    value="{{ old('stock', $product->stock) }}"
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
                                    value="{{ old('unit', $product->unit) }}"
                                    required
                                    class="mt-1 block w-full rounded-md border-gray-300"
                                >

                                <p class="mt-1 text-sm text-gray-500">
                                    Contoh: pcs, botol, box, kg.
                                </p>
                            </div>

                        </div>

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
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout><x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Produk
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi produk dan gambar produk.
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
                                class="block text-sm font-medium text-gray-700"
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
                                        @selected(old('category_id', $product->category_id) == $category->id)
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

                            @if ($product->image)
                                <div class="mt-3 mb-4">
                                    <p class="mb-2 text-sm text-gray-500">
                                        Gambar saat ini:
                                    </p>

                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="w-32 h-32 object-cover rounded-lg border border-gray-200"
                                    >
                                </div>
                            @endif

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="mt-1 block w-full text-sm text-gray-700"
                            >

                            <p class="mt-1 text-sm text-gray-500">
                                Upload gambar baru jika ingin mengganti gambar lama.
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
                                value="{{ old('sku', $product->sku) }}"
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
                                    value="{{ old('price', $product->price) }}"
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
                                    value="{{ old('cost_price', $product->cost_price) }}"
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
                                    value="{{ old('stock', $product->stock) }}"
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
                                    value="{{ old('unit', $product->unit) }}"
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
                                Simpan Perubahan
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>