<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Produk
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola produk dan stok bisnis kamu.
                </p>
            </div>

            <a
                href="{{ route('products.create') }}"
                class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
            >
                + Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold">
                                Daftar Produk
                            </h1>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $products->count() }} produk
                            </p>
                        </div>
                    </div>

                    <div class="mt-6">

                        @if ($products->isEmpty())

                            <div class="p-6 bg-gray-50 rounded-md text-gray-600 text-center">
                                <p class="font-medium">
                                    Belum ada produk.
                                </p>

                                <p class="mt-1 text-sm text-gray-500">
                                    Tambahkan produk pertama untuk bisnis kamu.
                                </p>

                                <a
                                    href="{{ route('products.create') }}"
                                    class="inline-block mt-4 px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                                >
                                    + Tambah Produk
                                </a>
                            </div>

                        @else

                            <div class="overflow-x-auto">
                                <table class="min-w-full border border-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                                Gambar
                                            </th>

                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                                Nama
                                            </th>

                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                                Kategori
                                            </th>

                                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700">
                                                SKU
                                            </th>

                                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">
                                                Harga
                                            </th>

                                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">
                                                Stok
                                            </th>

                                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">
                                                Aksi
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($products as $product)
                                            <tr class="border-t border-gray-200">

                                                {{-- Gambar --}}
                                                <td class="px-4 py-3">
                                                    @if ($product->image)
                                                        <img
                                                            src="{{ asset('storage/' . $product->image) }}"
                                                            alt="{{ $product->name }}"
                                                            class="w-14 h-14 object-cover rounded-lg border border-gray-200"
                                                        >
                                                    @else
                                                        <div
                                                            class="w-14 h-14 bg-gray-100 rounded-lg flex items-center justify-center text-xs text-gray-400"
                                                        >
                                                            No Image
                                                        </div>
                                                    @endif
                                                </td>

                                                {{-- Nama --}}
                                                <td class="px-4 py-3">
                                                    <span class="font-medium text-gray-900">
                                                        {{ $product->name }}
                                                    </span>
                                                </td>

                                                {{-- Kategori --}}
                                                <td class="px-4 py-3">
                                                    {{ $product->category->name }}
                                                </td>

                                                {{-- SKU --}}
                                                <td class="px-4 py-3 text-gray-600">
                                                    {{ $product->sku ?? '-' }}
                                                </td>

                                                {{-- Harga --}}
                                                <td class="px-4 py-3 text-right">
                                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                                </td>

                                                {{-- Stok --}}
                                                <td class="px-4 py-3 text-right">
                                                    {{ $product->stock }}
                                                    {{ $product->unit }}
                                                </td>

                                                {{-- Aksi --}}
                                                <td class="px-4 py-3">
                                                    <div class="flex justify-end gap-2">

                                                        <a
                                                            href="{{ route('products.edit', $product) }}"
                                                            class="px-3 py-1 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300"
                                                        >
                                                            Edit
                                                        </a>

                                                        <form
                                                            method="POST"
                                                            action="{{ route('products.destroy', $product) }}"
                                                        >
                                                            @csrf
                                                            @method('DELETE')

                                                            <button
                                                                type="submit"
                                                                onclick="return confirm('Hapus produk ini?')"
                                                                class="px-3 py-1 bg-red-600 text-white rounded-md hover:bg-red-700"
                                                            >
                                                                Hapus
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>