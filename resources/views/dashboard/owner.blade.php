<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-500">
                        Area Owner
                    </span>
                </div>

                <h2 class="mt-1 text-xl font-bold tracking-tight text-gray-900">
                    Dashboard Owner
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Pantau bisnis dan kelola operasional dalam satu tempat.
                </p>
            </div>

            <a
                href="{{ route('transactions.index') }}"
                class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition duration-200 hover:bg-emerald-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
            >
                <span class="mr-2 text-lg leading-none">+</span>
                Transaksi Baru
            </a>
        </div>
    </x-slot>

    @php
        $user = auth()->user();
        $business = $user->business;

        $todayRevenue = $todayRevenue ?? 0;
        $todayTransactionCount = $todayTransactionCount ?? 0;
        $productCount = $productCount ?? 0;
        $categoryCount = $categoryCount ?? 0;
        $lowStockCount = $lowStockCount ?? 0;
        $recentTransactions = $recentTransactions ?? collect();
    @endphp

    <div class="min-h-screen bg-gray-50 py-6 sm:py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            {{-- Welcome --}}
            <section class="relative overflow-hidden rounded-3xl bg-emerald-600 shadow-lg shadow-emerald-100">
                <div class="relative z-10 p-6 sm:p-8 lg:p-10">
                    <div class="max-w-2xl">

                        <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 backdrop-blur-sm">
                            <span class="h-1.5 w-1.5 rounded-full bg-white"></span>

                            <span class="text-xs font-medium text-white/90">
                                Panel pengelolaan bisnis
                            </span>
                        </div>

                        <p class="mt-5 text-sm font-medium text-emerald-100">
                            Selamat datang kembali,
                        </p>

                        <h1 class="mt-1 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            {{ $user->name }}
                        </h1>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-emerald-50 sm:text-base">
                            Kelola penjualan, produk, stok, dan tim kasir
                            {{ $business?->name ? 'untuk '.$business->name : 'bisnis kamu' }}.
                        </p>

                        <div class="mt-6 flex flex-wrap gap-3">
                            <a
                                href="{{ route('transactions.index') }}"
                                class="inline-flex items-center rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:bg-emerald-50 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-emerald-600"
                            >
                                Buka Kasir
                                <span class="ml-2">→</span>
                            </a>

                            <a
                                href="{{ route('transactions.history') }}"
                                class="inline-flex items-center rounded-xl border border-white/25 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-emerald-600"
                            >
                                Riwayat Transaksi
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Ornamen hijau --}}
                <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -right-8 -top-8 h-48 w-48 rounded-full border border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-28 right-28 h-64 w-64 rounded-full bg-white/[0.05]"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-16 h-40 w-40 rounded-full bg-white/[0.04]"></div>
            </section>

            {{-- KPI --}}
            <section>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-gray-900">
                        Ringkasan Hari Ini
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Performa bisnis berdasarkan transaksi yang sudah dibayar.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

                    {{-- Omzet --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Omzet Hari Ini
                                </p>

                                <p class="mt-3 text-2xl font-bold tracking-tight text-gray-900">
                                    Rp {{ number_format($todayRevenue, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-sm font-bold text-emerald-700">
                                Rp
                            </div>
                        </div>

                        <p class="mt-4 text-xs text-gray-400">
                            Total transaksi berhasil hari ini.
                        </p>
                    </div>

                    {{-- Transaksi --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Transaksi Hari Ini
                                </p>

                                <p class="mt-3 text-3xl font-bold tracking-tight text-gray-900">
                                    {{ number_format($todayTransactionCount, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                                ↗
                            </div>
                        </div>

                        <a
                            href="{{ route('transactions.history') }}"
                            class="mt-4 inline-flex items-center text-sm font-semibold text-emerald-600 transition hover:text-emerald-700"
                        >
                            Lihat riwayat
                            <span class="ml-1">→</span>
                        </a>
                    </div>

                    {{-- Produk --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Total Produk
                                </p>

                                <p class="mt-3 text-3xl font-bold tracking-tight text-gray-900">
                                    {{ number_format($productCount, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                                ▦
                            </div>
                        </div>

                        <a
                            href="{{ route('products.index') }}"
                            class="mt-4 inline-flex items-center text-sm font-semibold text-emerald-600 transition hover:text-emerald-700"
                        >
                            Kelola produk
                            <span class="ml-1">→</span>
                        </a>
                    </div>

                    {{-- Kategori --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Total Kategori
                                </p>

                                <p class="mt-3 text-3xl font-bold tracking-tight text-gray-900">
                                    {{ number_format($categoryCount, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                                ▤
                            </div>
                        </div>

                        <a
                            href="{{ route('categories.index') }}"
                            class="mt-4 inline-flex items-center text-sm font-semibold text-emerald-600 transition hover:text-emerald-700"
                        >
                            Kelola kategori
                            <span class="ml-1">→</span>
                        </a>
                    </div>

                    {{-- Stok Menipis --}}
                    <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-gray-500">
                                    Stok Menipis
                                </p>

                                <p class="mt-3 text-3xl font-bold tracking-tight {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-gray-900' }}">
                                    {{ number_format($lowStockCount, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $lowStockCount > 0 ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                {{ $lowStockCount > 0 ? '!' : '✓' }}
                            </div>
                        </div>

                        @if ($lowStockCount > 0)
                            <a
                                href="{{ route('products.index') }}"
                                class="mt-4 inline-flex items-center text-sm font-semibold text-amber-700 transition hover:text-amber-900"
                            >
                                Periksa stok
                                <span class="ml-1">→</span>
                            </a>
                        @else
                            <p class="mt-4 text-xs text-gray-400">
                                Semua stok dalam kondisi aman.
                            </p>
                        @endif
                    </div>

                </div>
            </section>

            {{-- Transaksi Terbaru --}}
            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 class="font-bold text-gray-900">
                            Transaksi Terbaru
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Aktivitas transaksi terbaru di bisnis kamu.
                        </p>
                    </div>

                    <a
                        href="{{ route('transactions.history') }}"
                        class="inline-flex w-fit items-center text-sm font-semibold text-emerald-600 hover:text-emerald-700"
                    >
                        Lihat semua
                        <span class="ml-1">→</span>
                    </a>
                </div>

                @if ($recentTransactions->isNotEmpty())
                    <div class="divide-y divide-gray-100">
                        @foreach ($recentTransactions as $transaction)
                            <a
                                href="{{ route('transactions.show', $transaction->id) }}"
                                class="block px-5 py-4 transition hover:bg-emerald-50/40 sm:px-6"
                            >
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="font-semibold text-gray-900">
                                                {{ $transaction->invoice_number }}
                                            </p>

                                            @if ($transaction->payment_status === 'paid')
                                                <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                    Lunas
                                                </span>
                                            @elseif ($transaction->payment_status === 'pending')
                                                <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                    Menunggu
                                                </span>
                                            @else
                                                <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">
                                                    {{ ucfirst($transaction->payment_status) }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-gray-500">
                                            <span>
                                                {{ $transaction->user?->name ?? 'Kasir' }}
                                            </span>

                                            <span class="text-gray-300">•</span>

                                            <span>
                                                {{ $transaction->created_at?->format('d M Y, H:i') }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between gap-4 sm:justify-end">
                                        <div class="text-left sm:text-right">
                                            <p class="font-bold text-gray-900">
                                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                            </p>

                                            <p class="mt-1 text-xs text-gray-400">
                                                @switch($transaction->payment_method)
                                                    @case('cash')
                                                        Tunai
                                                        @break

                                                    @case('qris')
                                                        QRIS
                                                        @break

                                                    @case('transfer')
                                                        Transfer
                                                        @break

                                                    @default
                                                        {{ ucfirst($transaction->payment_method) }}
                                                @endswitch
                                            </p>
                                        </div>

                                        <span class="text-gray-400">
                                            →
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="px-5 py-10 text-center sm:px-6">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-xl text-emerald-500">
                            —
                        </div>

                        <h3 class="mt-4 font-semibold text-gray-900">
                            Belum ada transaksi
                        </h3>

                        <p class="mx-auto mt-1 max-w-md text-sm text-gray-500">
                            Transaksi yang baru dibuat akan muncul di bagian ini.
                        </p>

                        <a
                            href="{{ route('transactions.index') }}"
                            class="mt-5 inline-flex items-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow-md"
                        >
                            Buat transaksi
                        </a>
                    </div>
                @endif
            </section>

            {{-- Quick Actions --}}
            <section>
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-gray-900">
                        Pengelolaan Bisnis
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Pilih menu untuk menjalankan aktivitas operasional.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    {{-- Kasir --}}
                    <a
                        href="{{ route('transactions.index') }}"
                        class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md"
                    >
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                            ＋
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <h3 class="font-bold text-gray-900">
                                Kasir
                            </h3>

                            <span class="text-gray-400 transition group-hover:translate-x-1 group-hover:text-emerald-600">
                                →
                            </span>
                        </div>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Buat transaksi penjualan dan proses pembayaran pelanggan.
                        </p>
                    </a>

                    {{-- Riwayat --}}
                    <a
                        href="{{ route('transactions.history') }}"
                        class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md"
                    >
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                            ◷
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <h3 class="font-bold text-gray-900">
                                Riwayat Transaksi
                            </h3>

                            <span class="text-gray-400 transition group-hover:translate-x-1 group-hover:text-emerald-600">
                                →
                            </span>
                        </div>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Cari transaksi sebelumnya dan buka detail struk penjualan.
                        </p>
                    </a>

                    {{-- Produk --}}
                    <a
                        href="{{ route('products.index') }}"
                        class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md"
                    >
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                            ▦
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <h3 class="font-bold text-gray-900">
                                Produk dan Stok
                            </h3>

                            <span class="text-gray-400 transition group-hover:translate-x-1 group-hover:text-emerald-600">
                                →
                            </span>
                        </div>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Tambah produk, ubah informasi, harga, dan persediaan barang.
                        </p>
                    </a>

                    {{-- Kategori --}}
                    <a
                        href="{{ route('categories.index') }}"
                        class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md"
                    >
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                            ▤
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <h3 class="font-bold text-gray-900">
                                Kategori
                            </h3>

                            <span class="text-gray-400 transition group-hover:translate-x-1 group-hover:text-emerald-600">
                                →
                            </span>
                        </div>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Atur kategori agar katalog produk lebih terorganisasi.
                        </p>
                    </a>

                    {{-- Tim Kasir --}}
                    <a
                        href="{{ route('cashiers.index') }}"
                        class="group rounded-2xl border border-gray-100 bg-white p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md"
                    >
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-xl text-emerald-700">
                            ♙
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <h3 class="font-bold text-gray-900">
                                Tim Kasir
                            </h3>

                            <span class="text-gray-400 transition group-hover:translate-x-1 group-hover:text-emerald-600">
                                →
                            </span>
                        </div>

                        <p class="mt-2 text-sm leading-6 text-gray-500">
                            Kelola akun kasir yang membantu operasional bisnis.
                        </p>
                    </a>

                </div>
            </section>

            {{-- Status Operasional --}}
            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 class="font-bold text-gray-900">
                            Status Operasional
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Informasi singkat yang perlu diperhatikan.
                        </p>
                    </div>

                    @if ($lowStockCount > 0)
                        <span class="inline-flex w-fit items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                            {{ $lowStockCount }} produk perlu diperiksa
                        </span>
                    @else
                        <span class="inline-flex w-fit items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            Stok aman
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-6">

                    <div class="rounded-xl border border-emerald-100 bg-emerald-50/40 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Produk
                        </p>

                        <p class="mt-2 font-semibold text-gray-900">
                            {{ number_format($productCount, 0, ',', '.') }} produk terdaftar
                        </p>

                        <p class="mt-1 text-sm text-gray-500">
                            {{ number_format($categoryCount, 0, ',', '.') }} kategori tersedia.
                        </p>
                    </div>

                    <div class="rounded-xl border border-emerald-100 bg-emerald-50/40 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Stok
                        </p>

                        @if ($lowStockCount > 0)
                            <p class="mt-2 font-semibold text-amber-700">
                                {{ number_format($lowStockCount, 0, ',', '.') }} produk stok menipis
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Segera periksa dan lakukan pengisian stok.
                            </p>
                        @else
                            <p class="mt-2 font-semibold text-emerald-700">
                                Tidak ada stok menipis
                            </p>

                            <p class="mt-1 text-sm text-gray-500">
                                Persediaan produk saat ini masih aman.
                            </p>
                        @endif
                    </div>

                </div>
            </section>

            {{-- Informasi Bisnis --}}
            <section class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-5 py-5 sm:px-6">
                    <h2 class="font-bold text-gray-900">
                        Informasi Bisnis
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Identitas bisnis yang sedang kamu kelola.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-6">

                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Nama Bisnis
                        </p>

                        <p class="mt-2 break-words font-semibold text-gray-900">
                            {{ $business?->name ?? 'Belum diatur' }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
                            Jenis Bisnis
                        </p>

                        <p class="mt-2 break-words font-semibold text-gray-900">
                            {{ $business?->business_type ?: 'Belum diatur' }}
                        </p>
                    </div>

                </div>
            </section>

            <p class="pb-2 text-center text-xs text-gray-400">
                Dashboard Owner · KasirApp
            </p>

        </div>
    </div>
</x-app-layout>