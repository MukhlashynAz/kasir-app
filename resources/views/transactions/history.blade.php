<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Riwayat Transaksi
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Kelola dan lihat seluruh transaksi bisnis
                </p>
            </div>

            <a
                href="{{ route('transactions.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700"
            >
                + Transaksi Baru
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl overflow-hidden">

                {{-- Header --}}
                <div class="p-6 border-b border-gray-200">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                Daftar Transaksi
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Total {{ $transactions->total() }} transaksi
                            </p>
                        </div>

                        <div class="text-sm text-gray-500">
                            Gunakan pencarian atau filter untuk menemukan transaksi.
                        </div>

                    </div>
                </div>

                {{-- Filter --}}
                <div class="p-6 bg-gray-50 border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div>
                            <label
                                for="transactionSearch"
                                class="block text-sm font-medium text-gray-700 mb-1"
                            >
                                Cari transaksi
                            </label>

                            <input
                                id="transactionSearch"
                                type="text"
                                placeholder="Invoice atau nama kasir..."
                                class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                                autocomplete="off"
                            >
                        </div>

                        <div>
                            <label
                                for="paymentFilter"
                                class="block text-sm font-medium text-gray-700 mb-1"
                            >
                                Metode pembayaran
                            </label>

                            <select
                                id="paymentFilter"
                                class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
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
                                class="block text-sm font-medium text-gray-700 mb-1"
                            >
                                Status pembayaran
                            </label>

                            <select
                                id="statusFilter"
                                class="w-full rounded-lg border-gray-300 focus:border-gray-500 focus:ring-gray-500"
                            >
                                <option value="">Semua status</option>
                                <option value="paid">Lunas</option>
                                <option value="pending">Menunggu Pembayaran</option>
                            </select>
                        </div>

                    </div>

                    <div class="flex items-center justify-between mt-4">
                        <p
                            id="filterResult"
                            class="text-sm text-gray-500"
                        >
                            Menampilkan transaksi pada halaman ini.
                        </p>

                        <button
                            type="button"
                            id="resetFilters"
                            class="text-sm font-semibold text-gray-700 hover:text-gray-900"
                        >
                            Reset Filter
                        </button>
                    </div>
                </div>

                @if($transactions->count() > 0)

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Invoice
                                    </th>

                                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Kasir
                                    </th>

                                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Item
                                    </th>

                                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Pembayaran
                                    </th>

                                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Total
                                    </th>

                                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                        Tanggal
                                    </th>
                                </tr>
                            </thead>

                            <tbody
                                id="transactionTableBody"
                                class="bg-white divide-y divide-gray-200"
                            >
                                @foreach($transactions as $transaction)
                                    <tr
                                        class="transaction-row hover:bg-gray-50"
                                        data-search="{{ strtolower($transaction->invoice_number . ' ' . ($transaction->user->name ?? '')) }}"
                                        data-payment="{{ $transaction->payment_method }}"
                                        data-status="{{ $transaction->payment_status }}"
                                    >
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <a
                                                href="{{ route('transactions.show', $transaction->id) }}"
                                                class="font-semibold text-blue-600 hover:text-blue-800 hover:underline"
                                            >
                                                {{ $transaction->invoice_number }}
                                            </a>

                                            @if($transaction->discount > 0)
                                                <p class="text-xs text-gray-500 mt-1">
                                                    Diskon:
                                                    Rp {{ number_format($transaction->discount, 0, ',', '.') }}
                                                </p>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <p class="text-sm font-medium text-gray-900">
                                                {{ $transaction->user->name ?? '-' }}
                                            </p>

                                            @if($transaction->user?->email)
                                                <p class="text-xs text-gray-500">
                                                    {{ $transaction->user->email }}
                                                </p>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-center whitespace-nowrap text-sm text-gray-700">
                                            {{ $transaction->items_count }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-center">

                                            @if($transaction->payment_method === 'cash')
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                    Tunai
                                                </span>
                                            @elseif($transaction->payment_method === 'qris')
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                                    QRIS
                                                </span>
                                            @elseif($transaction->payment_method === 'transfer')
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                                    Transfer
                                                </span>
                                            @else
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                                                    {{ ucfirst($transaction->payment_method) }}
                                                </span>
                                            @endif

                                            <p class="text-xs text-gray-500 mt-1">
                                                @if($transaction->payment_status === 'paid')
                                                    Lunas
                                                @elseif($transaction->payment_status === 'pending')
                                                    Menunggu Pembayaran
                                                @else
                                                    {{ ucfirst($transaction->payment_status) }}
                                                @endif
                                            </p>

                                        </td>

                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <span class="font-semibold text-gray-900">
                                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-right whitespace-nowrap">
                                            <p class="text-sm text-gray-900">
                                                {{ $transaction->created_at->format('d M Y') }}
                                            </p>

                                            <p class="text-xs text-gray-500">
                                                {{ $transaction->created_at->format('H:i') }}
                                            </p>
                                        </td>

                                    </tr>
                                @endforeach

                                <tr id="noFilterResult" class="hidden">
                                    <td
                                        colspan="6"
                                        class="px-6 py-12 text-center"
                                    >
                                        <div class="text-gray-400 text-4xl mb-3">
                                            🔎
                                        </div>

                                        <p class="font-semibold text-gray-900">
                                            Transaksi tidak ditemukan
                                        </p>

                                        <p class="text-sm text-gray-500 mt-1">
                                            Coba ubah kata pencarian atau filter.
                                        </p>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <div class="p-6 border-t border-gray-200">
                        {{ $transactions->links() }}
                    </div>

                @else

                    <div class="p-12 text-center">
                        <div class="text-gray-400 text-5xl mb-4">
                            🧾
                        </div>

                        <h3 class="text-lg font-semibold text-gray-900">
                            Belum ada transaksi
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Transaksi yang dibuat akan muncul di halaman ini.
                        </p>

                        <a
                            href="{{ route('transactions.index') }}"
                            class="inline-flex items-center mt-5 px-4 py-2 bg-gray-900 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700"
                        >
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