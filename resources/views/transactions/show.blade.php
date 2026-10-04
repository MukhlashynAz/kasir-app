<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Detail Transaksi
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $transaction->invoice_number }}
                </p>
            </div>

            <div class="flex items-center gap-2 print:hidden">
                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex items-center px-4 py-2 bg-gray-900 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700"
                >
                    Cetak Struk
                </button>

                <a
                    href="{{ route('transactions.history') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-200"
                >
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 print:py-0">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 print:max-w-none print:px-0">

            {{-- Area struk --}}
            <div
                id="receipt"
                class="bg-white shadow-sm rounded-xl overflow-hidden print:shadow-none print:rounded-none"
            >

                {{-- Header struk --}}
                <div class="p-6 border-b border-gray-200 print:p-4">
                    <div class="text-center">
                        <h1 class="text-2xl font-bold text-gray-900">
                            {{ $transaction->business->name ?? 'Kasir App' }}
                        </h1>

                        <p class="text-sm text-gray-500 mt-1">
                            Struk Transaksi
                        </p>

                        <p class="text-sm font-semibold text-gray-900 mt-3">
                            {{ $transaction->invoice_number }}
                        </p>

                        <p class="text-xs text-gray-500 mt-1">
                            {{ $transaction->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>

                {{-- Informasi transaksi --}}
                <div class="p-6 border-b border-gray-200 print:p-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div>
                            <p class="text-xs text-gray-500">
                                Kasir
                            </p>

                            <p class="text-sm font-semibold text-gray-900 mt-1">
                                {{ $transaction->user->name ?? '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">
                                Pembayaran
                            </p>

                            <p class="text-sm font-semibold text-gray-900 mt-1">
                                @if($transaction->payment_method === 'cash')
                                    Tunai
                                @elseif($transaction->payment_method === 'qris')
                                    QRIS
                                @elseif($transaction->payment_method === 'transfer')
                                    Transfer
                                @else
                                    {{ ucfirst($transaction->payment_method) }}
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">
                                Status
                            </p>

                            <p class="text-sm font-semibold text-gray-900 mt-1">
                                @if($transaction->payment_status === 'paid')
                                    Lunas
                                @elseif($transaction->payment_status === 'pending')
                                    Menunggu Pembayaran
                                @else
                                    {{ ucfirst($transaction->payment_status) }}
                                @endif
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Item --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase print:px-4">
                                    Produk
                                </th>

                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase print:px-4">
                                    Qty
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase print:px-4">
                                    Harga
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase print:px-4">
                                    Subtotal
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($transaction->items as $item)
                                <tr class="border-b border-gray-100">
                                    <td class="px-6 py-4 print:px-4 print:py-2">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $item->product_name }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-center text-sm text-gray-700 print:px-4 print:py-2">
                                        {{ $item->quantity }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm text-gray-700 print:px-4 print:py-2">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-medium text-gray-900 print:px-4 print:py-2">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="4"
                                        class="px-6 py-8 text-center text-gray-500"
                                    >
                                        Tidak ada item transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Ringkasan --}}
                <div class="p-6 print:p-4">
                    <div class="max-w-md ml-auto space-y-3">

                        <div class="flex justify-between text-sm text-gray-600">
                            <span>
                                Subtotal
                            </span>

                            <span>
                                Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex justify-between text-sm text-gray-600">
                            <span>
                                Diskon
                            </span>

                            <span>
                                Rp {{ number_format($transaction->discount, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="border-t border-gray-300 pt-3 flex justify-between">
                            <span class="text-lg font-semibold text-gray-900">
                                Total
                            </span>

                            <span class="text-lg font-bold text-gray-900">
                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                            </span>
                        </div>

                        @if($transaction->payment_method === 'cash')
                            <div class="pt-3 border-t border-gray-100 space-y-2">

                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>
                                        Dibayar
                                    </span>

                                    <span>
                                        Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex justify-between text-sm font-semibold text-gray-900">
                                    <span>
                                        Kembalian
                                    </span>

                                    <span>
                                        Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}
                                    </span>
                                </div>

                            </div>
                        @endif

                    </div>
                </div>

                {{-- Payment reference --}}
                @if($transaction->payment_reference)
                    <div class="px-6 pb-6 print:px-4 print:pb-4">
                        <div class="border-t border-gray-200 pt-4">
                            <p class="text-xs text-gray-500">
                                Referensi Pembayaran
                            </p>

                            <p class="text-sm font-semibold text-gray-900 mt-1">
                                {{ $transaction->payment_reference }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Catatan --}}
                @if($transaction->notes)
                    <div class="px-6 pb-6 print:px-4 print:pb-4">
                        <div class="border-t border-gray-200 pt-4">
                            <p class="text-xs text-gray-500">
                                Catatan
                            </p>

                            <p class="text-sm text-gray-700 mt-1">
                                {{ $transaction->notes }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Footer --}}
                <div class="px-6 py-5 bg-gray-50 text-center print:px-4 print:py-3">
                    <p class="text-sm font-medium text-gray-700">
                        Terima kasih atas kunjungan Anda
                    </p>

                    <p class="text-xs text-gray-500 mt-1">
                        Struk ini dibuat oleh sistem Kasir App
                    </p>
                </div>

            </div>

        </div>
    </div>

    <style>
        @media print {
            @page {
                margin: 10mm;
            }

            body {
                background: white !important;
            }

            nav,
            header {
                display: none !important;
            }

            #receipt {
                width: 100% !important;
                max-width: none !important;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
        }
    </style>
</x-app-layout>