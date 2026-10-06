<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Laporan Penjualan
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Ringkasan performa penjualan bisnis berdasarkan periode.
                </p>
            </div>

            <a
                href="{{ route('dashboard') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
            >
                Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    @php
        $totalRevenue = $totalRevenue ?? 0;
        $transactionCount = $transactionCount ?? 0;
        $totalDiscount = $totalDiscount ?? 0;

        $cashRevenue = $cashRevenue ?? 0;
        $qrisRevenue = $qrisRevenue ?? 0;
        $transferRevenue = $transferRevenue ?? 0;

        $dailySales = $dailySales ?? collect();
        $paymentSummary = $paymentSummary ?? collect();
        $topProducts = $topProducts ?? collect();

        $averageTransaction = $transactionCount > 0
            ? $totalRevenue / $transactionCount
            : 0;

        $maxDailyRevenue = $dailySales->max('total') ?: 1;
        $maxDailyTransactions = $dailySales->max('transaction_count') ?: 1;
    @endphp

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Filter Periode --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="mb-4">
                    <h3 class="text-base font-semibold text-gray-900">
                        Periode Laporan
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Pilih tanggal untuk melihat performa penjualan.
                    </p>
                </div>

                <form
                    method="GET"
                    action="{{ route('reports.index') }}"
                    class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-end"
                >
                    <div>
                        <label
                            for="start_date"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Dari tanggal
                        </label>

                        <input
                            id="start_date"
                            name="start_date"
                            type="date"
                            value="{{ $startDate }}"
                            class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label
                            for="end_date"
                            class="mb-1.5 block text-sm font-medium text-gray-700"
                        >
                            Sampai tanggal
                        </label>

                        <input
                            id="end_date"
                            name="end_date"
                            type="date"
                            value="{{ $endDate }}"
                            class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div class="lg:col-span-2">
                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 sm:w-auto"
                        >
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>

            {{-- KPI --}}
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Total Omzet
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Periode terpilih
                    </p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Total Transaksi
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        {{ number_format($transactionCount, 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Transaksi berhasil
                    </p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Rata-rata Transaksi
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        Rp {{ number_format($averageTransaction, 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Nilai rata-rata per transaksi
                    </p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">
                        Total Diskon
                    </p>

                    <p class="mt-2 text-2xl font-bold text-gray-900">
                        Rp {{ number_format($totalDiscount, 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Diskon dari transaksi berhasil
                    </p>
                </div>

            </div>

            {{-- Grafik --}}
            <div class="grid gap-6 lg:grid-cols-2">

                {{-- Grafik Omzet --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-900">
                            Grafik Omzet Harian
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Pergerakan omzet selama periode terpilih.
                        </p>
                    </div>

                    @if ($dailySales->isNotEmpty())
                        <div class="space-y-4">
                            @foreach ($dailySales as $daily)
                                @php
                                    $revenueWidth = min(
                                        100,
                                        max(
                                            4,
                                            ($daily->total / $maxDailyRevenue) * 100
                                        )
                                    );
                                @endphp

                                <div>
                                    <div class="mb-1.5 flex items-center justify-between gap-3">
                                        <span class="text-xs font-medium text-gray-600">
                                            {{ \Carbon\Carbon::parse($daily->date)->format('d/m') }}
                                        </span>

                                        <span class="text-xs font-semibold text-gray-800">
                                            Rp {{ number_format($daily->total, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="h-3 overflow-hidden rounded-full bg-gray-100">
                                        <div
                                            class="h-full rounded-full bg-indigo-500 transition-all duration-500"
                                            style="width: {{ $revenueWidth }}%"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-gray-200 px-4 py-12 text-center">
                            <p class="text-sm font-medium text-gray-700">
                                Belum ada data omzet.
                            </p>

                            <p class="mt-1 text-xs text-gray-400">
                                Penjualan akan tampil setelah transaksi berhasil.
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Grafik Transaksi --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-900">
                            Grafik Jumlah Transaksi
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Jumlah transaksi berhasil setiap hari.
                        </p>
                    </div>

                    @if ($dailySales->isNotEmpty())
                        <div class="space-y-4">
                            @foreach ($dailySales as $daily)
                                @php
                                    $transactionWidth = min(
                                        100,
                                        max(
                                            4,
                                            ($daily->transaction_count / $maxDailyTransactions) * 100
                                        )
                                    );
                                @endphp

                                <div>
                                    <div class="mb-1.5 flex items-center justify-between gap-3">
                                        <span class="text-xs font-medium text-gray-600">
                                            {{ \Carbon\Carbon::parse($daily->date)->format('d/m') }}
                                        </span>

                                        <span class="text-xs font-semibold text-gray-800">
                                            {{ number_format($daily->transaction_count, 0, ',', '.') }}
                                            transaksi
                                        </span>
                                    </div>

                                    <div class="h-3 overflow-hidden rounded-full bg-gray-100">
                                        <div
                                            class="h-full rounded-full bg-emerald-500 transition-all duration-500"
                                            style="width: {{ $transactionWidth }}%"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-gray-200 px-4 py-12 text-center">
                            <p class="text-sm font-medium text-gray-700">
                                Belum ada data transaksi.
                            </p>

                            <p class="mt-1 text-xs text-gray-400">
                                Transaksi berhasil akan tampil di sini.
                            </p>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Pembayaran --}}
            <div class="grid gap-6 lg:grid-cols-3">

                {{-- Kartu Pembayaran --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-900">
                            Pembayaran
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Omzet berdasarkan metode pembayaran.
                        </p>
                    </div>

                    <div class="space-y-4">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-700">
                                    Cash
                                </p>

                                <p class="text-xs text-gray-400">
                                    Tunai
                                </p>
                            </div>

                            <p class="text-sm font-semibold text-gray-900">
                                Rp {{ number_format($cashRevenue, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-700">
                                    QRIS
                                </p>

                                <p class="text-xs text-gray-400">
                                    Pembayaran digital
                                </p>
                            </div>

                            <p class="text-sm font-semibold text-gray-900">
                                Rp {{ number_format($qrisRevenue, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-700">
                                    Transfer
                                </p>

                                <p class="text-xs text-gray-400">
                                    Transfer bank
                                </p>
                            </div>

                            <p class="text-sm font-semibold text-gray-900">
                                Rp {{ number_format($transferRevenue, 0, ',', '.') }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Ringkasan Metode --}}
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm lg:col-span-2">
                    <div class="mb-5">
                        <h3 class="text-base font-semibold text-gray-900">
                            Ringkasan Pembayaran
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Jumlah transaksi dan omzet berdasarkan metode.
                        </p>
                    </div>

                    @if ($paymentSummary->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-b border-gray-100 text-left">
                                        <th class="px-3 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            Metode
                                        </th>

                                        <th class="px-3 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            Transaksi
                                        </th>

                                        <th class="px-3 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            Omzet
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($paymentSummary as $summary)
                                        <tr>
                                            <td class="px-3 py-3">
                                                @if ($summary->payment_method === 'cash')
                                                    <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                        Cash
                                                    </span>
                                                @elseif ($summary->payment_method === 'qris')
                                                    <span class="inline-flex rounded-full bg-violet-100 px-2.5 py-1 text-xs font-semibold text-violet-700">
                                                        QRIS
                                                    </span>
                                                @else
                                                    <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                                        Transfer
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-3 py-3 text-sm text-gray-700">
                                                {{ number_format($summary->transaction_count, 0, ',', '.') }}
                                            </td>

                                            <td class="px-3 py-3 text-right text-sm font-semibold text-gray-900">
                                                Rp {{ number_format($summary->total, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-gray-200 px-4 py-10 text-center">
                            <p class="text-sm font-medium text-gray-700">
                                Belum ada data pembayaran.
                            </p>

                            <p class="mt-1 text-xs text-gray-400">
                                Transaksi yang berhasil akan muncul di sini.
                            </p>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Penjualan Harian --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="mb-5">
                    <h3 class="text-base font-semibold text-gray-900">
                        Penjualan Harian
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Performa omzet dan transaksi setiap hari.
                    </p>
                </div>

                @if ($dailySales->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-b border-gray-100 text-left">
                                    <th class="px-3 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Tanggal
                                    </th>

                                    <th class="px-3 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Transaksi
                                    </th>

                                    <th class="px-3 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Omzet
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @foreach ($dailySales as $daily)
                                    <tr>
                                        <td class="px-3 py-3 text-sm font-medium text-gray-800">
                                            {{ \Carbon\Carbon::parse($daily->date)->translatedFormat('d F Y') }}
                                        </td>

                                        <td class="px-3 py-3 text-sm text-gray-600">
                                            {{ number_format($daily->transaction_count, 0, ',', '.') }}
                                        </td>

                                        <td class="px-3 py-3 text-right text-sm font-semibold text-gray-900">
                                            Rp {{ number_format($daily->total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-gray-200 px-4 py-12 text-center">
                        <p class="text-sm font-medium text-gray-700">
                            Belum ada penjualan pada periode ini.
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Coba pilih periode lain.
                        </p>
                    </div>
                @endif
            </div>

            {{-- Produk Terlaris --}}
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="mb-5">
                    <h3 class="text-base font-semibold text-gray-900">
                        Produk Terlaris
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        10 produk dengan jumlah penjualan terbanyak.
                    </p>
                </div>

                @if ($topProducts->isNotEmpty())
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-b border-gray-100 text-left">
                                    <th class="px-3 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        #
                                    </th>

                                    <th class="px-3 py-3 text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Produk
                                    </th>

                                    <th class="px-3 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Terjual
                                    </th>

                                    <th class="px-3 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                        Penjualan
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @foreach ($topProducts as $index => $product)
                                    <tr>
                                        <td class="px-3 py-3 text-sm font-semibold text-gray-400">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="px-3 py-3 text-sm font-medium text-gray-800">
                                            {{ $product->name }}
                                        </td>

                                        <td class="px-3 py-3 text-right text-sm text-gray-700">
                                            {{ number_format($product->total_quantity, 0, ',', '.') }}
                                        </td>

                                        <td class="px-3 py-3 text-right text-sm font-semibold text-gray-900">
                                            Rp {{ number_format($product->total_sales, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-gray-200 px-4 py-12 text-center">
                        <p class="text-sm font-medium text-gray-700">
                            Belum ada data produk terjual.
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Produk akan muncul setelah transaksi berhasil.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>