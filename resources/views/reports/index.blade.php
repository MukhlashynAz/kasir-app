<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-bold tracking-tight text-gray-800">
                    Laporan Penjualan
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Ringkasan performa penjualan bisnis berdasarkan periode.
                </p>
            </div>

            <a
                href="{{ route('dashboard') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:border-emerald-200 hover:bg-emerald-50 hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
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
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"
                    />
                </svg>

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

        /*
        |--------------------------------------------------------------------------
        | Tentukan preset berdasarkan tanggal aktif
        |--------------------------------------------------------------------------
        */

        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $weekStart = now()->startOfWeek()->toDateString();
        $weekEnd = now()->endOfWeek()->toDateString();

        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->toDateString();

        $lastMonthStart = now()->subMonth()->startOfMonth()->toDateString();
        $lastMonthEnd = now()->subMonth()->endOfMonth()->toDateString();

        $selectedPeriod = 'custom';

        if ($startDate === $today && $endDate === $today) {
            $selectedPeriod = 'today';
        } elseif ($startDate === $yesterday && $endDate === $yesterday) {
            $selectedPeriod = 'yesterday';
        } elseif ($startDate === $weekStart && $endDate === $weekEnd) {
            $selectedPeriod = 'this_week';
        } elseif ($startDate === $monthStart && $endDate === $monthEnd) {
            $selectedPeriod = 'this_month';
        } elseif ($startDate === $lastMonthStart && $endDate === $lastMonthEnd) {
            $selectedPeriod = 'last_month';
        }
    @endphp

    <div class="relative min-h-screen overflow-hidden bg-gray-50 py-8 sm:py-10">

        {{-- Emerald Glow --}}
        <div class="pointer-events-none absolute -left-32 -top-24 h-72 w-72 rounded-full bg-emerald-100/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 top-40 h-72 w-72 rounded-full bg-green-100/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Filter Periode --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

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
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                />
                            </svg>
                        </div>

                        <div>
                            <h3 class="text-base font-bold text-gray-900">
                                Periode Laporan
                            </h3>

                            <p class="mt-0.5 text-sm text-gray-500">
                                Pilih periode untuk melihat atau mengunduh laporan penjualan.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="p-6 sm:p-8">

                    <form
                        method="GET"
                        action="{{ route('reports.index') }}"
                        class="space-y-5"
                        id="report-filter-form"
                    >

                        {{-- Preset Periode --}}
                        <div>

                            <label
                                for="period"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Pilih Periode
                            </label>

                            <select
                                id="period"
                                name="period"
                                class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 sm:max-w-md"
                            >
                                <option value="today" @selected($selectedPeriod === 'today')>
                                    Hari Ini
                                </option>

                                <option value="yesterday" @selected($selectedPeriod === 'yesterday')>
                                    Kemarin
                                </option>

                                <option value="this_week" @selected($selectedPeriod === 'this_week')>
                                    Minggu Ini
                                </option>

                                <option value="this_month" @selected($selectedPeriod === 'this_month')>
                                    Bulan Ini
                                </option>

                                <option value="last_month" @selected($selectedPeriod === 'last_month')>
                                    Bulan Lalu
                                </option>

                                <option value="custom" @selected($selectedPeriod === 'custom')>
                                    Custom
                                </option>
                            </select>

                        </div>

                        {{-- Custom Date --}}
                        <div
                            id="custom-date-wrapper"
                            class="{{ $selectedPeriod === 'custom' ? '' : 'hidden' }}"
                        >

                            <div class="grid gap-5 sm:grid-cols-2">

                                <div>
                                    <label
                                        for="start_date"
                                        class="mb-2 block text-sm font-semibold text-gray-700"
                                    >
                                        Dari tanggal
                                    </label>

                                    <input
                                        id="start_date"
                                        name="start_date"
                                        type="date"
                                        value="{{ $startDate }}"
                                        class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >
                                </div>

                                <div>
                                    <label
                                        for="end_date"
                                        class="mb-2 block text-sm font-semibold text-gray-700"
                                    >
                                        Sampai tanggal
                                    </label>

                                    <input
                                        id="end_date"
                                        name="end_date"
                                        type="date"
                                        value="{{ $endDate }}"
                                        class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                    >
                                </div>

                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-col gap-3 pt-1 sm:flex-row">

                            {{-- Terapkan Filter --}}
                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 sm:w-auto"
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
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 12.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-8.586L3.293 6.707A1 1 0 013 6V4z"
                                    />
                                </svg>

                                Terapkan Filter
                            </button>

                            {{-- Download Excel --}}
                            <a
                                href="{{ route('reports.export', [
                                    'start_date' => $startDate,
                                    'end_date' => $endDate,
                                ]) }}"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-white px-5 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:bg-emerald-50 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 sm:w-auto"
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
                                        d="M12 3v12m0 0l4-4m-4 4l-4-4M5 21h14a2 2 0 002-2v-3M5 21a2 2 0 01-2-2v-3"
                                    />
                                </svg>

                                Download Excel
                            </a>

                        </div>

                    </form>

                </div>

            </div>

            {{-- KPI --}}
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- Total Omzet --}}
                <div class="rounded-2xl border border-emerald-100 bg-emerald-600 p-5 shadow-sm">
                    <div class="flex items-start justify-between">

                        <div>
                            <p class="text-sm font-medium text-emerald-100">
                                Total Omzet
                            </p>

                            <p class="mt-2 text-2xl font-bold text-white">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </p>

                            <p class="mt-1 text-xs text-emerald-100">
                                Periode terpilih
                            </p>
                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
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
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </div>

                    </div>
                </div>

                {{-- Total Transaksi --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">

                        <div>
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

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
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
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l5 5v11a2 2 0 01-2 2z"
                                />
                            </svg>
                        </div>

                    </div>
                </div>

                {{-- Average Transaction --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">

                        <div>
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

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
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
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </div>

                    </div>
                </div>

                {{-- Total Discount --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between">

                        <div>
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

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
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
                                    d="M9 14l6-6m-5.5-3h.01M14.5 17h.01M19 5H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2V7a2 2 0 00-2-2z"
                                />
                            </svg>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Grafik --}}
            <div class="grid gap-6 lg:grid-cols-2">

                {{-- Grafik Omzet --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                    <div class="mb-5">
                        <h3 class="text-base font-bold text-gray-900">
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
                                            class="h-full rounded-full bg-emerald-500 transition-all duration-500"
                                            style="width: {{ $revenueWidth }}%"
                                        ></div>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-12 text-center">
                            <p class="text-sm font-semibold text-gray-700">
                                Belum ada data omzet.
                            </p>

                            <p class="mt-1 text-xs text-gray-400">
                                Penjualan akan tampil setelah transaksi berhasil.
                            </p>
                        </div>

                    @endif

                </div>

                {{-- Grafik Transaksi --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                    <div class="mb-5">
                        <h3 class="text-base font-bold text-gray-900">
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
                                            class="h-full rounded-full bg-emerald-600 transition-all duration-500"
                                            style="width: {{ $transactionWidth }}%"
                                        ></div>
                                    </div>

                                </div>

                            @endforeach

                        </div>

                    @else

                        <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-12 text-center">
                            <p class="text-sm font-semibold text-gray-700">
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
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                    <div class="mb-5">
                        <h3 class="text-base font-bold text-gray-900">
                            Pembayaran
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Omzet berdasarkan metode pembayaran.
                        </p>
                    </div>

                    <div class="space-y-4">

                        <div class="flex items-center justify-between rounded-xl bg-emerald-50 px-4 py-3">
                            <div>
                                <p class="text-sm font-semibold text-gray-700">
                                    Cash
                                </p>

                                <p class="text-xs text-gray-400">
                                    Tunai
                                </p>
                            </div>

                            <p class="text-sm font-bold text-emerald-700">
                                Rp {{ number_format($cashRevenue, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between rounded-xl bg-violet-50 px-4 py-3">
                            <div>
                                <p class="text-sm font-semibold text-gray-700">
                                    QRIS
                                </p>

                                <p class="text-xs text-gray-400">
                                    Pembayaran digital
                                </p>
                            </div>

                            <p class="text-sm font-bold text-violet-700">
                                Rp {{ number_format($qrisRevenue, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between rounded-xl bg-blue-50 px-4 py-3">
                            <div>
                                <p class="text-sm font-semibold text-gray-700">
                                    Transfer
                                </p>

                                <p class="text-xs text-gray-400">
                                    Transfer bank
                                </p>
                            </div>

                            <p class="text-sm font-bold text-blue-700">
                                Rp {{ number_format($transferRevenue, 0, ',', '.') }}
                            </p>
                        </div>

                    </div>

                </div>

                {{-- Ringkasan Metode --}}
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm lg:col-span-2">

                    <div class="mb-5">
                        <h3 class="text-base font-bold text-gray-900">
                            Ringkasan Pembayaran
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Jumlah transaksi dan omzet berdasarkan metode.
                        </p>
                    </div>

                    @if ($paymentSummary->isNotEmpty())

                        <div class="overflow-hidden rounded-xl border border-gray-100">
                            <div class="overflow-x-auto">

                                <table class="min-w-full divide-y divide-gray-100">

                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                                Metode
                                            </th>

                                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                                Transaksi
                                            </th>

                                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                                Omzet
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody class="divide-y divide-gray-100 bg-white">

                                        @foreach ($paymentSummary as $summary)

                                            <tr class="transition hover:bg-gray-50">

                                                <td class="px-4 py-3">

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

                                                <td class="px-4 py-3 text-sm text-gray-700">
                                                    {{ number_format($summary->transaction_count, 0, ',', '.') }}
                                                </td>

                                                <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">
                                                    Rp {{ number_format($summary->total, 0, ',', '.') }}
                                                </td>

                                            </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>
                        </div>

                    @else

                        <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-10 text-center">
                            <p class="text-sm font-semibold text-gray-700">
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
            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                <div class="mb-5">
                    <h3 class="text-base font-bold text-gray-900">
                        Penjualan Harian
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Performa omzet dan transaksi setiap hari.
                    </p>
                </div>

                @if ($dailySales->isNotEmpty())

                    <div class="overflow-hidden rounded-xl border border-gray-100">
                        <div class="overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-100">

                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            Tanggal
                                        </th>

                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            Transaksi
                                        </th>

                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            Omzet
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100 bg-white">

                                    @foreach ($dailySales as $daily)

                                        <tr class="transition hover:bg-emerald-50/30">

                                            <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                                {{ \Carbon\Carbon::parse($daily->date)->translatedFormat('d F Y') }}
                                            </td>

                                            <td class="px-4 py-3 text-sm text-gray-600">
                                                {{ number_format($daily->transaction_count, 0, ',', '.') }}
                                            </td>

                                            <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900">
                                                Rp {{ number_format($daily->total, 0, ',', '.') }}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>
                    </div>

                @else

                    <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-12 text-center">
                        <p class="text-sm font-semibold text-gray-700">
                            Belum ada penjualan pada periode ini.
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Coba pilih periode lain.
                        </p>
                    </div>

                @endif

            </div>

            {{-- Produk Terlaris --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">

                <div class="mb-5">
                    <h3 class="text-base font-bold text-gray-900">
                        Produk Terlaris
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        10 produk dengan jumlah penjualan terbanyak.
                    </p>
                </div>

                @if ($topProducts->isNotEmpty())

                    <div class="overflow-hidden rounded-xl border border-gray-100">
                        <div class="overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-100">

                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            #
                                        </th>

                                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            Produk
                                        </th>

                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            Terjual
                                        </th>

                                        <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                            Penjualan
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-100 bg-white">

                                    @foreach ($topProducts as $index => $product)

                                        <tr class="transition hover:bg-emerald-50/30">

                                            <td class="px-4 py-3 text-sm font-bold text-gray-400">
                                                {{ $index + 1 }}
                                            </td>

                                            <td class="px-4 py-3 text-sm font-semibold text-gray-800">
                                                {{ $product->name }}
                                            </td>

                                            <td class="px-4 py-3 text-right text-sm text-gray-700">
                                                {{ number_format($product->total_quantity, 0, ',', '.') }}
                                            </td>

                                            <td class="px-4 py-3 text-right text-sm font-bold text-gray-900">
                                                Rp {{ number_format($product->total_sales, 0, ',', '.') }}
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>
                    </div>

                @else

                    <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-12 text-center">
                        <p class="text-sm font-semibold text-gray-700">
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

    {{-- Period Selector --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const period = document.getElementById('period');
            const customWrapper = document.getElementById('custom-date-wrapper');

            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');

            function formatDate(date) {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');

                return `${year}-${month}-${day}`;
            }

            function updateCustomVisibility() {

                if (period.value === 'custom') {
                    customWrapper.classList.remove('hidden');
                } else {
                    customWrapper.classList.add('hidden');
                }

            }

            period.addEventListener('change', function () {

                const selected = this.value;
                const today = new Date();

                if (selected === 'today') {

                    const date = formatDate(today);

                    startDate.value = date;
                    endDate.value = date;

                } else if (selected === 'yesterday') {

                    const date = new Date(today);
                    date.setDate(date.getDate() - 1);

                    const formatted = formatDate(date);

                    startDate.value = formatted;
                    endDate.value = formatted;

                } else if (selected === 'this_week') {

                    const date = new Date(today);
                    const day = date.getDay();

                    const mondayOffset = day === 0 ? -6 : 1 - day;

                    const monday = new Date(date);
                    monday.setDate(date.getDate() + mondayOffset);

                    const sunday = new Date(monday);
                    sunday.setDate(monday.getDate() + 6);

                    startDate.value = formatDate(monday);
                    endDate.value = formatDate(sunday);

                } else if (selected === 'this_month') {

                    const firstDay = new Date(
                        today.getFullYear(),
                        today.getMonth(),
                        1
                    );

                    startDate.value = formatDate(firstDay);
                    endDate.value = formatDate(today);

                } else if (selected === 'last_month') {

                    const firstDay = new Date(
                        today.getFullYear(),
                        today.getMonth() - 1,
                        1
                    );

                    const lastDay = new Date(
                        today.getFullYear(),
                        today.getMonth(),
                        0
                    );

                    startDate.value = formatDate(firstDay);
                    endDate.value = formatDate(lastDay);

                }

                updateCustomVisibility();

            });

            updateCustomVisibility();

        });
    </script>

</x-app-layout>