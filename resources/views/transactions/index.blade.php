<x-app-layout>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-gray-800">
                Kasir
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Pilih produk berdasarkan kategori untuk membuat transaksi.
            </p>
        </div>
    </x-slot>

    @php
        $categories = $products
            ->map(fn ($product) => $product->category)
            ->filter()
            ->unique('id')
            ->sortBy('name')
            ->values();

        $uncategorizedCount = $products
            ->filter(fn ($product) => !$product->category)
            ->count();
    @endphp

    <div class="relative min-h-screen overflow-hidden bg-gray-50 py-8 sm:py-10">

        {{-- Emerald Glow --}}
        <div class="pointer-events-none absolute -left-32 -top-24 h-80 w-80 rounded-full bg-emerald-100/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 top-32 h-80 w-80 rounded-full bg-green-100/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- PESAN --}}
            <div
                id="cart-message"
                class="mb-6 hidden rounded-xl border px-4 py-3 text-sm shadow-sm"
            ></div>

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                {{-- PRODUK --}}
                <div class="lg:col-span-2">

                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="p-6 sm:p-7">

                            {{-- HEADER PRODUK --}}
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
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
                                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4h13m-8 4a1 1 0 100-2 1 1 0 000 2zm7 0a1 1 0 100-2 1 1 0 000 2z"
                                            />
                                        </svg>
                                    </div>

                                    <div>
                                        <h1 class="text-lg font-bold text-gray-900">
                                            Pilih Produk
                                        </h1>

                                        <p
                                            id="product-count-text"
                                            class="mt-0.5 text-sm text-gray-500"
                                        >
                                            {{ $products->count() }} produk tersedia.
                                        </p>
                                    </div>

                                </div>

                                {{-- SEARCH --}}
                                <div class="w-full sm:max-w-xs">

                                    <label
                                        for="product-search"
                                        class="sr-only"
                                    >
                                        Cari produk
                                    </label>

                                    <div class="relative">

                                        <input
                                            id="product-search"
                                            type="search"
                                            placeholder="Cari produk..."
                                            autocomplete="off"
                                            class="block w-full rounded-xl border border-gray-200 bg-white py-2.5 pl-11 pr-4 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                                        >

                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                                            <svg
                                                class="h-4 w-4"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="2"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1 15 0 7.5 7.5 0 0 1 15 0Z"
                                                />
                                            </svg>
                                        </div>

                                    </div>

                                </div>

                            </div>

                            @if ($products->isEmpty())

                                <div class="mt-6 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-6 py-12 text-center">

                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                                        <svg
                                            class="h-7 w-7"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="1.8"
                                                d="M20 13V6a2 2 0 00-2-2h-5l-2-2H6a2 2 0 00-2 2v9m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4"
                                            />
                                        </svg>
                                    </div>

                                    <p class="mt-4 font-semibold text-gray-800">
                                        Belum ada produk.
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Tambahkan produk terlebih dahulu.
                                    </p>

                                    <a
                                        href="{{ route('products.create') }}"
                                        class="mt-5 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                                    >
                                        <svg
                                            class="h-4 w-4"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 4v16m8-8H4"
                                            />
                                        </svg>

                                        Tambah Produk
                                    </a>

                                </div>

                            @else

                                {{-- FILTER KATEGORI --}}
                                <div class="mt-7">

                                    <div class="flex items-center justify-between gap-3">

                                        <p class="text-sm font-bold text-gray-900">
                                            Kategori
                                        </p>

                                        <button
                                            type="button"
                                            id="reset-product-filter"
                                            class="hidden text-xs font-semibold text-emerald-600 transition hover:text-emerald-700"
                                        >
                                            Reset
                                        </button>

                                    </div>

                                    <div
                                        id="category-filter"
                                        class="mt-3 flex gap-2 overflow-x-auto pb-2"
                                    >

                                        <button
                                            type="button"
                                            class="category-filter-button shrink-0 rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700"
                                            data-category-id="all"
                                        >
                                            Semua
                                        </button>

                                        @foreach ($categories as $category)

                                            <button
                                                type="button"
                                                class="category-filter-button shrink-0 rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700"
                                                data-category-id="{{ $category->id }}"
                                            >
                                                {{ $category->name }}
                                            </button>

                                        @endforeach

                                        @if ($uncategorizedCount > 0)

                                            <button
                                                type="button"
                                                class="category-filter-button shrink-0 rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700"
                                                data-category-id="none"
                                            >
                                                Tanpa Kategori
                                            </button>

                                        @endif

                                    </div>

                                </div>

                                {{-- HASIL FILTER KOSONG --}}
                                <div
                                    id="product-empty-filter"
                                    class="mt-6 hidden rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-6 py-12 text-center"
                                >

                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-500">
                                        <svg
                                            class="h-6 w-6"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                            stroke-width="2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1 15 0 7.5 7.5 0 0 1 15 0Z"
                                            />
                                        </svg>
                                    </div>

                                    <p class="mt-3 font-semibold text-gray-800">
                                        Produk tidak ditemukan.
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Coba kata kunci atau kategori lain.
                                    </p>

                                </div>

                                {{-- GRID PRODUK --}}
                                <div
                                    id="product-grid"
                                    class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3"
                                >

                                    @foreach ($products as $product)

                                        @php
                                            $stock = (int) $product->stock;
                                            $isOutOfStock = $stock <= 0;
                                            $isLowStock = $stock > 0 && $stock <= 5;
                                        @endphp

                                        <div
                                            class="product-card overflow-hidden rounded-2xl border transition
                                                {{ $isOutOfStock
                                                    ? 'border-gray-200 bg-gray-50 opacity-80'
                                                    : 'border-gray-100 bg-white hover:border-emerald-200 hover:shadow-md'
                                                }}"
                                            data-product-name="{{ strtolower($product->name) }}"
                                            data-category-id="{{ $product->category_id ?? 'none' }}"
                                            data-product-id="{{ $product->id }}"
                                            data-stock="{{ $stock }}"
                                        >

                                            {{-- GAMBAR PRODUK --}}
                                            <div class="relative overflow-hidden">

                                                @if ($product->image)

                                                    <img
                                                        src="{{ asset('storage/' . $product->image) }}"
                                                        alt="{{ $product->name }}"
                                                        class="h-32 w-full object-cover transition duration-300 hover:scale-105 {{ $isOutOfStock ? 'grayscale' : '' }}"
                                                    >

                                                @else

                                                    <div class="flex h-32 w-full items-center justify-center bg-gray-50 text-sm text-gray-400">
                                                        No Image
                                                    </div>

                                                @endif

                                                {{-- BADGE STOK --}}
                                                <div class="absolute right-2 top-2">

                                                    @if ($isOutOfStock)

                                                        <span class="stock-badge inline-flex items-center rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700 shadow-sm">
                                                            Habis
                                                        </span>

                                                    @elseif ($isLowStock)

                                                        <span class="stock-badge inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700 shadow-sm">
                                                            Stok Menipis
                                                        </span>

                                                    @else

                                                        <span class="stock-badge inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700 shadow-sm">
                                                            Tersedia
                                                        </span>

                                                    @endif

                                                </div>

                                            </div>

                                            <div class="p-4">

                                                <div class="min-h-[48px]">
                                                    <h3 class="line-clamp-2 font-semibold text-gray-900">
                                                        {{ $product->name }}
                                                    </h3>
                                                </div>

                                                {{-- INFO STOK --}}
                                                <div class="mt-2 flex items-center justify-between gap-2">

                                                    <p
                                                        class="stock-text text-sm font-medium
                                                            {{ $isOutOfStock
                                                                ? 'text-red-600'
                                                                : ($isLowStock ? 'text-amber-600' : 'text-gray-500')
                                                            }}"
                                                    >
                                                        Stok:
                                                        {{ $stock }}
                                                        {{ $product->unit }}
                                                    </p>

                                                    <span
                                                        class="stock-cart-info text-[11px] font-medium text-gray-500"
                                                    ></span>

                                                </div>

                                                @if ($product->category)

                                                    <p class="mt-1 truncate text-xs text-gray-400">
                                                        {{ $product->category->name }}
                                                    </p>

                                                @else

                                                    <p class="mt-1 text-xs text-gray-400">
                                                        Tanpa kategori
                                                    </p>

                                                @endif

                                                <p class="mt-2 font-bold text-gray-900">
                                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                                </p>

                                                @if (!$isOutOfStock)

                                                    <form
                                                        method="POST"
                                                        action="{{ route('transactions.cart.add') }}"
                                                        class="cart-add-form mt-3"
                                                        data-product-id="{{ $product->id }}"
                                                        data-stock="{{ $stock }}"
                                                    >

                                                        @csrf

                                                        <input
                                                            type="hidden"
                                                            name="product_id"
                                                            value="{{ $product->id }}"
                                                        >

                                                        <input
                                                            type="hidden"
                                                            name="quantity"
                                                            value="1"
                                                        >

                                                        <button
                                                            type="submit"
                                                            class="cart-add-button flex w-full items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow disabled:cursor-not-allowed disabled:opacity-50"
                                                        >
                                                            <svg
                                                                class="h-4 w-4"
                                                                fill="none"
                                                                stroke="currentColor"
                                                                viewBox="0 0 24 24"
                                                            >
                                                                <path
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M12 4v16m8-8H4"
                                                                />
                                                            </svg>

                                                            Tambah
                                                        </button>

                                                    </form>

                                                @else

                                                    <button
                                                        type="button"
                                                        disabled
                                                        class="mt-3 w-full cursor-not-allowed rounded-xl bg-gray-100 px-3 py-2.5 text-sm font-semibold text-gray-400"
                                                    >
                                                        Stok Habis
                                                    </button>

                                                @endif

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            @endif

                        </div>

                    </div>

                </div>

                {{-- KERANJANG --}}
                <div class="lg:col-span-1">

                    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                        <div class="p-6 sm:p-7">

                            <div class="flex items-center justify-between gap-4">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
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
                                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4h13m-8 4a1 1 0 100-2 1 1 0 000 2zm7 0a1 1 0 100-2 1 1 0 000 2z"
                                            />
                                        </svg>
                                    </div>

                                    <div>
                                        <h2 class="text-lg font-bold text-gray-900">
                                            Keranjang
                                        </h2>

                                        <p
                                            id="cart-count"
                                            class="mt-0.5 text-sm text-gray-500"
                                        >
                                            {{ count($cart) }} jenis produk
                                        </p>
                                    </div>

                                </div>

                                <button
                                    type="button"
                                    id="clear-cart-button"
                                    class="{{ empty($cart) ? 'hidden' : '' }} text-sm font-semibold text-red-500 transition hover:text-red-700"
                                >
                                    Kosongkan
                                </button>

                            </div>

                            {{-- ISI KERANJANG --}}
                            <div id="cart-content">

                                @if (empty($cart))

                                    <div
                                        id="empty-cart"
                                        class="mt-6 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-5 py-8 text-center"
                                    >
                                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-white text-gray-400 shadow-sm">
                                            <svg
                                                class="h-6 w-6"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4h13"
                                                />
                                            </svg>
                                        </div>

                                        <p class="mt-4 font-semibold text-gray-700">
                                            Keranjang masih kosong.
                                        </p>

                                        <p class="mt-1 text-sm text-gray-500">
                                            Pilih produk di sebelah kiri.
                                        </p>
                                    </div>

                                @else

                                    <div
                                        id="cart-items"
                                        class="mt-6 space-y-4"
                                    >

                                        @foreach ($cart as $item)

                                            @php
                                                $itemSubtotal = $item['price'] * $item['quantity'];
                                            @endphp

                                            <div
                                                class="cart-item border-b border-gray-100 pb-4"
                                                data-product-id="{{ $item['product_id'] }}"
                                            >

                                                <div class="flex justify-between gap-3">

                                                    <div class="min-w-0">
                                                        <h3 class="font-semibold text-gray-900">
                                                            {{ $item['name'] }}
                                                        </h3>

                                                        <p class="mt-1 text-sm text-gray-500">
                                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                                        </p>
                                                    </div>

                                                    <button
                                                        type="button"
                                                        class="remove-cart-item text-sm font-semibold text-red-500 transition hover:text-red-700"
                                                        data-product-id="{{ $item['product_id'] }}"
                                                        data-url="{{ route('transactions.cart.remove', $item['product_id']) }}"
                                                    >
                                                        Hapus
                                                    </button>

                                                </div>

                                                <div class="mt-3 flex items-center justify-between gap-3">

                                                    <div class="flex items-center gap-2">

                                                        <input
                                                            type="number"
                                                            min="1"
                                                            value="{{ $item['quantity'] }}"
                                                            class="cart-quantity w-20 rounded-xl border border-gray-200 text-sm shadow-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                                                            data-product-id="{{ $item['product_id'] }}"
                                                        >

                                                        <button
                                                            type="button"
                                                            class="update-cart-item rounded-xl bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-200"
                                                            data-product-id="{{ $item['product_id'] }}"
                                                            data-url="{{ route('transactions.cart.update', $item['product_id']) }}"
                                                        >
                                                            Update
                                                        </button>

                                                    </div>

                                                    <div class="font-bold text-gray-900">
                                                        Rp {{ number_format($itemSubtotal, 0, ',', '.') }}
                                                    </div>

                                                </div>

                                            </div>

                                        @endforeach

                                    </div>

                                @endif

                            </div>

                            {{-- PEMBAYARAN --}}
                            <div
                                id="payment-wrapper"
                                class="{{ empty($cart) ? 'hidden' : '' }}"
                            >

                                @php
                                    $subtotal = 0;

                                    foreach ($cart as $item) {
                                        $subtotal += $item['price'] * $item['quantity'];
                                    }
                                @endphp

                                <div class="mt-6 border-t border-gray-100 pt-5">

                                    <div class="flex items-center justify-between">

                                        <span class="text-sm text-gray-500">
                                            Subtotal
                                        </span>

                                        <span
                                            id="cart-subtotal"
                                            class="text-lg font-bold text-gray-900"
                                        >
                                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                                        </span>

                                    </div>

                                    <form
                                        method="POST"
                                        action="{{ route('transactions.store') }}"
                                        class="mt-6 space-y-5"
                                        id="payment-form"
                                        data-subtotal="{{ $subtotal }}"
                                    >

                                        @csrf

                                        {{-- DISKON --}}
                                        <div>

                                            <label
                                                for="discount"
                                                class="mb-2 block text-sm font-semibold text-gray-700"
                                            >
                                                Diskon
                                            </label>

                                            <input
                                                id="discount"
                                                type="number"
                                                name="discount"
                                                value="{{ old('discount', 0) }}"
                                                min="0"
                                                step="0.01"
                                                class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                                            >

                                        </div>

                                        {{-- TOTAL --}}
                                        <div class="rounded-2xl bg-emerald-600 p-5 text-white shadow-sm">

                                            <div class="flex items-center justify-between gap-4">

                                                <span class="text-sm font-medium text-emerald-50">
                                                    Total Pembayaran
                                                </span>

                                                <span
                                                    id="payment-total"
                                                    class="text-xl font-bold"
                                                >
                                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                                </span>

                                            </div>

                                        </div>

                                        {{-- METODE PEMBAYARAN --}}
                                        <div>

                                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                                Metode Pembayaran
                                            </label>

                                            <div class="grid grid-cols-3 gap-2">

                                                <label class="cursor-pointer">

                                                    <input
                                                        type="radio"
                                                        name="payment_method"
                                                        value="cash"
                                                        class="peer sr-only"
                                                        checked
                                                    >

                                                    <div class="rounded-xl border border-gray-200 bg-white p-3 text-center transition peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 hover:border-gray-300">

                                                        <div class="font-semibold">
                                                            Cash
                                                        </div>

                                                        <div class="mt-1 text-xs text-gray-500">
                                                            Tunai
                                                        </div>

                                                    </div>

                                                </label>

                                                <label class="cursor-pointer">

                                                    <input
                                                        type="radio"
                                                        name="payment_method"
                                                        value="qris"
                                                        class="peer sr-only"
                                                    >

                                                    <div class="rounded-xl border border-gray-200 bg-white p-3 text-center transition peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 hover:border-gray-300">

                                                        <div class="font-semibold">
                                                            QRIS
                                                        </div>

                                                        <div class="mt-1 text-xs text-gray-500">
                                                            QR
                                                        </div>

                                                    </div>

                                                </label>

                                                <label class="cursor-pointer">

                                                    <input
                                                        type="radio"
                                                        name="payment_method"
                                                        value="transfer"
                                                        class="peer sr-only"
                                                    >

                                                    <div class="rounded-xl border border-gray-200 bg-white p-3 text-center transition peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 hover:border-gray-300">

                                                        <div class="font-semibold">
                                                            Transfer
                                                        </div>

                                                        <div class="mt-1 text-xs text-gray-500">
                                                            Bank
                                                        </div>

                                                    </div>

                                                </label>

                                            </div>

                                        </div>

                                        {{-- CASH --}}
                                        <div id="cash-payment-section">

                                            <div>

                                                <label
                                                    for="paid_amount"
                                                    class="mb-2 block text-sm font-semibold text-gray-700"
                                                >
                                                    Uang Diterima
                                                </label>

                                                <input
                                                    id="paid_amount"
                                                    type="number"
                                                    name="paid_amount"
                                                    value="{{ old('paid_amount') }}"
                                                    min="0"
                                                    step="1"
                                                    class="block w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm shadow-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                                                    placeholder="Masukkan uang dari pelanggan"
                                                >

                                            </div>

                                            <div class="mt-3 grid grid-cols-2 gap-2">

                                                <button
                                                    type="button"
                                                    data-cash-amount="20000"
                                                    class="cash-quick-button rounded-xl bg-gray-100 px-3 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-emerald-50 hover:text-emerald-700"
                                                >
                                                    Rp20.000
                                                </button>

                                                <button
                                                    type="button"
                                                    data-cash-amount="50000"
                                                    class="cash-quick-button rounded-xl bg-gray-100 px-3 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-emerald-50 hover:text-emerald-700"
                                                >
                                                    Rp50.000
                                                </button>

                                                <button
                                                    type="button"
                                                    data-cash-amount="100000"
                                                    class="cash-quick-button rounded-xl bg-gray-100 px-3 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-emerald-50 hover:text-emerald-700"
                                                >
                                                    Rp100.000
                                                </button>

                                                <button
                                                    type="button"
                                                    id="exact-cash-button"
                                                    class="rounded-xl bg-gray-100 px-3 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-emerald-50 hover:text-emerald-700"
                                                >
                                                    Uang Pas
                                                </button>

                                            </div>

                                            <div
                                                id="change-box"
                                                class="mt-4 rounded-2xl border border-gray-200 bg-gray-50 p-4"
                                            >

                                                <div class="flex items-center justify-between">

                                                    <span class="text-sm font-medium text-gray-600">
                                                        Kembalian
                                                    </span>

                                                    <span
                                                        id="change-amount"
                                                        class="text-xl font-bold text-gray-900"
                                                    >
                                                        Rp0
                                                    </span>

                                                </div>

                                                <p
                                                    id="cash-message"
                                                    class="mt-1 text-xs text-gray-500"
                                                >
                                                    Masukkan uang pelanggan.
                                                </p>

                                            </div>

                                        </div>

                                        {{-- QRIS --}}
                                        <div
                                            id="qris-payment-section"
                                            class="hidden"
                                        >

                                            <div class="rounded-2xl border border-violet-100 bg-violet-50/60 p-4">

                                                <div class="flex items-center gap-3">

                                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-100 text-violet-600">
                                                        <span class="text-sm font-bold">
                                                            QR
                                                        </span>
                                                    </div>

                                                    <div>
                                                        <p class="font-semibold text-gray-900">
                                                            Pembayaran QRIS
                                                        </p>

                                                        <p class="mt-0.5 text-xs text-gray-500">
                                                            Prototype QRIS
                                                        </p>
                                                    </div>

                                                </div>

                                                <p class="mt-3 text-sm text-gray-500">
                                                    Setelah payment gateway terintegrasi,
                                                    QR Code asli akan ditampilkan di sini.
                                                </p>

                                                <div class="mt-3 rounded-xl border border-dashed border-violet-200 bg-white p-5 text-center">

                                                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-xl bg-gray-50 text-2xl font-bold text-gray-300">
                                                        QR
                                                    </div>

                                                    <p class="mt-3 text-xs text-gray-500">
                                                        QR Code akan tersedia setelah transaksi dibuat.
                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                        {{-- TRANSFER --}}
                                        <div
                                            id="transfer-payment-section"
                                            class="hidden"
                                        >

                                            <div class="rounded-2xl border border-blue-100 bg-blue-50/60 p-4">

                                                <div class="flex items-center gap-3">

                                                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                                                        <svg
                                                            class="h-4 w-4"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            viewBox="0 0 24 24"
                                                        >
                                                            <path
                                                                stroke-linecap="round"
                                                                stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"
                                                            />
                                                        </svg>
                                                    </div>

                                                    <div>
                                                        <p class="font-semibold text-gray-900">
                                                            Pembayaran Transfer
                                                        </p>

                                                        <p class="mt-0.5 text-xs text-gray-500">
                                                            Transfer bank
                                                        </p>
                                                    </div>

                                                </div>

                                                <p class="mt-3 text-sm text-gray-500">
                                                    Konfirmasi transfer dari pelanggan sebelum menyelesaikan transaksi.
                                                </p>

                                                <div class="mt-3 rounded-xl border border-dashed border-blue-200 bg-white p-5 text-center">

                                                    <p class="text-xs text-gray-500">
                                                        Integrasi rekening/konfirmasi transfer akan dibuat pada tahap berikutnya.
                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                        <input
                                            type="hidden"
                                            name="payment_status"
                                            id="payment_status"
                                            value="paid"
                                        >

                                        <button
                                            type="submit"
                                            id="payment-submit-button"
                                            class="flex w-full items-center justify-center rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                        >
                                            Bayar & Simpan Transaksi
                                        </button>

                                    </form>

                                    <p class="mt-3 text-center text-xs leading-5 text-gray-400">
                                        Untuk Cash, kembalian dihitung otomatis.
                                        QRIS dan Transfer akan diintegrasikan lebih lanjut.
                                    </p>

                                </div>

                            </div>

                            {{-- HASIL PROTOTYPE QRIS --}}
                            <div
                                id="qris-result-wrapper"
                                class="mt-6 hidden border-t border-gray-100 pt-6"
                            >

                                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">

                                    <div class="flex items-center gap-3">

                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                                            <span class="text-lg">
                                                ⌛
                                            </span>
                                        </div>

                                        <div>
                                            <h3 class="font-bold text-gray-900">
                                                Menunggu Pembayaran QRIS
                                            </h3>

                                            <p class="text-sm text-gray-600">
                                                Transaksi dibuat dan menunggu pembayaran pelanggan.
                                            </p>
                                        </div>

                                    </div>

                                    <div class="mt-5 rounded-2xl border border-amber-200 bg-white p-4">

                                        <div class="flex justify-center">

                                            <div class="flex h-40 w-40 items-center justify-center rounded-2xl border-2 border-dashed border-gray-200 bg-gray-50">

                                                <div class="text-center px-4">

                                                    <div class="text-3xl font-bold text-gray-300">
                                                        QR
                                                    </div>

                                                    <p class="mt-2 text-xs text-gray-500">
                                                        Prototype QR Code
                                                    </p>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="mt-5 space-y-3">

                                            <div class="flex items-center justify-between gap-4">
                                                <span class="text-sm text-gray-500">
                                                    Invoice
                                                </span>

                                                <span
                                                    id="qris-invoice"
                                                    class="text-right text-sm font-semibold text-gray-900"
                                                >
                                                    -
                                                </span>
                                            </div>

                                            <div class="flex items-center justify-between gap-4">
                                                <span class="text-sm text-gray-500">
                                                    Total
                                                </span>

                                                <span
                                                    id="qris-total"
                                                    class="text-right text-sm font-semibold text-gray-900"
                                                >
                                                    Rp0
                                                </span>
                                            </div>

                                            <div class="flex items-center justify-between gap-4">
                                                <span class="text-sm text-gray-500">
                                                    Reference
                                                </span>

                                                <span
                                                    id="qris-reference"
                                                    class="break-all text-right text-sm font-semibold text-gray-900"
                                                >
                                                    -
                                                </span>
                                            </div>

                                            <div class="flex items-center justify-between gap-4">
                                                <span class="text-sm text-gray-500">
                                                    Berlaku sampai
                                                </span>

                                                <span
                                                    id="qris-expires-at"
                                                    class="text-right text-sm font-semibold text-gray-900"
                                                >
                                                    -
                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="mt-4 rounded-xl border border-amber-200 bg-white p-3">

                                        <p class="text-xs leading-5 text-gray-600">
                                            <strong>Prototype:</strong>
                                            pembayaran belum benar-benar terhubung ke QRIS.
                                            Setelah payment gateway dipasang, panel ini akan menampilkan
                                            QR Code asli dan status pembayaran secara otomatis.
                                        </p>

                                    </div>

                                    <button
                                        type="button"
                                        id="new-transaction-button"
                                        class="mt-4 w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow-md"
                                    >
                                        Transaksi Baru
                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            const initialCart = @json($cart);

            let cart = initialCart;

            const cartContent =
                document.getElementById('cart-content');

            const cartCount =
                document.getElementById('cart-count');

            const clearCartButton =
                document.getElementById('clear-cart-button');

            const paymentWrapper =
                document.getElementById('payment-wrapper');

            const cartSubtotal =
                document.getElementById('cart-subtotal');

            const paymentForm =
                document.getElementById('payment-form');

            const messageElement =
                document.getElementById('cart-message');

            const paymentSubmitButton =
                document.getElementById('payment-submit-button');

            const qrisResultWrapper =
                document.getElementById('qris-result-wrapper');

            const qrisInvoice =
                document.getElementById('qris-invoice');

            const qrisTotal =
                document.getElementById('qris-total');

            const qrisReference =
                document.getElementById('qris-reference');

            const qrisExpiresAt =
                document.getElementById('qris-expires-at');

            const newTransactionButton =
                document.getElementById('new-transaction-button');

            const productSearch =
                document.getElementById('product-search');

            const productGrid =
                document.getElementById('product-grid');

            const productEmptyFilter =
                document.getElementById('product-empty-filter');

            const productCountText =
                document.getElementById('product-count-text');

            const resetProductFilter =
                document.getElementById('reset-product-filter');

            const categoryFilterButtons =
                document.querySelectorAll('.category-filter-button');

            let selectedCategory = 'all';
            let searchKeyword = '';

            const formatRupiah = function (value) {
                return 'Rp' +
                    Math.max(
                        0,
                        Math.round(value)
                    ).toLocaleString('id-ID');
            };

            const escapeHtml = function (value) {
                return String(value)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            };

            const formatDateTime = function (value) {
                if (!value) {
                    return '-';
                }

                const date = new Date(value);

                if (Number.isNaN(date.getTime())) {
                    return value;
                }

                return date.toLocaleString('id-ID', {
                    dateStyle: 'medium',
                    timeStyle: 'short'
                });
            };

            const showMessage = function (
                message,
                type = 'success'
            ) {
                if (!messageElement) {
                    return;
                }

                messageElement.textContent = message;

                messageElement.className =
                    'mb-6 rounded-xl border p-4 text-sm shadow-sm ' +
                    (
                        type === 'error'
                            ? 'border-red-200 bg-red-50 text-red-800'
                            : 'border-emerald-200 bg-emerald-50 text-emerald-800'
                    );

                messageElement.classList.remove('hidden');

                clearTimeout(
                    window.cartMessageTimeout
                );

                window.cartMessageTimeout =
                    setTimeout(function () {
                        messageElement.classList.add(
                            'hidden'
                        );
                    }, 5000);
            };

            /*
            |--------------------------------------------------------------------------
            | CART HELPER
            |--------------------------------------------------------------------------
            */

            const getCartItems = function () {
                if (Array.isArray(cart)) {
                    return cart;
                }

                return Object.values(cart || {});
            };

            const getCartQuantity = function (productId) {
                const items = getCartItems();

                const item = items.find(function (cartItem) {
                    return String(cartItem.product_id) ===
                        String(productId);
                });

                return item
                    ? Number(item.quantity || 0)
                    : 0;
            };

            /*
            |--------------------------------------------------------------------------
            | UPDATE STATUS TOMBOL PRODUK
            |--------------------------------------------------------------------------
            */

            const updateProductStockButtons = function () {
                if (!productGrid) {
                    return;
                }

                const cards =
                    productGrid.querySelectorAll(
                        '.product-card'
                    );

                cards.forEach(function (card) {
                    const productId =
                        card.dataset.productId;

                    const stock =
                        Number(card.dataset.stock || 0);

                    const cartQuantity =
                        getCartQuantity(productId);

                    const remainingStock =
                        Math.max(
                            0,
                            stock - cartQuantity
                        );

                    const addForm =
                        card.querySelector(
                            '.cart-add-form'
                        );

                    const addButton =
                        card.querySelector(
                            '.cart-add-button'
                        );

                    const stockCartInfo =
                        card.querySelector(
                            '.stock-cart-info'
                        );

                    const stockBadge =
                        card.querySelector(
                            '.stock-badge'
                        );

                    if (
                        stockCartInfo &&
                        cartQuantity > 0
                    ) {
                        stockCartInfo.textContent =
                            'Di keranjang: ' +
                            cartQuantity;
                    } else if (stockCartInfo) {
                        stockCartInfo.textContent = '';
                    }

                    if (!addButton) {
                        return;
                    }

                    if (stock <= 0) {
                        addButton.disabled = true;
                        addButton.textContent =
                            'Stok Habis';

                        return;
                    }

                    if (remainingStock <= 0) {
                        addButton.disabled = true;
                        addButton.textContent =
                            'Stok Maksimal';

                        if (stockBadge) {
                            stockBadge.className =
                                'stock-badge inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700 shadow-sm';

                            stockBadge.textContent =
                                'Di Keranjang';
                        }

                        return;
                    }

                    addButton.disabled = false;
                    addButton.textContent =
                        '+ Tambah';

                    if (stockBadge) {
                        if (remainingStock <= 5) {
                            stockBadge.className =
                                'stock-badge inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700 shadow-sm';

                            stockBadge.textContent =
                                'Stok Menipis';
                        } else {
                            stockBadge.className =
                                'stock-badge inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700 shadow-sm';

                            stockBadge.textContent =
                                'Tersedia';
                        }
                    }

                    if (addForm) {
                        addForm.dataset.remainingStock =
                            remainingStock;
                    }
                });
            };

            /*
            |--------------------------------------------------------------------------
            | FILTER PRODUK
            |--------------------------------------------------------------------------
            */

            const filterProducts = function () {
                if (!productGrid) {
                    return;
                }

                const cards =
                    productGrid.querySelectorAll(
                        '.product-card'
                    );

                let visibleCount = 0;

                cards.forEach(function (card) {
                    const productName =
                        card.dataset.productName || '';

                    const categoryId =
                        card.dataset.categoryId || 'none';

                    const matchesSearch =
                        !searchKeyword ||
                        productName.includes(
                            searchKeyword
                        );

                    const matchesCategory =
                        selectedCategory === 'all' ||
                        categoryId === selectedCategory;

                    const shouldShow =
                        matchesSearch &&
                        matchesCategory;

                    card.classList.toggle(
                        'hidden',
                        !shouldShow
                    );

                    if (shouldShow) {
                        visibleCount++;
                    }
                });

                if (productCountText) {
                    productCountText.textContent =
                        visibleCount +
                        ' produk tersedia.';
                }

                if (productEmptyFilter) {
                    productEmptyFilter.classList.toggle(
                        'hidden',
                        visibleCount > 0
                    );
                }

                if (resetProductFilter) {
                    resetProductFilter.classList.toggle(
                        'hidden',
                        !searchKeyword &&
                        selectedCategory === 'all'
                    );
                }
            };

            const updateCategoryButtons = function () {
                categoryFilterButtons.forEach(
                    function (button) {
                        const isActive =
                            button.dataset.categoryId ===
                            selectedCategory;

                        button.classList.toggle(
                            'bg-emerald-600',
                            isActive
                        );

                        button.classList.toggle(
                            'text-white',
                            isActive
                        );

                        button.classList.toggle(
                            'border-emerald-600',
                            isActive
                        );

                        button.classList.toggle(
                            'bg-white',
                            !isActive
                        );

                        button.classList.toggle(
                            'text-gray-600',
                            !isActive
                        );

                        button.classList.toggle(
                            'border-gray-200',
                            !isActive
                        );

                        button.classList.toggle(
                            'hover:border-emerald-300',
                            !isActive
                        );

                        button.classList.toggle(
                            'hover:bg-emerald-50',
                            !isActive
                        );

                        button.classList.toggle(
                            'hover:text-emerald-700',
                            !isActive
                        );
                    }
                );
            };

            categoryFilterButtons.forEach(
                function (button) {
                    button.addEventListener(
                        'click',
                        function () {
                            selectedCategory =
                                button.dataset.categoryId;

                            updateCategoryButtons();
                            filterProducts();
                        }
                    );
                }
            );

            if (productSearch) {
                productSearch.addEventListener(
                    'input',
                    function () {
                        searchKeyword =
                            productSearch.value
                                .trim()
                                .toLowerCase();

                        filterProducts();
                    }
                );
            }

            if (resetProductFilter) {
                resetProductFilter.addEventListener(
                    'click',
                    function () {
                        selectedCategory = 'all';
                        searchKeyword = '';

                        if (productSearch) {
                            productSearch.value = '';
                        }

                        updateCategoryButtons();
                        filterProducts();
                    }
                );
            }

            /*
            |--------------------------------------------------------------------------
            | CART RENDER
            |--------------------------------------------------------------------------
            */

            const getSubtotal = function () {
                return getCartItems().reduce(
                    function (total, item) {
                        return total +
                            Number(item.price || 0) *
                            Number(item.quantity || 0);
                    },
                    0
                );
            };

            const renderCart = function () {
                const items = getCartItems();
                const subtotal = getSubtotal();

                cartCount.textContent =
                    items.length +
                    ' jenis produk';

                clearCartButton.classList.toggle(
                    'hidden',
                    items.length === 0
                );

                paymentWrapper.classList.toggle(
                    'hidden',
                    items.length === 0
                );

                if (items.length === 0) {
                    cartContent.innerHTML = `
                        <div
                            id="empty-cart"
                            class="mt-6 rounded-2xl border border-dashed border-gray-200 bg-gray-50 px-5 py-8 text-center"
                        >
                            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-white text-gray-400 shadow-sm">
                                <svg
                                    class="h-6 w-6"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4h13"
                                    />
                                </svg>
                            </div>

                            <p class="mt-4 font-semibold text-gray-700">
                                Keranjang masih kosong.
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Pilih produk di sebelah kiri.
                            </p>
                        </div>
                    `;

                    if (cartSubtotal) {
                        cartSubtotal.textContent =
                            formatRupiah(0);
                    }

                    if (paymentForm) {
                        paymentForm.dataset.subtotal = '0';
                    }

                    updatePaymentTotal();
                    updateProductStockButtons();

                    return;
                }

                cartContent.innerHTML = `
                    <div
                        id="cart-items"
                        class="mt-6 space-y-4"
                    >
                        ${items.map(function (item) {
                            const itemSubtotal =
                                Number(item.price || 0) *
                                Number(item.quantity || 0);

                            const updateUrl =
                                '{{ url('/transactions/cart') }}/' +
                                item.product_id;

                            const removeUrl =
                                '{{ url('/transactions/cart') }}/' +
                                item.product_id;

                            return `
                                <div
                                    class="cart-item border-b border-gray-100 pb-4"
                                    data-product-id="${item.product_id}"
                                >

                                    <div class="flex justify-between gap-3">

                                        <div class="min-w-0">
                                            <h3 class="font-semibold text-gray-900">
                                                ${escapeHtml(item.name)}
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500">
                                                ${formatRupiah(item.price)}
                                            </p>
                                        </div>

                                        <button
                                            type="button"
                                            class="remove-cart-item text-sm font-semibold text-red-500 transition hover:text-red-700"
                                            data-product-id="${item.product_id}"
                                            data-url="${removeUrl}"
                                        >
                                            Hapus
                                        </button>

                                    </div>

                                    <div class="mt-3 flex items-center justify-between gap-3">

                                        <div class="flex items-center gap-2">

                                            <input
                                                type="number"
                                                min="1"
                                                value="${item.quantity}"
                                                class="cart-quantity w-20 rounded-xl border border-gray-200 text-sm focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                                                data-product-id="${item.product_id}"
                                            >

                                            <button
                                                type="button"
                                                class="update-cart-item rounded-xl bg-gray-100 px-3 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-200"
                                                data-product-id="${item.product_id}"
                                                data-url="${updateUrl}"
                                            >
                                                Update
                                            </button>

                                        </div>

                                        <div class="font-bold text-gray-900">
                                            ${formatRupiah(itemSubtotal)}
                                        </div>

                                    </div>

                                </div>
                            `;
                        }).join('')}
                    </div>
                `;

                if (cartSubtotal) {
                    cartSubtotal.textContent =
                        formatRupiah(subtotal);
                }

                if (paymentForm) {
                    paymentForm.dataset.subtotal =
                        String(subtotal);
                }

                bindCartButtons();
                updatePaymentTotal();
                updateProductStockButtons();
            };

            /*
            |--------------------------------------------------------------------------
            | FETCH
            |--------------------------------------------------------------------------
            */

            const fetchJson = async function (
                url,
                options = {}
            ) {
                const response = await fetch(
                    url,
                    {
                        ...options,
                        headers: {
                            'Accept':
                                'application/json',
                            'X-Requested-With':
                                'XMLHttpRequest',
                            'X-CSRF-TOKEN':
                                csrfToken,
                            ...(options.headers || {})
                        }
                    }
                );

                let data = {};

                try {
                    data =
                        await response.json();
                } catch (error) {
                    throw new Error(
                        'Respons server tidak valid.'
                    );
                }

                if (!response.ok) {
                    throw new Error(
                        data.message ||
                        'Terjadi kesalahan saat memproses permintaan.'
                    );
                }

                return data;
            };

            /*
            |--------------------------------------------------------------------------
            | ADD TO CART
            |--------------------------------------------------------------------------
            */

            const addToCart = async function (form) {
                const productId =
                    form.dataset.productId;

                const stock =
                    Number(
                        form.dataset.stock || 0
                    );

                const currentQuantity =
                    getCartQuantity(productId);

                if (
                    stock <= 0 ||
                    currentQuantity >= stock
                ) {
                    showMessage(
                        stock <= 0
                            ? 'Produk sedang habis.'
                            : 'Jumlah produk di keranjang sudah mencapai stok tersedia.',
                        'error'
                    );

                    updateProductStockButtons();

                    return;
                }

                const button =
                    form.querySelector(
                        'button[type="submit"]'
                    );

                if (button) {
                    button.disabled = true;
                    button.textContent =
                        'Menambahkan...';
                }

                try {
                    const formData =
                        new FormData(form);

                    const data =
                        await fetchJson(
                            form.action,
                            {
                                method: 'POST',
                                body: formData
                            }
                        );

                    cart =
                        data.cart || {};

                    renderCart();

                    showMessage(
                        data.message ||
                        'Produk ditambahkan ke keranjang.'
                    );
                } catch (error) {
                    showMessage(
                        error.message,
                        'error'
                    );

                    updateProductStockButtons();
                }
            };

            /*
            |--------------------------------------------------------------------------
            | UPDATE CART
            |--------------------------------------------------------------------------
            */

            const updateCartItem = async function (
                button
            ) {
                const productId =
                    button.dataset.productId;

                const url =
                    button.dataset.url;

                const quantityInput =
                    document.querySelector(
                        '.cart-quantity[data-product-id="' +
                        productId +
                        '"]'
                    );

                if (!quantityInput) {
                    return;
                }

                const quantity =
                    Number(
                        quantityInput.value || 0
                    );

                const productCard =
                    document.querySelector(
                        '.product-card[data-product-id="' +
                        productId +
                        '"]'
                    );

                const stock =
                    Number(
                        productCard?.dataset.stock || 0
                    );

                if (quantity < 1) {
                    showMessage(
                        'Jumlah produk minimal 1.',
                        'error'
                    );

                    return;
                }

                if (quantity > stock) {
                    showMessage(
                        'Jumlah melebihi stok tersedia. Stok maksimal: ' +
                        stock +
                        '.',
                        'error'
                    );

                    quantityInput.value =
                        Math.max(1, stock);

                    return;
                }

                button.disabled = true;
                button.textContent = '...';

                try {
                    const formData =
                        new FormData();

                    formData.append(
                        '_token',
                        csrfToken
                    );

                    formData.append(
                        '_method',
                        'PATCH'
                    );

                    formData.append(
                        'quantity',
                        quantity
                    );

                    const data =
                        await fetchJson(
                            url,
                            {
                                method: 'POST',
                                body: formData
                            }
                        );

                    cart =
                        data.cart || {};

                    renderCart();

                    showMessage(
                        data.message ||
                        'Jumlah produk diperbarui.'
                    );
                } catch (error) {
                    showMessage(
                        error.message,
                        'error'
                    );
                } finally {
                    button.disabled = false;
                    button.textContent =
                        'Update';
                }
            };

            /*
            |--------------------------------------------------------------------------
            | REMOVE CART
            |--------------------------------------------------------------------------
            */

            const removeCartItem = async function (
                button
            ) {
                const url =
                    button.dataset.url;

                button.disabled = true;
                button.textContent = '...';

                try {
                    const data =
                        await fetchJson(
                            url,
                            {
                                method: 'DELETE'
                            }
                        );

                    cart =
                        data.cart || {};

                    renderCart();

                    showMessage(
                        data.message ||
                        'Produk dihapus dari keranjang.'
                    );
                } catch (error) {
                    showMessage(
                        error.message,
                        'error'
                    );

                    button.disabled = false;
                    button.textContent =
                        'Hapus';
                }
            };

            /*
            |--------------------------------------------------------------------------
            | CLEAR CART
            |--------------------------------------------------------------------------
            */

            const clearCart = async function () {
                if (
                    !confirm(
                        'Kosongkan semua isi keranjang?'
                    )
                ) {
                    return;
                }

                clearCartButton.disabled = true;
                clearCartButton.textContent =
                    'Mengosongkan...';

                try {
                    const url =
                        '{{ route('transactions.cart.clear') }}';

                    const data =
                        await fetchJson(
                            url,
                            {
                                method: 'DELETE'
                            }
                        );

                    cart =
                        data.cart || {};

                    renderCart();

                    showMessage(
                        data.message ||
                        'Keranjang dikosongkan.'
                    );
                } catch (error) {
                    showMessage(
                        error.message,
                        'error'
                    );
                } finally {
                    clearCartButton.disabled = false;
                    clearCartButton.textContent =
                        'Kosongkan';
                }
            };

            /*
            |--------------------------------------------------------------------------
            | BIND CART BUTTONS
            |--------------------------------------------------------------------------
            */

            const bindCartButtons = function () {
                document
                    .querySelectorAll(
                        '.update-cart-item'
                    )
                    .forEach(function (button) {
                        button.addEventListener(
                            'click',
                            function () {
                                updateCartItem(
                                    button
                                );
                            }
                        );
                    });

                document
                    .querySelectorAll(
                        '.remove-cart-item'
                    )
                    .forEach(function (button) {
                        button.addEventListener(
                            'click',
                            function () {
                                removeCartItem(
                                    button
                                );
                            }
                        );
                    });
            };

            /*
            |--------------------------------------------------------------------------
            | BIND ADD BUTTONS
            |--------------------------------------------------------------------------
            */

            document
                .querySelectorAll(
                    '.cart-add-form'
                )
                .forEach(function (form) {
                    form.addEventListener(
                        'submit',
                        function (event) {
                            event.preventDefault();

                            addToCart(form);
                        }
                    );
                });

            clearCartButton.addEventListener(
                'click',
                clearCart
            );

            /*
            |--------------------------------------------------------------------------
            | PEMBAYARAN
            |--------------------------------------------------------------------------
            */

            if (!paymentForm) {
                updateProductStockButtons();
                return;
            }

            const discountInput =
                document.getElementById('discount');

            const paidAmountInput =
                document.getElementById('paid_amount');

            const totalElement =
                document.getElementById('payment-total');

            const changeElement =
                document.getElementById('change-amount');

            const changeBox =
                document.getElementById('change-box');

            const cashMessage =
                document.getElementById('cash-message');

            const cashSection =
                document.getElementById(
                    'cash-payment-section'
                );

            const qrisSection =
                document.getElementById(
                    'qris-payment-section'
                );

            const transferSection =
                document.getElementById(
                    'transfer-payment-section'
                );

            const quickButtons =
                document.querySelectorAll(
                    '.cash-quick-button'
                );

            const exactCashButton =
                document.getElementById(
                    'exact-cash-button'
                );

            const getTotal = function () {
                const subtotal =
                    Number(
                        paymentForm.dataset.subtotal ||
                        0
                    );

                const discount =
                    Number(
                        discountInput.value || 0
                    );

                if (discount < 0) {
                    return subtotal;
                }

                return Math.max(
                    0,
                    subtotal - discount
                );
            };

            const updatePaymentTotal = function () {
                if (
                    !totalElement ||
                    !discountInput
                ) {
                    return;
                }

                const total =
                    getTotal();

                totalElement.textContent =
                    formatRupiah(total);

                updateChange();
            };

            const updateChange = function () {
                if (!paidAmountInput) {
                    return;
                }

                const total =
                    getTotal();

                const paidAmount =
                    Number(
                        paidAmountInput.value || 0
                    );

                if (paidAmount <= 0) {
                    changeElement.textContent =
                        'Rp0';

                    changeBox.className =
                        'mt-4 rounded-2xl border border-gray-200 bg-gray-50 p-4';

                    cashMessage.textContent =
                        'Masukkan uang pelanggan.';

                    cashMessage.className =
                        'mt-1 text-xs text-gray-500';

                    return;
                }

                const difference =
                    paidAmount - total;

                if (difference < 0) {
                    changeElement.textContent =
                        formatRupiah(0);

                    changeBox.className =
                        'mt-4 rounded-2xl border border-red-200 bg-red-50 p-4';

                    cashMessage.textContent =
                        'Uang masih kurang ' +
                        formatRupiah(
                            Math.abs(difference)
                        ) +
                        '.';

                    cashMessage.className =
                        'mt-1 text-xs text-red-600';

                    return;
                }

                changeElement.textContent =
                    formatRupiah(
                        difference
                    );

                changeBox.className =
                    'mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-4';

                cashMessage.textContent =
                    'Kembalian siap diberikan ke pelanggan.';

                cashMessage.className =
                    'mt-1 text-xs text-emerald-600';
            };

            const updatePaymentMethod = function () {
                const selectedMethod =
                    document.querySelector(
                        'input[name="payment_method"]:checked'
                    );

                if (!selectedMethod) {
                    return;
                }

                const method =
                    selectedMethod.value;

                cashSection.classList.toggle(
                    'hidden',
                    method !== 'cash'
                );

                qrisSection.classList.toggle(
                    'hidden',
                    method !== 'qris'
                );

                transferSection.classList.toggle(
                    'hidden',
                    method !== 'transfer'
                );

                if (method !== 'cash') {
                    paidAmountInput.value = '';

                    changeElement.textContent =
                        'Rp0';

                    changeBox.className =
                        'mt-4 rounded-2xl border border-gray-200 bg-gray-50 p-4';
                }
            };

            const resetPaymentForm = function () {
                discountInput.value = '0';
                paidAmountInput.value = '';

                const cashRadio =
                    document.querySelector(
                        'input[name="payment_method"][value="cash"]'
                    );

                if (cashRadio) {
                    cashRadio.checked = true;
                }

                changeElement.textContent =
                    'Rp0';

                changeBox.className =
                    'mt-4 rounded-2xl border border-gray-200 bg-gray-50 p-4';

                cashMessage.textContent =
                    'Masukkan uang pelanggan.';

                cashMessage.className =
                    'mt-1 text-xs text-gray-500';

                updatePaymentMethod();
                updatePaymentTotal();
            };

            const showQrisResult = function (
                transaction
            ) {
                if (!qrisResultWrapper) {
                    return;
                }

                qrisInvoice.textContent =
                    transaction.invoice_number ||
                    '-';

                qrisTotal.textContent =
                    formatRupiah(
                        transaction.total || 0
                    );

                qrisReference.textContent =
                    transaction.payment_reference ||
                    '-';

                qrisExpiresAt.textContent =
                    formatDateTime(
                        transaction.payment_expires_at
                    );

                qrisResultWrapper.classList.remove(
                    'hidden'
                );

                qrisResultWrapper.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            };

            const hideQrisResult = function () {
                if (!qrisResultWrapper) {
                    return;
                }

                qrisResultWrapper.classList.add(
                    'hidden'
                );

                qrisInvoice.textContent = '-';
                qrisTotal.textContent = 'Rp0';
                qrisReference.textContent = '-';
                qrisExpiresAt.textContent = '-';
            };

            discountInput.addEventListener(
                'input',
                updatePaymentTotal
            );

            paidAmountInput.addEventListener(
                'input',
                updateChange
            );

            document
                .querySelectorAll(
                    'input[name="payment_method"]'
                )
                .forEach(function (radio) {
                    radio.addEventListener(
                        'change',
                        updatePaymentMethod
                    );
                });

            quickButtons.forEach(
                function (button) {
                    button.addEventListener(
                        'click',
                        function () {
                            paidAmountInput.value =
                                button.dataset.cashAmount;

                            updateChange();

                            paidAmountInput.focus();
                        }
                    );
                }
            );

            exactCashButton.addEventListener(
                'click',
                function () {
                    paidAmountInput.value =
                        Math.round(
                            getTotal()
                        );

                    updateChange();

                    paidAmountInput.focus();
                }
            );

            newTransactionButton.addEventListener(
                'click',
                function () {
                    hideQrisResult();

                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                }
            );

            paymentForm.addEventListener(
                'submit',
                async function (event) {
                    event.preventDefault();

                    const selectedMethod =
                        document.querySelector(
                            'input[name="payment_method"]:checked'
                        );

                    if (!selectedMethod) {
                        showMessage(
                            'Silakan pilih metode pembayaran.',
                            'error'
                        );

                        return;
                    }

                    const method =
                        selectedMethod.value;

                    const total =
                        getTotal();

                    const paidAmount =
                        Number(
                            paidAmountInput.value || 0
                        );

                    if (
                        method === 'cash' &&
                        paidAmount < total
                    ) {
                        showMessage(
                            'Uang pelanggan masih kurang ' +
                            formatRupiah(
                                total - paidAmount
                            ) +
                            '.',
                            'error'
                        );

                        paidAmountInput.focus();

                        return;
                    }

                    if (paymentSubmitButton) {
                        paymentSubmitButton.disabled =
                            true;

                        paymentSubmitButton.textContent =
                            method === 'qris'
                                ? 'Membuat Pembayaran QRIS...'
                                : 'Menyimpan...';
                    }

                    try {
                        const formData =
                            new FormData(
                                paymentForm
                            );

                        const data =
                            await fetchJson(
                                paymentForm.action,
                                {
                                    method: 'POST',
                                    body: formData
                                }
                            );

                        cart = {};

                        renderCart();

                        if (
                            data.transaction &&
                            data.transaction.payment_method ===
                                'qris'
                        ) {
                            showQrisResult(
                                data.transaction
                            );

                            showMessage(
                                data.message ||
                                'Transaksi QRIS berhasil dibuat.'
                            );
                        } else {
                            hideQrisResult();

                            resetPaymentForm();

                            showMessage(
                                data.message +
                                ' Invoice: ' +
                                data.transaction.invoice_number
                            );
                        }
                    } catch (error) {
                        showMessage(
                            error.message,
                            'error'
                        );
                    } finally {
                        if (paymentSubmitButton) {
                            paymentSubmitButton.disabled =
                                false;

                            paymentSubmitButton.textContent =
                                'Bayar & Simpan Transaksi';
                        }
                    }
                }
            );

            updateCategoryButtons();
            filterProducts();
            renderCart();
            updatePaymentTotal();
            updatePaymentMethod();
            updateProductStockButtons();
        });
    </script>

</x-app-layout>