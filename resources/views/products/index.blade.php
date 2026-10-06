<x-app-layout>

<x-slot name="header">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h2 class="text-xl font-bold tracking-tight text-gray-800">
                Produk
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Kelola produk dan stok bisnis kamu.
            </p>
        </div>

        <a
            href="{{ route('products.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
        >
            <svg
                class="h-4 w-4"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                aria-hidden="true"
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
</x-slot>

<div class="relative min-h-screen overflow-hidden bg-gray-50 py-8 sm:py-10">

    {{-- Emerald Glow --}}
    <div class="pointer-events-none absolute -left-32 -top-24 h-72 w-72 rounded-full bg-emerald-100/50 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-32 top-40 h-72 w-72 rounded-full bg-green-100/40 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4">
                <div class="flex items-center gap-3">

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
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
                                d="M5 13l4 4L19 7"
                            />
                        </svg>
                    </div>

                    <p class="text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </p>

                </div>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-5">
                <div class="flex gap-3">

                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-red-100 text-red-600">
                        !
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-red-800">
                            Terdapat kesalahan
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

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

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
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"
                                />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-base font-bold text-gray-900">
                                Daftar Produk
                            </h3>

                            <p class="text-sm text-gray-500">
                                Kelola produk yang tersedia di bisnis kamu.
                            </p>
                        </div>

                    </div>

                    <div class="inline-flex w-fit items-center rounded-full bg-emerald-50 px-3 py-1.5">
                        <span class="mr-2 h-2 w-2 rounded-full bg-emerald-500"></span>

                        <span class="text-xs font-semibold text-emerald-700">
                            {{ $products->count() }} produk
                        </span>
                    </div>

                </div>

            </div>

            <div class="p-6 sm:p-8">

                @if ($products->isEmpty())

                    {{-- Empty State --}}
                    <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-6 py-12 text-center">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <svg
                                class="h-7 w-7"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"
                                />
                            </svg>
                        </div>

                        <p class="mt-4 font-semibold text-gray-800">
                            Belum ada produk.
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            Tambahkan produk pertama untuk bisnis kamu.
                        </p>

                        <a
                            href="{{ route('products.create') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                        >
                            <svg
                                class="h-4 w-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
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

                    {{-- Desktop / Tablet Table --}}
                    <div class="overflow-hidden rounded-2xl border border-gray-200">

                        <div class="overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-200">

                                <thead class="bg-gray-50">
                                    <tr>

                                        <th class="whitespace-nowrap px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Gambar
                                        </th>

                                        <th class="whitespace-nowrap px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Nama
                                        </th>

                                        <th class="whitespace-nowrap px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Kategori
                                        </th>

                                        <th class="whitespace-nowrap px-5 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            SKU
                                        </th>

                                        <th class="whitespace-nowrap px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Harga
                                        </th>

                                        <th class="whitespace-nowrap px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Stok
                                        </th>

                                        <th class="whitespace-nowrap px-5 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                            Aksi
                                        </th>

                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100 bg-white">

                                    @foreach ($products as $product)

                                        <tr class="transition hover:bg-emerald-50/30">

                                            {{-- Gambar --}}
                                            <td class="whitespace-nowrap px-5 py-4">

                                                @if ($product->image)

                                                    <img
                                                        src="{{ asset('storage/' . $product->image) }}"
                                                        alt="{{ $product->name }}"
                                                        class="h-14 w-14 rounded-xl border border-gray-200 object-cover shadow-sm"
                                                    >

                                                @else

                                                    <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-gray-200 bg-gray-50 text-xs font-medium text-gray-400">
                                                        No Image
                                                    </div>

                                                @endif

                                            </td>

                                            {{-- Nama --}}
                                            <td class="whitespace-nowrap px-5 py-4">

                                                <span class="font-semibold text-gray-900">
                                                    {{ $product->name }}
                                                </span>

                                            </td>

                                            {{-- Kategori --}}
                                            <td class="whitespace-nowrap px-5 py-4">

                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                    {{ $product->category->name }}
                                                </span>

                                            </td>

                                            {{-- SKU --}}
                                            <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-500">
                                                {{ $product->sku ?? '-' }}
                                            </td>

                                            {{-- Harga --}}
                                            <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold text-gray-800">
                                                Rp {{ number_format($product->price, 0, ',', '.') }}
                                            </td>

                                            {{-- Stok --}}
                                            <td class="whitespace-nowrap px-5 py-4 text-right">

                                                @if ($product->stock <= 5)
                                                    <span class="inline-flex items-center rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-600">
                                                        {{ $product->stock }} {{ $product->unit }}
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                        {{ $product->stock }} {{ $product->unit }}
                                                    </span>
                                                @endif

                                            </td>

                                            {{-- Aksi --}}
                                            <td class="whitespace-nowrap px-5 py-4">

                                                <div class="flex justify-end gap-2">

                                                    <a
                                                        href="{{ route('products.edit', $product) }}"
                                                        class="inline-flex items-center rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1"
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
                                                            class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-1"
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

                    </div>

                @endif

            </div>

        </div>

    </div>

</div>

</x-app-layout>
