<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-xl font-bold tracking-tight text-gray-800">
                    Riwayat Transaksi
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Kelola dan lihat seluruh transaksi bisnis.
                </p>
            </div>

            <a
                href="{{ route('transactions.index') }}"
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

                Transaksi Baru
            </a>

        </div>
    </x-slot>

    <div class="relative min-h-screen overflow-hidden bg-gray-50 py-8 sm:py-10">

        {{-- Emerald Glow --}}
        <div class="pointer-events-none absolute -left-32 -top-24 h-72 w-72 rounded-full bg-emerald-100/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 top-40 h-72 w-72 rounded-full bg-green-100/40 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

                {{-- Header --}}
                <div class="border-b border-gray-100 bg-gradient-to-r from-emerald-50/80 to-white px-6 py-5 sm:px-8">

                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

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
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l5 5v11a2 2 0 01-2 2z"
                                    />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-base font-bold text-gray-900">
                                    Daftar Transaksi
                                </h3>

                                <p class="mt-0.5 text-sm text-gray-500">
                                    Total {{ $transactions->total() }} transaksi
                                </p>
                            </div>

                        </div>

                        <p class="text-sm text-gray-500">
                            Gunakan pencarian atau filter untuk menemukan transaksi.
                        </p>

                    </div>

                </div>

                {{-- Filter --}}
                <div class="border-b border-gray-100 bg-gray-50/70 px-6 py-6 sm:px-8">

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                        <div>
                            <label
                                for="transactionSearch"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Cari transaksi
                            </label>

                            <div class="relative">

                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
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
                                            d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"
                                        />
                                    </svg>
                                </div>

                                <input
                                    id="transactionSearch"
                                    type="text"
                                    placeholder="Invoice atau nama kasir..."
                                    class="block w-full rounded-xl border border-gray-200 bg-white py-2.5 pl-11 pr-4 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                                    autocomplete="off"
                                >

                            </div>
                        </div>

                        <div>
                            <label
                                for="paymentFilter"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Metode pembayaran
                            </label>

                            <select
                                id="paymentFilter"
                                class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                            >
                                <option value="">Semua metode</option>
                                <option value="cash">Tunai</option>
                                <option value="qris">QRIS</option>
                                <option value="transfer">Transfer</option>
                            </select>
                        </div>

                        <div>
                            <label
                                for="statusFilter"
                                class="mb-2 block text-sm font-semibold text-gray-700"
                            >
                                Status pembayaran
                            </label>

                            <select
                                id="statusFilter"
                                class="block w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none"
                            >
                                <option value="">Semua status</option>
                                <option value="paid">Lunas</option>
                                <option value="pending">Menunggu Pembayaran</option>
                            </select>
                        </div>

                    </div>

                    <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

                        <p
                            id="filterResult"
                            class="text-sm text-gray-500"
                        >
                            Menampilkan transaksi pada halaman ini.
                        </p>

                        <button
                            type="button"
                            id="resetFilters"
                            class="text-left text-sm font-semibold text-emerald-600 transition hover:text-emerald-700 sm:text-right"
                        >
                            Reset Filter
                        </button>

                    </div>

                </div>

                @if($transactions->count() > 0)

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-100">

                            <thead class="bg-gray-50">

                                <tr>

                                    <th class="whitespace-nowrap px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Invoice
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3.5 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Kasir
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Item
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3.5 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Pembayaran
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Total
                                    </th>

                                    <th class="whitespace-nowrap px-6 py-3.5 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                        Tanggal
                                    </th>

                                </tr>

                            </thead>

                            <tbody
                                id="transactionTableBody"
                                class="divide-y divide-gray-100 bg-white"
                            >

                                @foreach($transactions as $transaction)

                                    <tr
                                        class="transaction-row transition hover:bg-emerald-50/30"
                                        data-search="{{ strtolower($transaction->invoice_number . ' ' . ($transaction->user->name ?? '')) }}"
                                        data-payment="{{ $transaction->payment_method }}"
                                        data-status="{{ $transaction->payment_status }}"
                                    >

                                        {{-- Invoice --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <a
                                                href="{{ route('transactions.show', $transaction->id) }}"
                                                class="font-semibold text-emerald-600 transition hover:text-emerald-700 hover:underline"
                                            >
                                                {{ $transaction->invoice_number }}
                                            </a>

                                            @if($transaction->discount > 0)
                                                <p class="mt-1 text-xs text-gray-500">
                                                    Diskon:
                                                    Rp {{ number_format($transaction->discount, 0, ',', '.') }}
                                                </p>
                                            @endif

                                        </td>

                                        {{-- Kasir --}}
                                        <td class="whitespace-nowrap px-6 py-4">

                                            <p class="text-sm font-semibold text-gray-900">
                                                {{ $transaction->user->name ?? '-' }}
                                            </p>

                                            @if($transaction->user?->email)
                                                <p class="text-xs text-gray-500">
                                                    {{ $transaction->user->email }}
                                                </p>
                                            @endif

                                        </td>

                                        {{-- Item --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-center">

                                            <span class="inline-flex min-w-8 items-center justify-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">
                                                {{ $transaction->items_count }}
                                            </span>

                                        </td>

                                        {{-- Pembayaran --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-center">

                                            @if($transaction->payment_method === 'cash')

                                                <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                                    Tunai
                                                </span>

                                            @elseif($transaction->payment_method === 'qris')

                                                <span class="inline-flex rounded-full bg-violet-100 px-3 py-1 text-xs font-semibold text-violet-700">
                                                    QRIS
                                                </span>

                                            @elseif($transaction->payment_method === 'transfer')

                                                <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                                    Transfer
                                                </span>

                                            @else

                                                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                                    {{ ucfirst($transaction->payment_method) }}
                                                </span>

                                            @endif

                                            <p class="mt-1 text-xs text-gray-500">

                                                @if($transaction->payment_status === 'paid')
                                                    Lunas
                                                @elseif($transaction->payment_status === 'pending')
                                                    Menunggu Pembayaran
                                                @else
                                                    {{ ucfirst($transaction->payment_status) }}
                                                @endif

                                            </p>

                                        </td>

                                        {{-- Total --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-right">

                                            <span class="font-bold text-gray-900">
                                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                            </span>

                                        </td>

                                        {{-- Tanggal --}}
                                        <td class="whitespace-nowrap px-6 py-4 text-right">

                                            <p class="text-sm font-medium text-gray-900">
                                                {{ $transaction->created_at->format('d M Y') }}
                                            </p>

                                            <p class="text-xs text-gray-500">
                                                {{ $transaction->created_at->format('H:i') }}
                                            </p>

                                        </td>

                                    </tr>

                                @endforeach

                                {{-- No Filter Result --}}
                                <tr id="noFilterResult" class="hidden">

                                    <td
                                        colspan="6"
                                        class="px-6 py-14 text-center"
                                    >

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
                                                    stroke-width="2"
                                                    d="M21 21l-4.35-4.35m2.35-5.65a8 8 0 11-16 0 8 8 0 0116 0z"
                                                />
                                            </svg>
                                        </div>

                                        <p class="mt-4 font-semibold text-gray-900">
                                            Transaksi tidak ditemukan
                                        </p>

                                        <p class="mt-1 text-sm text-gray-500">
                                            Coba ubah kata pencarian atau filter.
                                        </p>

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>

                    {{-- Pagination --}}
                    <div class="border-t border-gray-100 px-6 py-5">
                        {{ $transactions->links() }}
                    </div>

                @else

                    {{-- Empty State --}}
                    <div class="px-6 py-14 text-center sm:px-8">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">

                            <svg
                                class="h-8 w-8"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M9 14h6m-6-4h6m2-7H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V5a2 2 0 00-2-2z"
                                />
                            </svg>

                        </div>

                        <h3 class="mt-5 text-lg font-bold text-gray-900">
                            Belum ada transaksi
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Transaksi yang dibuat akan muncul di halaman ini.
                        </p>

                        <a
                            href="{{ route('transactions.index') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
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

                            Buat Transaksi
                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('transactionSearch');
            const paymentFilter = document.getElementById('paymentFilter');
            const statusFilter = document.getElementById('statusFilter');
            const resetButton = document.getElementById('resetFilters');
            const resultText = document.getElementById('filterResult');
            const noResult = document.getElementById('noFilterResult');

            if (!searchInput || !paymentFilter || !statusFilter) {
                return;
            }

            const rows = Array.from(
                document.querySelectorAll('.transaction-row')
            );

            function applyFilters() {
                const search = searchInput.value
                    .trim()
                    .toLowerCase();

                const payment = paymentFilter.value;
                const status = statusFilter.value;

                let visibleCount = 0;

                rows.forEach(function (row) {
                    const rowSearch = row.dataset.search || '';
                    const rowPayment = row.dataset.payment || '';
                    const rowStatus = row.dataset.status || '';

                    const matchesSearch =
                        !search || rowSearch.includes(search);

                    const matchesPayment =
                        !payment || rowPayment === payment;

                    const matchesStatus =
                        !status || rowStatus === status;

                    const visible =
                        matchesSearch &&
                        matchesPayment &&
                        matchesStatus;

                    row.classList.toggle('hidden', !visible);

                    if (visible) {
                        visibleCount++;
                    }
                });

                if (noResult) {
                    noResult.classList.toggle(
                        'hidden',
                        visibleCount !== 0
                    );
                }

                if (resultText) {
                    resultText.textContent =
                        `Menampilkan ${visibleCount} transaksi pada halaman ini.`;
                }
            }

            searchInput.addEventListener(
                'input',
                applyFilters
            );

            paymentFilter.addEventListener(
                'change',
                applyFilters
            );

            statusFilter.addEventListener(
                'change',
                applyFilters
            );

            resetButton?.addEventListener(
                'click',
                function () {
                    searchInput.value = '';
                    paymentFilter.value = '';
                    statusFilter.value = '';

                    applyFilters();
                }
            );

            applyFilters();
        });
    </script>

</x-app-layout>