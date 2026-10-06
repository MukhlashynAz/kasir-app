<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-gray-900">
                    Detail Transaksi
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    {{ $transaction->invoice_number }}
                </p>
            </div>

            <div class="flex items-center gap-2 print:hidden">
                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 hover:shadow focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v6H6z"
                        />
                    </svg>

                    Cetak Struk
                </button>

                <a
                    href="{{ route('transactions.history') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:border-gray-300 hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                >
                    Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="relative min-h-screen overflow-hidden bg-gray-50 py-8 print:bg-white print:py-0">
        
        {{-- Emerald Glow --}}
        <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-emerald-200/30 blur-3xl print:hidden"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-green-100/40 blur-3xl print:hidden"></div>

        <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 print:max-w-none print:px-0">

            {{-- Area struk --}}
            <div
                id="receipt"
                class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm print:rounded-none print:border-0 print:shadow-none"
            >

                {{-- Header struk --}}
                <div class="border-b border-gray-100 bg-gradient-to-r from-emerald-50/80 via-white to-white p-6 print:bg-white print:p-4">
                    <div class="text-center">

                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-600 text-xl font-bold text-white shadow-sm print:hidden">
                            $
                        </div>

                        <h1 class="mt-4 text-2xl font-bold tracking-tight text-gray-900 print:mt-0">
                            {{ $transaction->business->name ?? 'Kasir App' }}
                        </h1>

                        <p class="mt-1 text-sm text-gray-500">
                            Struk Transaksi
                        </p>

                        <div class="mx-auto mt-4 inline-flex items-center rounded-full bg-emerald-50 px-4 py-1.5">
                            <p class="text-sm font-bold text-emerald-700">
                                {{ $transaction->invoice_number }}
                            </p>
                        </div>

                        <p class="mt-2 text-xs text-gray-500">
                            {{ $transaction->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>

                {{-- Informasi transaksi --}}
                <div class="border-b border-gray-100 p-6 print:p-4">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                        <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                                Kasir
                            </p>

                            <p class="mt-1.5 text-sm font-semibold text-gray-900">
                                {{ $transaction->user->name ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                                Pembayaran
                            </p>

                            <p class="mt-1.5 text-sm font-semibold text-gray-900">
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

                        <div class="rounded-xl border border-emerald-100 bg-emerald-50/70 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-emerald-600">
                                Status
                            </p>

                            <p class="mt-1.5 text-sm font-semibold text-emerald-700">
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
                            <tr class="border-b border-gray-100 bg-gray-50/70">
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500 print:px-4">
                                    Produk
                                </th>

                                <th class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500 print:px-4">
                                    Qty
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 print:px-4">
                                    Harga
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500 print:px-4">
                                    Subtotal
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse($transaction->items as $item)
                                <tr>
                                    <td class="px-6 py-4 print:px-4 print:py-2">
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $item->product_name }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4 text-center text-sm text-gray-700 print:px-4 print:py-2">
                                        {{ $item->quantity }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm text-gray-700 print:px-4 print:py-2">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900 print:px-4 print:py-2">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td
                                        colspan="4"
                                        class="px-6 py-10 text-center text-sm text-gray-500"
                                    >
                                        Tidak ada item transaksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Ringkasan --}}
                <div class="border-t border-gray-100 p-6 print:p-4">
                    <div class="ml-auto max-w-md space-y-3">

                        <div class="flex justify-between text-sm text-gray-600">
                            <span>
                                Subtotal
                            </span>

                            <span class="font-medium text-gray-900">
                                Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex justify-between text-sm text-gray-600">
                            <span>
                                Diskon
                            </span>

                            <span class="font-medium text-gray-900">
                                Rp {{ number_format($transaction->discount, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="mt-4 flex items-center justify-between rounded-xl bg-emerald-50 px-4 py-4 print:bg-white print:px-0">
                            <span class="text-base font-semibold text-gray-900">
                                Total
                            </span>

                            <span class="text-xl font-bold text-emerald-700 print:text-gray-900">
                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                            </span>
                        </div>

                        @if($transaction->payment_method === 'cash')
                            <div class="space-y-2 border-t border-gray-100 pt-4">

                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>
                                        Dibayar
                                    </span>

                                    <span class="font-medium text-gray-900">
                                        Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex justify-between text-sm font-semibold text-gray-900">
                                    <span>
                                        Kembalian
                                    </span>

                                    <span class="text-emerald-600 print:text-gray-900">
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
                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                                Referensi Pembayaran
                            </p>

                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $transaction->payment_reference }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Catatan --}}
                @if($transaction->notes)
                    <div class="px-6 pb-6 print:px-4 print:pb-4">
                        <div class="border-t border-gray-100 pt-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                                Catatan
                            </p>

                            <p class="mt-1 text-sm text-gray-700">
                                {{ $transaction->notes }}
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Footer --}}
                <div class="border-t border-gray-100 bg-gray-50 px-6 py-5 text-center print:bg-white print:px-4 print:py-3">
                    <p class="text-sm font-semibold text-gray-700">
                        Terima kasih atas kunjungan Anda
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Struk ini dibuat oleh sistem KasirApp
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