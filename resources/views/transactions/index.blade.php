<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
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

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- PESAN --}}
            <div
                id="cart-message"
                class="hidden mb-6 p-4 rounded-md text-sm"
            ></div>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-800 rounded-md">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- PRODUK --}}
                <div class="lg:col-span-2">
                    <div class="bg-white shadow-sm sm:rounded-lg">
                        <div class="p-6">

                            {{-- HEADER PRODUK --}}
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                                <div>
                                    <h1 class="text-xl font-bold text-gray-900">
                                        Pilih Produk
                                    </h1>

                                    <p
                                        id="product-count-text"
                                        class="mt-1 text-sm text-gray-500"
                                    >
                                        {{ $products->count() }} produk tersedia.
                                    </p>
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
                                            class="w-full rounded-lg border-gray-300 pl-10 pr-4 py-2.5 text-sm shadow-sm focus:border-gray-500 focus:ring-gray-500"
                                        >

                                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                class="h-5 w-5"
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

                                <div class="mt-6 p-6 bg-gray-50 rounded-lg text-center">
                                    <p class="font-medium text-gray-700">
                                        Belum ada produk.
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Tambahkan produk terlebih dahulu.
                                    </p>

                                    <a
                                        href="{{ route('products.create') }}"
                                        class="inline-block mt-4 px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700"
                                    >
                                        + Tambah Produk
                                    </a>
                                </div>

                            @else

                                {{-- FILTER KATEGORI --}}
                                <div class="mt-6">
                                    <div class="flex items-center justify-between gap-3">
                                        <p class="text-sm font-semibold text-gray-900">
                                            Kategori
                                        </p>

                                        <button
                                            type="button"
                                            id="reset-product-filter"
                                            class="hidden text-xs font-semibold text-gray-600 hover:text-gray-900"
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
                                            class="category-filter-button shrink-0 rounded-full bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition"
                                            data-category-id="all"
                                        >
                                            Semua
                                        </button>

                                        @foreach ($categories as $category)
                                            <button
                                                type="button"
                                                class="category-filter-button shrink-0 rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:border-gray-500 hover:bg-gray-50"
                                                data-category-id="{{ $category->id }}"
                                            >
                                                {{ $category->name }}
                                            </button>
                                        @endforeach

                                        @if ($uncategorizedCount > 0)
                                            <button
                                                type="button"
                                                class="category-filter-button shrink-0 rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:border-gray-500 hover:bg-gray-50"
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
                                    class="hidden mt-6 p-8 bg-gray-50 rounded-lg text-center"
                                >
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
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

                                    <p class="mt-3 font-medium text-gray-700">
                                        Produk tidak ditemukan.
                                    </p>

                                    <p class="mt-1 text-sm text-gray-500">
                                        Coba kata kunci atau kategori lain.
                                    </p>
                                </div>

                                {{-- GRID PRODUK --}}
                                <div
                                    id="product-grid"
                                    class="mt-6 grid grid-cols-2 sm:grid-cols-3 gap-4"
                                >

                                    @foreach ($products as $product)

                                        @php
                                            $stock = (int) $product->stock;
                                            $isOutOfStock = $stock <= 0;
                                            $isLowStock = $stock > 0 && $stock <= 5;
                                        @endphp

                                        <div
                                            class="product-card border rounded-lg overflow-hidden transition
                                                {{ $isOutOfStock
                                                    ? 'border-gray-200 bg-gray-50 opacity-80'
                                                    : 'border-gray-200 bg-white hover:border-gray-400 hover:shadow-sm'
                                                }}"
                                            data-product-name="{{ strtolower($product->name) }}"
                                            data-category-id="{{ $product->category_id ?? 'none' }}"
                                            data-product-id="{{ $product->id }}"
                                            data-stock="{{ $stock }}"
                                        >

                                            {{-- GAMBAR PRODUK --}}
                                            <div class="relative">

                                                @if ($product->image)
                                                    <img
                                                        src="{{ asset('storage/' . $product->image) }}"
                                                        alt="{{ $product->name }}"
                                                        class="w-full h-32 object-cover {{ $isOutOfStock ? 'grayscale' : '' }}"
                                                    >
                                                @else
                                                    <div class="w-full h-32 bg-gray-100 flex items-center justify-center text-sm text-gray-400">
                                                        No Image
                                                    </div>
                                                @endif

                                                {{-- BADGE STOK --}}
                                                <div class="absolute top-2 right-2">
                                                    @if ($isOutOfStock)
                                                        <span class="stock-badge inline-flex items-center rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700 shadow-sm">
                                                            Habis
                                                        </span>
                                                    @elseif ($isLowStock)
                                                        <span class="stock-badge inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-700 shadow-sm">
                                                            Stok Menipis
                                                        </span>
                                                    @else
                                                        <span class="stock-badge inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700 shadow-sm">
                                                            Tersedia
                                                        </span>
                                                    @endif
                                                </div>

                                            </div>

                                            <div class="p-4">

                                                <div class="min-h-[48px]">
                                                    <h3 class="font-semibold text-gray-900 line-clamp-2">
                                                        {{ $product->name }}
                                                    </h3>
                                                </div>

                                                {{-- INFO STOK --}}
                                                <div class="mt-2 flex items-center justify-between gap-2">

                                                    <p
                                                        class="stock-text text-sm font-medium
                                                            {{ $isOutOfStock
                                                                ? 'text-red-600'
                                                                : ($isLowStock ? 'text-yellow-600' : 'text-gray-500')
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
                                                    <p class="mt-1 text-xs text-gray-400 truncate">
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
                                                        class="mt-3 cart-add-form"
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
                                                            class="cart-add-button w-full px-3 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 text-sm font-medium transition disabled:cursor-not-allowed disabled:opacity-50"
                                                        >
                                                            + Tambah
                                                        </button>
                                                    </form>

                                                @else

                                                    <button
                                                        type="button"
                                                        disabled
                                                        class="mt-3 w-full px-3 py-2 bg-gray-200 text-gray-400 rounded-md text-sm font-medium cursor-not-allowed"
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

                    <div class="bg-white shadow-sm sm:rounded-lg">
                        <div class="p-6">

                            <div class="flex items-center justify-between">

                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">
                                        Keranjang
                                    </h2>

                                    <p
                                        id="cart-count"
                                        class="mt-1 text-sm text-gray-500"
                                    >
                                        {{ count($cart) }} jenis produk
                                    </p>
                                </div>

                                <button
                                    type="button"
                                    id="clear-cart-button"
                                    class="{{ empty($cart) ? 'hidden' : '' }} text-sm text-red-600 hover:text-red-800"
                                >
                                    Kosongkan
                                </button>

                            </div>

                            {{-- ISI KERANJANG --}}
                            <div id="cart-content">

                                @if (empty($cart))

                                    <div
                                        id="empty-cart"
                                        class="mt-6 p-6 bg-gray-50 rounded-lg text-center"
                                    >
                                        <p class="font-medium text-gray-700">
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
                                                class="border-b border-gray-200 pb-4 cart-item"
                                                data-product-id="{{ $item['product_id'] }}"
                                            >

                                                <div class="flex justify-between gap-3">

                                                    <div class="min-w-0">
                                                        <h3 class="font-medium text-gray-900">
                                                            {{ $item['name'] }}
                                                        </h3>

                                                        <p class="mt-1 text-sm text-gray-500">
                                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                                        </p>
                                                    </div>

                                                    <button
                                                        type="button"
                                                        class="remove-cart-item text-sm text-red-600 hover:text-red-800"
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
                                                            class="cart-quantity w-20 rounded-md border-gray-300 text-sm"
                                                            data-product-id="{{ $item['product_id'] }}"
                                                        >

                                                        <button
                                                            type="button"
                                                            class="update-cart-item px-3 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 text-sm"
                                                            data-product-id="{{ $item['product_id'] }}"
                                                            data-url="{{ route('transactions.cart.update', $item['product_id']) }}"
                                                        >
                                                            Update
                                                        </button>

                                                    </div>

                                                    <div class="font-semibold text-gray-900">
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

                                <div class="mt-6 pt-4 border-t border-gray-200">

                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">
                                            Subtotal
                                        </span>

                                        <span
                                            id="cart-subtotal"
                                            class="font-bold text-lg text-gray-900"
                                        >
                                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <form
                                        method="POST"
                                        action="{{ route('transactions.store') }}"
                                        class="mt-6 space-y-4"
                                        id="payment-form"
                                        data-subtotal="{{ $subtotal }}"
                                    >
                                        @csrf

                                        {{-- DISKON --}}
                                        <div>
                                            <label
                                                for="discount"
                                                class="block text-sm font-medium text-gray-700"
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
                                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500"
                                            >
                                        </div>

                                        {{-- TOTAL --}}
                                        <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg">

                                            <div class="flex items-center justify-between">
                                                <span class="text-sm text-gray-600">
                                                    Total Pembayaran
                                                </span>

                                                <span
                                                    id="payment-total"
                                                    class="text-xl font-bold text-gray-900"
                                                >
                                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                                </span>
                                            </div>

                                        </div>

                                        {{-- METODE PEMBAYARAN --}}
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">
                                                Metode Pembayaran
                                            </label>

                                            <div class="mt-2 grid grid-cols-3 gap-2">

                                                <label class="cursor-pointer">
                                                    <input
                                                        type="radio"
                                                        name="payment_method"
                                                        value="cash"
                                                        class="peer sr-only"
                                                        checked
                                                    >

                                                    <div class="p-3 border border-gray-300 rounded-lg text-center peer-checked:border-gray-800 peer-checked:bg-gray-100">
                                                        <div class="font-semibold text-gray-900">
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

                                                    <div class="p-3 border border-gray-300 rounded-lg text-center peer-checked:border-gray-800 peer-checked:bg-gray-100">
                                                        <div class="font-semibold text-gray-900">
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

                                                    <div class="p-3 border border-gray-300 rounded-lg text-center peer-checked:border-gray-800 peer-checked:bg-gray-100">
                                                        <div class="font-semibold text-gray-900">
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
                                                    class="block text-sm font-medium text-gray-700"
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
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500"
                                                    placeholder="Masukkan uang dari pelanggan"
                                                >
                                            </div>

                                            <div class="mt-3 grid grid-cols-2 gap-2">

                                                <button
                                                    type="button"
                                                    data-cash-amount="20000"
                                                    class="cash-quick-button px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm font-medium"
                                                >
                                                    Rp20.000
                                                </button>

                                                <button
                                                    type="button"
                                                    data-cash-amount="50000"
                                                    class="cash-quick-button px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm font-medium"
                                                >
                                                    Rp50.000
                                                </button>

                                                <button
                                                    type="button"
                                                    data-cash-amount="100000"
                                                    class="cash-quick-button px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm font-medium"
                                                >
                                                    Rp100.000
                                                </button>

                                                <button
                                                    type="button"
                                                    id="exact-cash-button"
                                                    class="px-3 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 text-sm font-medium"
                                                >
                                                    Uang Pas
                                                </button>

                                            </div>

                                            <div
                                                id="change-box"
                                                class="mt-4 p-4 rounded-lg border border-gray-200 bg-gray-50"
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
                                            <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg">

                                                <p class="font-semibold text-gray-900">
                                                    Pembayaran QRIS
                                                </p>

                                                <p class="mt-1 text-sm text-gray-500">
                                                    Prototype QRIS. Setelah payment gateway terintegrasi,
                                                    QR Code asli akan ditampilkan di sini.
                                                </p>

                                                <div class="mt-3 p-4 bg-white border border-dashed border-gray-300 rounded-md text-center">
                                                    <p class="text-sm text-gray-500">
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
                                            <div class="p-4 bg-gray-50 border border-gray-200 rounded-lg">

                                                <p class="font-semibold text-gray-900">
                                                    Pembayaran Transfer
                                                </p>

                                                <p class="mt-1 text-sm text-gray-500">
                                                    Konfirmasi transfer dari pelanggan sebelum menyelesaikan transaksi.
                                                </p>

                                                <div class="mt-3 p-4 bg-white border border-dashed border-gray-300 rounded-md text-center">
                                                    <p class="text-sm text-gray-500">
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
                                            class="w-full px-4 py-3 bg-gray-800 text-white rounded-md hover:bg-gray-700 font-semibold disabled:cursor-not-allowed disabled:opacity-50"
                                        >
                                            Bayar & Simpan Transaksi
                                        </button>

                                    </form>

                                    <p class="mt-3 text-xs text-gray-500 text-center">
                                        Untuk Cash, kembalian dihitung otomatis.
                                        QRIS dan Transfer akan diintegrasikan lebih lanjut.
                                    </p>

                                </div>

                            </div>

                            {{-- HASIL PROTOTYPE QRIS --}}
                            <div
                                id="qris-result-wrapper"
                                class="hidden mt-6 pt-6 border-t border-gray-200"
                            >

                                <div class="p-5 bg-yellow-50 border border-yellow-200 rounded-lg">

                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-yellow-100 flex items-center justify-center">
                                            <span class="text-lg">⌛</span>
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

                                    <div class="mt-5 p-4 bg-white border border-yellow-200 rounded-lg">

                                        <div class="flex justify-center">
                                            <div class="w-40 h-40 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50">
                                                <div class="text-center px-4">
                                                    <div class="text-3xl">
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
                                                    class="text-sm font-semibold text-gray-900 text-right"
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
                                                    class="text-sm font-semibold text-gray-900 text-right"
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
                                                    class="text-sm font-semibold text-gray-900 text-right break-all"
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
                                                    class="text-sm font-semibold text-gray-900 text-right"
                                                >
                                                    -
                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                    <div class="mt-4 p-3 bg-white rounded-md border border-yellow-200">
                                        <p class="text-xs text-gray-600">
                                            <strong>Prototype:</strong>
                                            pembayaran belum benar-benar terhubung ke QRIS.
                                            Setelah payment gateway dipasang, panel ini akan menampilkan
                                            QR Code asli dan status pembayaran secara otomatis.
                                        </p>
                                    </div>

                                    <button
                                        type="button"
                                        id="new-transaction-button"
                                        class="mt-4 w-full px-4 py-3 bg-gray-800 text-white rounded-md hover:bg-gray-700 font-semibold"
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
                    'mb-6 p-4 rounded-md text-sm ' +
                    (
                        type === 'error'
                            ? 'bg-red-100 text-red-800'
                            : 'bg-green-100 text-green-800'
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
                                'stock-badge inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-700 shadow-sm';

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
                                'stock-badge inline-flex items-center rounded-full bg-yellow-100 px-2.5 py-1 text-xs font-semibold text-yellow-700 shadow-sm';

                            stockBadge.textContent =
                                'Stok Menipis';
                        } else {
                            stockBadge.className =
                                'stock-badge inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700 shadow-sm';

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
                            'bg-gray-900',
                            isActive
                        );

                        button.classList.toggle(
                            'text-white',
                            isActive
                        );

                        button.classList.toggle(
                            'border-gray-900',
                            isActive
                        );

                        button.classList.toggle(
                            'bg-white',
                            !isActive
                        );

                        button.classList.toggle(
                            'text-gray-700',
                            !isActive
                        );

                        button.classList.toggle(
                            'border-gray-300',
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
                            class="mt-6 p-6 bg-gray-50 rounded-lg text-center"
                        >
                            <p class="font-medium text-gray-700">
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
                                    class="border-b border-gray-200 pb-4 cart-item"
                                    data-product-id="${item.product_id}"
                                >

                                    <div class="flex justify-between gap-3">

                                        <div class="min-w-0">
                                            <h3 class="font-medium text-gray-900">
                                                ${escapeHtml(item.name)}
                                            </h3>

                                            <p class="mt-1 text-sm text-gray-500">
                                                ${formatRupiah(item.price)}
                                            </p>
                                        </div>

                                        <button
                                            type="button"
                                            class="remove-cart-item text-sm text-red-600 hover:text-red-800"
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
                                                class="cart-quantity w-20 rounded-md border-gray-300 text-sm"
                                                data-product-id="${item.product_id}"
                                            >

                                            <button
                                                type="button"
                                                class="update-cart-item px-3 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 text-sm"
                                                data-product-id="${item.product_id}"
                                                data-url="${updateUrl}"
                                            >
                                                Update
                                            </button>

                                        </div>

                                        <div class="font-semibold text-gray-900">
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
                        'mt-4 p-4 rounded-lg border border-gray-200 bg-gray-50';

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
                        'mt-4 p-4 rounded-lg border border-red-200 bg-red-50';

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
                    'mt-4 p-4 rounded-lg border border-green-200 bg-green-50';

                cashMessage.textContent =
                    'Kembalian siap diberikan ke pelanggan.';

                cashMessage.className =
                    'mt-1 text-xs text-green-600';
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
                        'mt-4 p-4 rounded-lg border border-gray-200 bg-gray-50';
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
                    'mt-4 p-4 rounded-lg border border-gray-200 bg-gray-50';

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